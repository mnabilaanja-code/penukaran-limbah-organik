<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ApproveSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $submission = $this->route('submission');
        $category = $submission?->category;

        return [
            'grade' => ['required', Rule::in(['A', 'B', 'C', 'D'])],
            'quantity' => $category === 'botol'
                ? ['required', 'integer', 'min:1', 'max:100000']
                : ['nullable', 'integer'],
            'weight_grams' => $category === 'kaleng'
                ? ['required', 'integer', 'min:1', 'max:10000000']
                : ['nullable', 'integer'],
            'admin_notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'grade.required' => 'Grade kualitas wajib dipilih.',
            'grade.in' => 'Grade kualitas hanya boleh A, B, C, atau D.',
            'quantity.required' => 'Jumlah botol aktual wajib diisi.',
            'quantity.integer' => 'Jumlah botol aktual harus berupa angka bulat.',
            'quantity.min' => 'Jumlah botol aktual minimal 1 pcs.',
            'weight_grams.required' => 'Berat aktual kaleng (gram) wajib diisi.',
            'weight_grams.integer' => 'Berat aktual harus berupa angka bulat (gram).',
            'weight_grams.min' => 'Berat aktual minimal 1 gram.',
        ];
    }
}
