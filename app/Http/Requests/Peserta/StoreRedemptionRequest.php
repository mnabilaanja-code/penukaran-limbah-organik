<?php

namespace App\Http\Requests\Peserta;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRedemptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPeserta() ?? false;
    }

    public function rules(): array
    {
        return [
            'points_used' => ['required', 'integer', 'min:10', 'multiple_of:10'],
            'payment_method' => ['required', Rule::in(['Tunai', 'Transfer Bank', 'DANA', 'GoPay', 'OVO', 'ShopeePay'])],
            'account_info' => ['required_unless:payment_method,Tunai', 'nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'points_used.required' => 'Jumlah poin yang ingin ditukar wajib diisi.',
            'points_used.integer' => 'Jumlah poin harus berupa bilangan bulat.',
            'points_used.min' => 'Penukaran poin minimal 10 poin.',
            'points_used.multiple_of' => 'Jumlah poin harus kelipatan 10 (contoh: 10, 20, 30, dst).',
            'payment_method.required' => 'Metode pencairan wajib dipilih.',
            'payment_method.in' => 'Metode pencairan tidak valid.',
            'account_info.required_unless' => 'Nomor rekening atau nomor HP/E-Wallet wajib diisi untuk metode non-tunai.',
        ];
    }
}
