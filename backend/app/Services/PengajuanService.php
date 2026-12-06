<?php

namespace App\Services;

use App\Exceptions\KuotaPenuhException;
use App\Exceptions\PengajuanAktifAdaException;
use App\Exceptions\PengajuanSudahDiprosesException;
use App\Models\Dosen;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class PengajuanService
{
    /**
     * @param  array{dosen_id: int, judul: string, abstrak: string, latar_belakang: string, rumusan_masalah: string}  $isian
     */
    public function ajukan(array $isian, User $mahasiswa): Pengajuan
    {
        $dosen = Dosen::findOrFail($isian['dosen_id']);

        if ($dosen->kuota_terisi >= $dosen->kuota_maks) {
            throw new KuotaPenuhException();
        }

        try {
            $pengajuan = DB::transaction(fn (): Pengajuan => Pengajuan::create([
                'mahasiswa_id' => $mahasiswa->id,
                'dosen_id' => $dosen->id,
                'judul' => $isian['judul'],
                'abstrak' => $isian['abstrak'],
                'latar_belakang' => $isian['latar_belakang'],
                'rumusan_masalah' => $isian['rumusan_masalah'],
                'status' => Pengajuan::STATUS_MENUNGGU,
                'kunci_aktif' => $mahasiswa->id,
            ]));
        } catch (QueryException $exception) {
            if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
                throw new PengajuanAktifAdaException();
            }

            throw $exception;
        }

        return $pengajuan->setRelation('dosen', $dosen);
    }

    public function batalkan(int $pengajuanId, User $mahasiswa): Pengajuan
    {
        return DB::transaction(function () use ($pengajuanId, $mahasiswa): Pengajuan {
            $pengajuan = Pengajuan::query()
                ->whereKey($pengajuanId)
                ->where('mahasiswa_id', $mahasiswa->id)
                ->lockForUpdate()
                ->first();

            if ($pengajuan === null) {
                throw (new ModelNotFoundException())->setModel(Pengajuan::class, [$pengajuanId]);
            }

            if ($pengajuan->status !== Pengajuan::STATUS_MENUNGGU) {
                throw new PengajuanSudahDiprosesException();
            }

            $pengajuan->update([
                'status' => Pengajuan::STATUS_DIBATALKAN,
                'kunci_aktif' => null,
            ]);

            return $pengajuan->load('dosen');
        });
    }
}
