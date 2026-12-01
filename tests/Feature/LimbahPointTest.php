<?php

namespace Tests\Feature;

use App\Models\PointRedemption;
use App\Models\User;
use App\Models\WasteSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LimbahPointTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $peserta;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '0811111111',
            'total_points' => 0,
            'is_active' => true,
        ]);

        $this->peserta = User::create([
            'name' => 'Peserta Test',
            'email' => 'peserta@test.com',
            'password' => Hash::make('password123'),
            'role' => 'peserta',
            'phone' => '08123456789',
            'total_points' => 0,
            'is_active' => true,
        ]);
    }

    public function test_manual_registration_login_and_inactive_user_blocking(): void
    {
        // Registrasi peserta baru
        $registerResponse = $this->post(route('register.post'), [
            'name' => 'Peserta Baru',
            'email' => 'baru@test.com',
            'phone' => '081200001111',
            'address' => 'Jl. Contoh No. 1',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $registerResponse->assertRedirect(route('peserta.dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'baru@test.com',
            'role' => 'peserta',
            'total_points' => 0,
            'is_active' => true,
        ]);

        // Logout
        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();

        // Login sebagai Admin -> redirect ke /admin/dashboard
        $this->post(route('login.post'), [
            'email' => 'admin@test.com',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->post(route('logout'));

        // Nonaktifkan peserta dan pastikan tidak bisa login
        $this->peserta->update(['is_active' => false]);

        $inactiveLogin = $this->post(route('login.post'), [
            'email' => 'peserta@test.com',
            'password' => 'password123',
        ]);

        $inactiveLogin->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_role_middleware_enforces_rbac(): void
    {
        // Guest tidak boleh akses dashboard admin maupun peserta
        $this->get(route('peserta.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        // Peserta tidak boleh akses panel admin
        $this->actingAs($this->peserta)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('peserta.dashboard'));

        // Admin tidak boleh akses panel peserta
        $this->actingAs($this->admin)
            ->get(route('peserta.dashboard'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_peserta_submission_and_admin_verification_updates_points_transactionally(): void
    {
        // 1. Peserta setor 10 botol -> status pending, grade null, points_earned 0
        $this->actingAs($this->peserta)
            ->post(route('peserta.submissions.store'), [
                'category' => 'botol',
                'quantity' => 10,
                'notes' => '10 botol bersih',
            ])
            ->assertRedirect(route('peserta.submissions'));

        $botolSubmission = WasteSubmission::first();
        $this->assertEquals('pending', $botolSubmission->status);
        $this->assertNull($botolSubmission->grade);
        $this->assertEquals(0, $botolSubmission->points_earned);

        // 2. Admin verifikasi botol dengan Grade B (4 poin/botol) dan koreksi jumlah jadi 12 botol => 48 poin
        $this->actingAs($this->admin)
            ->post(route('admin.submissions.approve', $botolSubmission), [
                'grade' => 'B',
                'quantity' => 12,
                'admin_notes' => 'Jumlah aktual 12 botol Grade B.',
            ])
            ->assertSessionHas('success');

        $botolSubmission->refresh();
        $this->peserta->refresh();

        $this->assertEquals('approved', $botolSubmission->status);
        $this->assertEquals('B', $botolSubmission->grade);
        $this->assertEquals(12, $botolSubmission->quantity);
        $this->assertEquals(48, $botolSubmission->points_earned);
        $this->assertEquals($this->admin->id, $botolSubmission->verified_by);
        $this->assertEquals(48, $this->peserta->total_points);

        // Cegah verifikasi ulang setoran yang sudah approved
        $this->actingAs($this->admin)
            ->post(route('admin.submissions.approve', $botolSubmission), [
                'grade' => 'A',
                'quantity' => 12,
            ])
            ->assertSessionHas('error');
        $this->assertEquals(48, $this->peserta->fresh()->total_points);

        // 3. Peserta setor kaleng 900g -> Admin koreksi jadi 1000g Grade A => (1000/500) * 5 = 10 poin
        $this->actingAs($this->peserta)
            ->post(route('peserta.submissions.store'), [
                'category' => 'kaleng',
                'weight_grams' => 900,
            ])
            ->assertRedirect(route('peserta.submissions'));

        $kalengSubmission = WasteSubmission::where('category', 'kaleng')->first();

        $this->actingAs($this->admin)
            ->post(route('admin.submissions.approve', $kalengSubmission), [
                'grade' => 'A',
                'weight_grams' => 1000,
            ])
            ->assertSessionHas('success');

        $this->assertEquals(10, $kalengSubmission->fresh()->points_earned);
        $this->assertEquals(58, $this->peserta->fresh()->total_points);

        // 4. Peserta setor 5 botol dan Admin reject -> poin tidak bertambah
        $this->actingAs($this->peserta)
            ->post(route('peserta.submissions.store'), [
                'category' => 'botol',
                'quantity' => 5,
            ]);
        $rejectedSubmission = WasteSubmission::latest('id')->first();

        $this->actingAs($this->admin)
            ->post(route('admin.submissions.reject', $rejectedSubmission), [
                'admin_notes' => 'Botol tercampur limbah B3.',
            ])
            ->assertSessionHas('success');

        $this->assertEquals('rejected', $rejectedSubmission->fresh()->status);
        $this->assertEquals(58, $this->peserta->fresh()->total_points);
    }

    public function test_point_redemption_deducts_immediately_and_refunds_on_rejection(): void
    {
        $this->peserta->update(['total_points' => 50]);

        // Validasi minimal 10 poin & kelipatan 10
        $this->actingAs($this->peserta)
            ->post(route('peserta.redemptions.store'), [
                'points_used' => 5,
                'payment_method' => 'Tunai',
            ])
            ->assertSessionHasErrors('points_used');

        $this->actingAs($this->peserta)
            ->post(route('peserta.redemptions.store'), [
                'points_used' => 15,
                'payment_method' => 'Tunai',
            ])
            ->assertSessionHasErrors('points_used');

        // Validasi saldo tidak cukup
        $this->actingAs($this->peserta)
            ->post(route('peserta.redemptions.store'), [
                'points_used' => 60,
                'payment_method' => 'DANA',
                'account_info' => '08123456789',
            ])
            ->assertSessionHasErrors('points_used');

        // Ajukan penukaran valid 20 poin -> Rp 2.000 (saldo langsung berkurang jadi 30)
        $this->actingAs($this->peserta)
            ->post(route('peserta.redemptions.store'), [
                'points_used' => 20,
                'payment_method' => 'DANA',
                'account_info' => '08123456789',
            ])
            ->assertRedirect(route('peserta.redemptions'));

        $this->assertEquals(30, $this->peserta->fresh()->total_points);
        $redemption1 = PointRedemption::first();
        $this->assertEquals('pending', $redemption1->status);
        $this->assertEquals(2000, $redemption1->amount_idr);

        // Admin complete -> saldo tetap 30
        $this->actingAs($this->admin)
            ->post(route('admin.redemptions.complete', $redemption1), [
                'notes' => 'Transfer DANA sukses.',
            ])
            ->assertSessionHas('success');

        $this->assertEquals('completed', $redemption1->fresh()->status);
        $this->assertEquals(30, $this->peserta->fresh()->total_points);

        // Ajukan lagi 30 poin -> saldo jadi 0
        $this->actingAs($this->peserta)
            ->post(route('peserta.redemptions.store'), [
                'points_used' => 30,
                'payment_method' => 'Tunai',
            ]);
        $this->assertEquals(0, $this->peserta->fresh()->total_points);

        // Admin reject -> 30 poin dikembalikan (total_points jadi 30)
        $redemption2 = PointRedemption::latest('id')->first();
        $this->actingAs($this->admin)
            ->post(route('admin.redemptions.reject', $redemption2), [
                'notes' => 'Peserta tidak hadir saat jadwal pengambilan tunai.',
            ])
            ->assertSessionHas('success');

        $this->assertEquals('rejected', $redemption2->fresh()->status);
        $this->assertEquals(30, $this->peserta->fresh()->total_points);
    }

    public function test_admin_can_manage_peserta_users(): void
    {
        // Create
        $this->actingAs($this->admin)
            ->post(route('admin.users.store'), [
                'name' => 'Peserta Created',
                'email' => 'created@test.com',
                'phone' => '081333444555',
                'password' => 'password123',
                'is_active' => true,
            ])
            ->assertSessionHas('success');

        $created = User::where('email', 'created@test.com')->firstOrFail();
        $this->assertEquals('peserta', $created->role);
        $this->assertTrue($created->is_active);

        // Toggle inactive
        $this->actingAs($this->admin)
            ->patch(route('admin.users.toggle-status', $created))
            ->assertSessionHas('success');
        $this->assertFalse($created->fresh()->is_active);

        // Update
        $this->actingAs($this->admin)
            ->put(route('admin.users.update', $created), [
                'name' => 'Peserta Updated',
                'email' => 'created@test.com',
                'phone' => '081999888777',
                'is_active' => true,
            ])
            ->assertSessionHas('success');
        $this->assertEquals('Peserta Updated', $created->fresh()->name);
        $this->assertTrue($created->fresh()->is_active);

        // Delete
        $this->actingAs($this->admin)
            ->delete(route('admin.users.destroy', $created))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $created->id]);
    }

    public function test_all_guest_peserta_and_admin_pages_render_successfully(): void
    {
        // Guest pages
        $this->get(route('home'))->assertOk();
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();

        // Seed a submission and redemption so tables render non-empty rows too
        WasteSubmission::create([
            'user_id' => $this->peserta->id,
            'category' => 'botol',
            'quantity' => 5,
            'status' => 'pending',
            'points_earned' => 0,
        ]);

        PointRedemption::create([
            'user_id' => $this->peserta->id,
            'points_used' => 10,
            'amount_idr' => 1000,
            'payment_method' => 'DANA',
            'account_info' => '08123456789',
            'status' => 'pending',
        ]);

        // Peserta pages
        $this->actingAs($this->peserta)->get(route('peserta.dashboard'))->assertOk();
        $this->actingAs($this->peserta)->get(route('peserta.submissions'))->assertOk();
        $this->actingAs($this->peserta)->get(route('peserta.submissions.create'))->assertOk();
        $this->actingAs($this->peserta)->get(route('peserta.redemptions'))->assertOk();

        // Admin pages
        $this->actingAs($this->admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.submissions'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.redemptions'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.users'))->assertOk();
    }
}
