<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LogAktivitasResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'nama_pelaku' => $this->user?->nama,
            'aksi' => $this->aksi,
            'pengajuan_id' => $this->pengajuan_id,
            'dosen_id' => $this->dosen_id,
            'keterangan' => $this->keterangan,
            'waktu' => $this->created_at?->toIso8601String(),
        ];
    }
}
