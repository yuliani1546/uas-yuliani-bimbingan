<?php

namespace App\Services;

use App\Exceptions\KuotaPenuhException;
use App\Exceptions\PengajuanSudahDiprosesException;
use App\Models\Dosen;
use App\Models\LogAktivitas;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

class PersetujuanService
{
    public function setujui(int $pengajuanId, User $kaprodi): Pengajuan
    {
        $dosenId = $this->dosenIdPengajuan($pengajuanId);

        try {
            return DB::transaction(
                fn (): Pengajuan => $this->setujuiDalamTransaksi($pengajuanId, $dosenId, $kaprodi),
                3
            );
        } catch (KuotaPenuhException $exception) {
            $this->catatLog(
                $kaprodi,
                'TOLAK_KUOTA_PENUH',
                $pengajuanId,
                $dosenId,
                'Persetujuan ditolak otomatis karena kuota dosen sudah penuh.'
            );

            throw $exception;
        }
    }

    public function tolak(int $pengajuanId, string $alasan, User $kaprodi): Pengajuan
    {
        return DB::transaction(
            fn (): Pengajuan => $this->tolakDalamTransaksi($pengajuanId, $alasan, $kaprodi),
            3
        );
    }

    private function setujuiDalamTransaksi(int $pengajuanId, int $dosenId, User $kaprodi): Pengajuan
    {
        $dosen = Dosen::query()->whereKey($dosenId)->lockForUpdate()->firstOrFail();
        $pengajuan = Pengajuan::query()->whereKey($pengajuanId)->lockForUpdate()->firstOrFail();

        if ($pengajuan->status !== Pengajuan::STATUS_MENUNGGU) {
            throw new PengajuanSudahDiprosesException();
        }

        if ($dosen->kuota_terisi >= $dosen->kuota_maks) {
            throw new KuotaPenuhException();
        }

        $dosen->increment('kuota_terisi');

        $pengajuan->update([
            'status' => Pengajuan::STATUS_DISETUJUI,
            'diproses_oleh' => $kaprodi->id,
            'diproses_pada' => now(),
        ]);

        $this->catatLog(
            $kaprodi,
            'SETUJUI_PENGAJUAN',
            $pengajuan->id,
            $dosen->id,
            'Menyetujui pengajuan: '.$pengajuan->judul
        );

        return $pengajuan->load(['mahasiswa', 'dosen']);
    }

    private function tolakDalamTransaksi(int $pengajuanId, string $alasan, User $kaprodi): Pengajuan
    {
        $pengajuan = Pengajuan::query()->whereKey($pengajuanId)->lockForUpdate()->firstOrFail();

        if ($pengajuan->status !== Pengajuan::STATUS_MENUNGGU) {
            throw new PengajuanSudahDiprosesException();
        }

        $pengajuan->update([
            'status' => Pengajuan::STATUS_DITOLAK,
            'alasan_penolakan' => $alasan,
            'diproses_oleh' => $kaprodi->id,
            'diproses_pada' => now(),
            'kunci_aktif' => null,
        ]);

        $this->catatLog(
            $kaprodi,
            'TOLAK_PENGAJUAN',
            $pengajuan->id,
            $pengajuan->dosen_id,
            'Menolak pengajuan: '.$pengajuan->judul
        );

        return $pengajuan->load(['mahasiswa', 'dosen']);
    }

    private function dosenIdPengajuan(int $pengajuanId): int
    {
        $dosenId = Pengajuan::query()->whereKey($pengajuanId)->value('dosen_id');

        if ($dosenId === null) {
            throw (new ModelNotFoundException())->setModel(Pengajuan::class, [$pengajuanId]);
        }

        return (int) $dosenId;
    }

    private function catatLog(User $kaprodi, string $aksi, int $pengajuanId, int $dosenId, string $keterangan): void
    {
        LogAktivitas::create([
            'user_id' => $kaprodi->id,
            'aksi' => $aksi,
            'pengajuan_id' => $pengajuanId,
            'dosen_id' => $dosenId,
            'keterangan' => $keterangan,
        ]);
    }
}
