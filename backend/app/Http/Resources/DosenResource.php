<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DosenResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'bidang' => $this->bidang,
            'kuota_maks' => $this->kuota_maks,
            'kuota_terisi' => $this->kuota_terisi,
            'sisa_kuota' => $this->kuota_maks - $this->kuota_terisi,
            'penuh' => $this->kuota_terisi >= $this->kuota_maks,
        ];
    }
}
