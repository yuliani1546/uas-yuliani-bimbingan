<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PengajuanKaprodiResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'mahasiswa_id' => $this->mahasiswa_id,
            'nama_mahasiswa' => $this->mahasiswa->nama,
            'nim' => $this->mahasiswa->username,
            'dosen_id' => $this->dosen_id,
            'nama_dosen' => $this->dosen->nama,
            'bidang_dosen' => $this->dosen->bidang,
            'judul' => $this->judul,
            'abstrak' => $this->abstrak,
            'latar_belakang' => $this->latar_belakang,
            'rumusan_masalah' => $this->rumusan_masalah,
            'status' => $this->status,
            'alasan_penolakan' => $this->alasan_penolakan,
            'dosen_penuh' => $this->dosen->kuota_terisi >= $this->dosen->kuota_maks,
            'diproses_pada' => $this->diproses_pada?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
