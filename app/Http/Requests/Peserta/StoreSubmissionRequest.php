<?php

namespace App\Http\Requests\Peserta;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPeserta() ?? false;
    }

    public function rules(): array
    {
        return [
            'category' => ['required', Rule::in(['botol', 'kaleng'])],
            'quantity' => ['required_if:category,botol', 'nullable', 'integer', 'min:1', 'max:100000'],
            'weight_grams' => ['required_if:category,kaleng', 'nullable', 'integer', 'min:1', 'max:10000000'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'category.required' => 'Kategori limbah wajib dipilih.',
            'category.in' => 'Kategori limbah hanya boleh Botol atau Kaleng.',
            'quantity.required_if' => 'Jumlah botol (pcs) wajib diisi untuk kategori Botol.',
            'quantity.integer' => 'Jumlah botol harus berupa angka bulat.',
            'quantity.min' => 'Jumlah botol minimal 1 pcs.',
            'weight_grams.required_if' => 'Estimasi berat (gram) wajib diisi untuk kategori Kaleng.',
            'weight_grams.integer' => 'Berat kaleng harus berupa angka bulat (gram).',
            'weight_grams.min' => 'Berat kaleng minimal 1 gram.',
        ];
    }
}
