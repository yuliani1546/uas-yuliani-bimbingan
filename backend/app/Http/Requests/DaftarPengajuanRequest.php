<?php

namespace App\Http\Requests;

use App\Models\Pengajuan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DaftarPengajuanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'status' => [
                'nullable',
                'string',
                Rule::in([
                    Pengajuan::STATUS_MENUNGGU,
                    Pengajuan::STATUS_DISETUJUI,
                    Pengajuan::STATUS_DITOLAK,
                    Pengajuan::STATUS_DIBATALKAN,
                ]),
            ],
            'dosen_id' => ['nullable', 'integer'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'status.string' => 'Status pengajuan tidak valid.',
            'status.in' => 'Status pengajuan tidak valid.',
            'dosen_id.integer' => 'Dosen tidak valid.',
        ];
    }
}
