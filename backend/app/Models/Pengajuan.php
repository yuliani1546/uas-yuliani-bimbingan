<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengajuan extends Model
{
    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_DITOLAK = 'ditolak';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    protected $table = 'pengajuan';

    /** @var list<string> */
    protected $fillable = [
        'mahasiswa_id',
        'dosen_id',
        'judul',
        'abstrak',
        'latar_belakang',
        'rumusan_masalah',
        'status',
        'alasan_penolakan',
        'diproses_oleh',
        'diproses_pada',
        'kunci_aktif',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'diproses_pada' => 'datetime',
            'kunci_aktif' => 'integer',
        ];
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }

    public function pemroses(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    public function logAktivitas(): HasMany
    {
        return $this->hasMany(LogAktivitas::class, 'pengajuan_id');
    }
}
