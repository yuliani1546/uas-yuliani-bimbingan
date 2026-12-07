<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DosenPengajuanTest extends TestCase
{
    use RefreshDatabase;

    public function test_daftar_dosen_diurutkan_berdasarkan_nama_dengan_sisa_kuota_dan_penanda_penuh(): void
    {
        $this->seed();

        $mahasiswa = User::where('username', '2311010040')->firstOrFail();

        $response = $this->withToken($this->tokenUntuk($mahasiswa))->getJson('/api/dosen');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => ['*' => [
                    'id',
                    'nama',
                    'bidang',
                    'kuota_maks',
                    'kuota_terisi',
                    'sisa_kuota',
                    'penuh',
                ]],
                'message',
            ]);

        $daftarDosen = $response->json('data');

        $this->assertCount(6, $daftarDosen);
        $this->assertSame([
            'Dr. Ahmad Fauzi, M.Kom.',
            'Dr. Dewi Lestari, M.Kom.',
            'Dr. Nurul Hidayati, M.Kom.',
            'Dr. Rizky Maulana, M.T.',
            'Dr. Siti Rahmawati, M.T.',
            'Prof. Dr. Hendra Wijaya, M.Sc.',
        ], array_column($daftarDosen, 'nama'));
        $this->assertSame([4, 4, 3, 0, 2, 5], array_column($daftarDosen, 'kuota_terisi'));
        $this->assertSame([1, 1, 2, 5, 3, 0], array_column($daftarDosen, 'sisa_kuota'));
        $this->assertSame([false, false, false, false, false, true], array_column($daftarDosen, 'penuh'));
    }

    public function test_mahasiswa_hanya_melihat_pengajuan_miliknya_sendiri_terbaru_dulu(): void
    {
        $this->seed();

        $yuliani = User::where('username', '2311010040')->firstOrFail();
        $ahmad = Dosen::where('nama', 'Dr. Ahmad Fauzi, M.Kom.')->firstOrFail();
        $siti = Dosen::where('nama', 'Dr. Siti Rahmawati, M.T.')->firstOrFail();

        $pengajuanLama = Pengajuan::create([
            'mahasiswa_id' => $yuliani->id,
            'dosen_id' => $ahmad->id,
            'judul' => 'Pengajuan Lama Yuliani',
            'abstrak' => str_repeat('Abstrak penelitian ', 4),
            'latar_belakang' => str_repeat('Latar belakang penelitian ', 4),
            'rumusan_masalah' => str_repeat('Rumusan masalah ', 3),
            'status' => Pengajuan::STATUS_DITOLAK,
            'alasan_penolakan' => 'Topik perlu dipersempit.',
            'kunci_aktif' => null,
        ]);
        $pengajuanLama->created_at = now()->subDays(2);
        $pengajuanLama->save();

        $pengajuanBaru = Pengajuan::create([
            'mahasiswa_id' => $yuliani->id,
            'dosen_id' => $siti->id,
            'judul' => 'Pengajuan Baru Yuliani',
            'abstrak' => str_repeat('Abstrak penelitian ', 4),
            'latar_belakang' => str_repeat('Latar belakang penelitian ', 4),
            'rumusan_masalah' => str_repeat('Rumusan masalah ', 3),
            'status' => Pengajuan::STATUS_DIBATALKAN,
            'kunci_aktif' => null,
        ]);
        $pengajuanBaru->created_at = now()->subDay();
        $pengajuanBaru->save();

        $pengajuanMahasiswaLain = Pengajuan::where('mahasiswa_id', '!=', $yuliani->id)->firstOrFail();

        $response = $this->withToken($this->tokenUntuk($yuliani))->getJson('/api/pengajuan/saya');

        $response->assertOk()
            ->assertJsonMissing(['judul' => $pengajuanMahasiswaLain->judul])
            ->assertJsonStructure([
                'data' => ['*' => [
                    'id',
                    'judul',
                    'abstrak',
                    'latar_belakang',
                    'rumusan_masalah',
                    'status',
                    'alasan_penolakan',
                    'dosen_id',
                    'nama_dosen',
                    'bidang_dosen',
                    'diproses_pada',
                    'created_at',
                ]],
                'message',
            ]);

        $riwayat = $response->json('data');

        $this->assertCount(2, $riwayat);
        $this->assertSame([$pengajuanBaru->id, $pengajuanLama->id], array_column($riwayat, 'id'));
        $this->assertSame(
            ['Pengajuan Baru Yuliani', 'Pengajuan Lama Yuliani'],
            array_column($riwayat, 'judul')
        );
        $this->assertSame(
            ['Dr. Siti Rahmawati, M.T.', 'Dr. Ahmad Fauzi, M.Kom.'],
            array_column($riwayat, 'nama_dosen')
        );
        $this->assertSame(Pengajuan::STATUS_DIBATALKAN, $riwayat[0]['status']);
        $this->assertSame($pengajuanBaru->abstrak, $riwayat[0]['abstrak']);
        $this->assertSame($pengajuanLama->latar_belakang, $riwayat[1]['latar_belakang']);
        $this->assertSame($pengajuanLama->rumusan_masalah, $riwayat[1]['rumusan_masalah']);
        $this->assertSame('Topik perlu dipersempit.', $riwayat[1]['alasan_penolakan']);
    }

    public function test_kaprodi_ditolak_403_dilarang_di_pengajuan_saya(): void
    {
        $this->seed();

        $kaprodi = User::where('role', User::ROLE_KAPRODI)->firstOrFail();

        $this->withToken($this->tokenUntuk($kaprodi))
            ->getJson('/api/pengajuan/saya')
            ->assertForbidden()
            ->assertJson([
                'message' => 'Anda tidak punya akses ke halaman ini.',
                'code' => 'DILARANG',
                'errors' => [],
            ]);
    }

    public function test_akses_tanpa_token_ditolak_401_pada_dosen_dan_pengajuan_saya(): void
    {
        $this->getJson('/api/dosen')
            ->assertUnauthorized()
            ->assertJsonPath('code', 'TIDAK_TERAUTENTIKASI');

        $this->getJson('/api/pengajuan/saya')
            ->assertUnauthorized()
            ->assertJsonPath('code', 'TIDAK_TERAUTENTIKASI');
    }

    private function tokenUntuk(User $user): string
    {
        return $user->createToken('uji-t05')->plainTextToken;
    }
}
