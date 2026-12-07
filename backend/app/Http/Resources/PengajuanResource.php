<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PengajuanResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'abstrak' => $this->abstrak,
            'latar_belakang' => $this->latar_belakang,
            'rumusan_masalah' => $this->rumusan_masalah,
            'status' => $this->status,
            'alasan_penolakan' => $this->alasan_penolakan,
            'dosen_id' => $this->dosen_id,
            'nama_dosen' => $this->dosen->nama,
            'bidang_dosen' => $this->dosen->bidang,
            'diproses_pada' => $this->diproses_pada?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
