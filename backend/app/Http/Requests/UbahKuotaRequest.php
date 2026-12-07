<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UbahKuotaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'kuota_maks' => ['required', 'integer', 'between:1,20'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'kuota_maks.required' => 'Kuota maksimum wajib diisi.',
            'kuota_maks.integer' => 'Kuota maksimum harus berupa bilangan bulat.',
            'kuota_maks.between' => 'Kuota maksimum harus antara 1 dan 20.',
        ];
    }
}
