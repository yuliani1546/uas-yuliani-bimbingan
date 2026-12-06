<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dosen extends Model
{
    protected $table = 'dosen';

    /** @var list<string> */
    protected $fillable = [
        'nama',
        'bidang',
        'kuota_maks',
        'kuota_terisi',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'kuota_maks' => 'integer',
            'kuota_terisi' => 'integer',
        ];
    }

    public function pengajuan(): HasMany
    {
        return $this->hasMany(Pengajuan::class, 'dosen_id');
    }

    public function logAktivitas(): HasMany
    {
        return $this->hasMany(LogAktivitas::class, 'dosen_id');
    }
}
