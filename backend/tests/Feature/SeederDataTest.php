<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SeederDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_mengisi_kaprodi_dosen_dan_mahasiswa_sesuai_spesifikasi(): void
    {
        $this->seed();

        $kaprodi = User::where('username', '198001012005011001')->firstOrFail();
        $this->assertSame('Dr. Muhammad Iqbal, M.Kom.', $kaprodi->nama);
        $this->assertSame(User::ROLE_KAPRODI, $kaprodi->role);
        $this->assertTrue(Hash::check('kaprodi123', $kaprodi->password));

        $daftarMahasiswa = User::where('role', User::ROLE_MAHASISWA)->orderBy('username')->get();
        $this->assertCount(40, $daftarMahasiswa);
        $this->assertSame('2311010001', $daftarMahasiswa->first()->username);
        $this->assertSame('2311010040', $daftarMahasiswa->last()->username);
        $this->assertSame('Yuliani', $daftarMahasiswa->last()->nama);
        $this->assertCount(0, $daftarMahasiswa->last()->pengajuan);

        foreach ($daftarMahasiswa as $mahasiswa) {
            $this->assertTrue(Hash::check($mahasiswa->username, $mahasiswa->password));
        }

        $daftarDosen = Dosen::orderBy('id')->get();
        $this->assertCount(6, $daftarDosen);
        $this->assertSame([4, 2, 5, 3, 0, 4], $daftarDosen->pluck('kuota_terisi')->all());
        $this->assertSame([5, 5, 5, 5, 5, 5], $daftarDosen->pluck('kuota_maks')->all());
    }

    public function test_kuota_terisi_sama_dengan_jumlah_pengajuan_disetujui_dan_data_pengajuan_valid(): void
    {
        $this->seed();

        $kaprodi = User::where('role', User::ROLE_KAPRODI)->firstOrFail();
        $daftarDosen = Dosen::orderBy('id')->get();

        foreach ($daftarDosen as $dosen) {
            $jumlahDisetujui = $dosen->pengajuan()
                ->where('status', Pengajuan::STATUS_DISETUJUI)
                ->count();

            $this->assertSame($jumlahDisetujui, $dosen->kuota_terisi);
        }

        $jumlahMenunggu = $daftarDosen->map(
            fn (Dosen $dosen) => $dosen->pengajuan()->where('status', Pengajuan::STATUS_MENUNGGU)->count()
        )->all();
        $this->assertSame([3, 1, 0, 0, 10, 0], $jumlahMenunggu);

        $semuaPengajuan = Pengajuan::all();
        $this->assertCount(32, $semuaPengajuan);

        foreach ($semuaPengajuan as $pengajuan) {
            $this->assertSame($pengajuan->mahasiswa_id, $pengajuan->kunci_aktif);
            $this->assertLessThanOrEqual(200, mb_strlen($pengajuan->judul));
            $this->assertGreaterThanOrEqual(50, mb_strlen($pengajuan->abstrak));
            $this->assertGreaterThanOrEqual(50, mb_strlen($pengajuan->latar_belakang));
            $this->assertGreaterThanOrEqual(20, mb_strlen($pengajuan->rumusan_masalah));

            if ($pengajuan->status === Pengajuan::STATUS_DISETUJUI) {
                $this->assertSame($kaprodi->id, $pengajuan->diproses_oleh);
                $this->assertNotNull($pengajuan->diproses_pada);
            } else {
                $this->assertNull($pengajuan->diproses_oleh);
                $this->assertNull($pengajuan->diproses_pada);
            }
        }
    }
}
