<?php

namespace App\Services;

use App\Exceptions\KuotaDiBawahTerisiException;
use App\Models\Dosen;
use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DosenService
{
    public function ubahKuota(int $dosenId, int $kuotaMaks, User $kaprodi): Dosen
    {
        return DB::transaction(function () use ($dosenId, $kuotaMaks, $kaprodi): Dosen {
            $dosen = Dosen::query()->whereKey($dosenId)->lockForUpdate()->firstOrFail();

            if ($kuotaMaks < $dosen->kuota_terisi) {
                throw new KuotaDiBawahTerisiException();
            }

            $kuotaLama = $dosen->kuota_maks;
            $dosen->update(['kuota_maks' => $kuotaMaks]);

            LogAktivitas::create([
                'user_id' => $kaprodi->id,
                'aksi' => 'UBAH_KUOTA',
                'dosen_id' => $dosen->id,
                'keterangan' => "Mengubah kuota {$dosen->nama} dari {$kuotaLama} menjadi {$kuotaMaks}.",
            ]);

            return $dosen;
        }, 3);
    }
}
