<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PesertaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Pengelolaan Limbah & Penukaran Poin
|--------------------------------------------------------------------------
*/

// Halaman Publik (Guest)
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Modul Peserta (/peserta/...)
    Route::middleware('role:peserta')->prefix('peserta')->name('peserta.')->group(function () {
        Route::get('/dashboard', [PesertaController::class, 'dashboard'])->name('dashboard');

        Route::get('/submissions', [PesertaController::class, 'submissions'])->name('submissions');
        Route::get('/submissions/create', [PesertaController::class, 'createSubmission'])->name('submissions.create');
        Route::post('/submissions', [PesertaController::class, 'storeSubmission'])->name('submissions.store');

        Route::get('/redemptions', [PesertaController::class, 'redemptions'])->name('redemptions');
        Route::post('/redemptions', [PesertaController::class, 'storeRedemption'])->name('redemptions.store');
    });

    // Modul Admin (/admin/...)
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        Route::get('/submissions', [AdminController::class, 'submissions'])->name('submissions');
        Route::post('/submissions/{submission}/approve', [AdminController::class, 'approveSubmission'])->name('submissions.approve');
        Route::post('/submissions/{submission}/reject', [AdminController::class, 'rejectSubmission'])->name('submissions.reject');

        Route::get('/redemptions', [AdminController::class, 'redemptions'])->name('redemptions');
        Route::post('/redemptions/{redemption}/complete', [AdminController::class, 'completeRedemption'])->name('redemptions.complete');
        Route::post('/redemptions/{redemption}/reject', [AdminController::class, 'rejectRedemption'])->name('redemptions.reject');

        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::patch('/users/{user}/toggle-status', [AdminController::class, 'toggleUserStatus'])->name('users.toggle-status');
        Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    });
});
