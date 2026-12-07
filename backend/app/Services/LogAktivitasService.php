<?php

namespace App\Services;

use App\Models\LogAktivitas;
use Illuminate\Database\Eloquent\Collection;

class LogAktivitasService
{
    public const BATAS_LOG = 50;

    /** @return Collection<int, LogAktivitas> */
    public function terbaru(): Collection
    {
        return LogAktivitas::query()
            ->with('user:id,nama')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(self::BATAS_LOG)
            ->get();
    }
}
