<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AjukanPengajuanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'dosen_id' => ['required', 'integer', 'exists:dosen,id'],
            'judul' => ['required', 'string', 'max:200'],
            'abstrak' => ['required', 'string', 'min:50'],
            'latar_belakang' => ['required', 'string', 'min:50'],
            'rumusan_masalah' => ['required', 'string', 'min:20'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'dosen_id.required' => 'Dosen tujuan wajib dipilih.',
            'dosen_id.integer' => 'Dosen tujuan tidak valid.',
            'dosen_id.exists' => 'Dosen tujuan tidak ditemukan.',
            'judul.required' => 'Judul wajib diisi.',
            'judul.string' => 'Judul harus berupa teks.',
            'judul.max' => 'Judul maksimal 200 karakter.',
            'abstrak.required' => 'Abstrak wajib diisi.',
            'abstrak.string' => 'Abstrak harus berupa teks.',
            'abstrak.min' => 'Abstrak minimal 50 karakter.',
            'latar_belakang.required' => 'Latar belakang wajib diisi.',
            'latar_belakang.string' => 'Latar belakang harus berupa teks.',
            'latar_belakang.min' => 'Latar belakang minimal 50 karakter.',
            'rumusan_masalah.required' => 'Rumusan masalah wajib diisi.',
            'rumusan_masalah.string' => 'Rumusan masalah harus berupa teks.',
            'rumusan_masalah.min' => 'Rumusan masalah minimal 20 karakter.',
        ];
    }
}
