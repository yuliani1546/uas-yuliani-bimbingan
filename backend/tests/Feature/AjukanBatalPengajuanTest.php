<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AjukanBatalPengajuanTest extends TestCase
{
    use RefreshDatabase;

    public function test_s02_mahasiswa_dapat_mengajukan_judul_ke_dosen_belum_penuh(): void
    {
        $this->seed();

        $yuliani = User::where('username', '2311010040')->firstOrFail();
        $nurul = Dosen::where('nama', 'Dr. Nurul Hidayati, M.Kom.')->firstOrFail();
        $kuotaAwal = $nurul->kuota_terisi;
        $judul = 'Sistem Informasi Pengelolaan Arsip Digital Terintegrasi';

        $response = $this->withToken($this->tokenUntuk($yuliani))
            ->postJson('/api/pengajuan', $this->isianPengajuan($nurul->id, $judul));

        $response->assertCreated()
            ->assertJsonPath('message', 'Pengajuan berhasil dikirim.')
            ->assertJsonPath('data.judul', $judul)
            ->assertJsonPath('data.status', Pengajuan::STATUS_MENUNGGU)
            ->assertJsonPath('data.nama_dosen', $nurul->nama);

        $this->assertDatabaseHas('pengajuan', [
            'id' => $response->json('data.id'),
            'mahasiswa_id' => $yuliani->id,
            'dosen_id' => $nurul->id,
            'status' => Pengajuan::STATUS_MENUNGGU,
            'kunci_aktif' => $yuliani->id,
        ]);
        $this->assertSame($kuotaAwal, $nurul->fresh()->kuota_terisi);
    }

    public function test_s03_pengajuan_aktif_kedua_ditolak_409_pengajuan_aktif_ada(): void
    {
        $this->seed();

        $yuliani = User::where('username', '2311010040')->firstOrFail();
        $nurul = Dosen::where('nama', 'Dr. Nurul Hidayati, M.Kom.')->firstOrFail();
        $siti = Dosen::where('nama', 'Dr. Siti Rahmawati, M.T.')->firstOrFail();
        $token = $this->tokenUntuk($yuliani);

        $this->withToken($token)
            ->postJson('/api/pengajuan', $this->isianPengajuan($nurul->id))
            ->assertCreated();

        $this->withToken($token)
            ->postJson('/api/pengajuan', $this->isianPengajuan($siti->id))
            ->assertStatus(409)
            ->assertJson([
                'message' => 'Anda masih punya pengajuan aktif.',
                'code' => 'PENGAJUAN_AKTIF_ADA',
                'errors' => [],
            ]);

        $this->assertSame(1, Pengajuan::where('mahasiswa_id', $yuliani->id)->count());
        $this->assertDatabaseMissing('pengajuan', [
            'mahasiswa_id' => $yuliani->id,
            'dosen_id' => $siti->id,
        ]);
    }

    public function test_s04_pengajuan_ke_dosen_penuh_ditolak_409_kuota_penuh(): void
    {
        $this->seed();

        $jihan = User::where('username', '2311010033')->firstOrFail();
        $hendra = Dosen::where('nama', 'Prof. Dr. Hendra Wijaya, M.Sc.')->firstOrFail();

        $this->withToken($this->tokenUntuk($jihan))
            ->postJson('/api/pengajuan', $this->isianPengajuan($hendra->id))
            ->assertStatus(409)
            ->assertJson([
                'message' => 'Kuota bimbingan dosen ini sudah penuh.',
                'code' => 'KUOTA_PENUH',
                'errors' => [],
            ]);

        $this->assertSame(0, Pengajuan::where('mahasiswa_id', $jihan->id)->count());
        $this->assertSame(5, $hendra->fresh()->kuota_terisi);
    }

    public function test_validasi_pengajuan_wajib_mengisi_semua_field(): void
    {
        $this->seed();

        $response = $this->withToken($this->tokenUntuk(
            User::where('username', '2311010040')->firstOrFail()
        ))->postJson('/api/pengajuan', []);

        $response->assertUnprocessable()
            ->assertJson([
                'message' => 'Isian belum benar.',
                'code' => 'VALIDASI_GAGAL',
            ])
            ->assertJsonStructure([
                'errors' => ['dosen_id', 'judul', 'abstrak', 'latar_belakang', 'rumusan_masalah'],
            ]);

        $this->assertSame('Dosen tujuan wajib dipilih.', $response->json('errors.dosen_id.0'));
        $this->assertSame('Judul wajib diisi.', $response->json('errors.judul.0'));
        $this->assertSame('Abstrak wajib diisi.', $response->json('errors.abstrak.0'));
        $this->assertSame('Latar belakang wajib diisi.', $response->json('errors.latar_belakang.0'));
        $this->assertSame('Rumusan masalah wajib diisi.', $response->json('errors.rumusan_masalah.0'));
    }

    public function test_validasi_pengajuan_memeriksa_batas_karakter_dan_dosen(): void
    {
        $this->seed();

        $response = $this->withToken($this->tokenUntuk(
            User::where('username', '2311010040')->firstOrFail()
        ))->postJson('/api/pengajuan', [
            'dosen_id' => 999999,
            'judul' => str_repeat('a', 201),
            'abstrak' => 'terlalu pendek',
            'latar_belakang' => 'terlalu pendek',
            'rumusan_masalah' => 'pendek',
        ]);

        $response->assertUnprocessable()
            ->assertJsonPath('errors.dosen_id.0', 'Dosen tujuan tidak ditemukan.')
            ->assertJsonPath('errors.judul.0', 'Judul maksimal 200 karakter.')
            ->assertJsonPath('errors.abstrak.0', 'Abstrak minimal 50 karakter.')
            ->assertJsonPath('errors.latar_belakang.0', 'Latar belakang minimal 50 karakter.')
            ->assertJsonPath('errors.rumusan_masalah.0', 'Rumusan masalah minimal 20 karakter.');
    }

    public function test_kaprodi_ditolak_403_dilarang_pada_ajukan_dan_batal(): void
    {
        $this->seed();

        $kaprodi = User::where('role', User::ROLE_KAPRODI)->firstOrFail();
        $nurul = Dosen::where('nama', 'Dr. Nurul Hidayati, M.Kom.')->firstOrFail();
        $pengajuanId = Pengajuan::where('status', Pengajuan::STATUS_MENUNGGU)->value('id');
        $token = $this->tokenUntuk($kaprodi);

        $this->withToken($token)
            ->postJson('/api/pengajuan', $this->isianPengajuan($nurul->id))
            ->assertForbidden()
            ->assertJson([
                'message' => 'Anda tidak punya akses ke halaman ini.',
                'code' => 'DILARANG',
            ]);

        $this->withToken($token)
            ->postJson("/api/pengajuan/{$pengajuanId}/batal")
            ->assertForbidden()
            ->assertJson([
                'message' => 'Anda tidak punya akses ke halaman ini.',
                'code' => 'DILARANG',
            ]);
    }

    public function test_batal_berhasil_lalu_mahasiswa_bisa_mengajukan_lagi(): void
    {
        $this->seed();

        $yuliani = User::where('username', '2311010040')->firstOrFail();
        $nurul = Dosen::where('nama', 'Dr. Nurul Hidayati, M.Kom.')->firstOrFail();
        $kuotaAwal = $nurul->kuota_terisi;
        $token = $this->tokenUntuk($yuliani);

        $pengajuanId = $this->withToken($token)
            ->postJson('/api/pengajuan', $this->isianPengajuan($nurul->id))
            ->assertCreated()
            ->json('data.id');

        $this->withToken($token)
            ->postJson("/api/pengajuan/{$pengajuanId}/batal")
            ->assertOk()
            ->assertJsonPath('message', 'Pengajuan berhasil dibatalkan.')
            ->assertJsonPath('data.status', Pengajuan::STATUS_DIBATALKAN);

        $this->assertDatabaseHas('pengajuan', [
            'id' => $pengajuanId,
            'status' => Pengajuan::STATUS_DIBATALKAN,
            'kunci_aktif' => null,
        ]);
        $this->assertSame($kuotaAwal, $nurul->fresh()->kuota_terisi);

        $pengajuanBaruId = $this->withToken($token)
            ->postJson('/api/pengajuan', $this->isianPengajuan($nurul->id, 'Judul Pengajuan Setelah Pembatalan'))
            ->assertCreated()
            ->json('data.id');

        $this->assertNotSame($pengajuanId, $pengajuanBaruId);
        $this->assertDatabaseHas('pengajuan', [
            'id' => $pengajuanBaruId,
            'status' => Pengajuan::STATUS_MENUNGGU,
            'kunci_aktif' => $yuliani->id,
        ]);
    }

    public function test_batal_pengajuan_orang_lain_mengembalikan_404_tidak_ditemukan(): void
    {
        $this->seed();

        $yuliani = User::where('username', '2311010040')->firstOrFail();
        $taufik = User::where('username', '2311010019')->firstOrFail();
        $pengajuanTaufik = Pengajuan::where('mahasiswa_id', $taufik->id)
            ->where('status', Pengajuan::STATUS_MENUNGGU)
            ->firstOrFail();

        $this->withToken($this->tokenUntuk($yuliani))
            ->postJson("/api/pengajuan/{$pengajuanTaufik->id}/batal")
            ->assertNotFound()
            ->assertJson([
                'message' => 'Data tidak ditemukan.',
                'code' => 'TIDAK_DITEMUKAN',
                'errors' => [],
            ]);

        $this->assertDatabaseHas('pengajuan', [
            'id' => $pengajuanTaufik->id,
            'status' => Pengajuan::STATUS_MENUNGGU,
            'kunci_aktif' => $taufik->id,
        ]);
    }

    public function test_batal_pengajuan_yang_sudah_diproses_mengembalikan_409(): void
    {
        $this->seed();

        $budi = User::where('username', '2311010001')->firstOrFail();
        $pengajuanBudi = Pengajuan::where('mahasiswa_id', $budi->id)
            ->where('status', Pengajuan::STATUS_DISETUJUI)
            ->firstOrFail();
        $kuotaDosen = $pengajuanBudi->dosen->kuota_terisi;

        $this->withToken($this->tokenUntuk($budi))
            ->postJson("/api/pengajuan/{$pengajuanBudi->id}/batal")
            ->assertStatus(409)
            ->assertJson([
                'message' => 'Pengajuan ini sudah diproses.',
                'code' => 'PENGAJUAN_SUDAH_DIPROSES',
                'errors' => [],
            ]);

        $this->assertDatabaseHas('pengajuan', [
            'id' => $pengajuanBudi->id,
            'status' => Pengajuan::STATUS_DISETUJUI,
            'kunci_aktif' => $budi->id,
        ]);
        $this->assertSame($kuotaDosen, $pengajuanBudi->dosen->fresh()->kuota_terisi);
    }

    /** @return array<string, mixed> */
    private function isianPengajuan(int $dosenId, string $judul = 'Sistem Informasi Pengelolaan Arsip Digital'): array
    {
        return [
            'dosen_id' => $dosenId,
            'judul' => $judul,
            'abstrak' => str_repeat('Abstrak penelitian yang jelas. ', 3),
            'latar_belakang' => str_repeat('Latar belakang penelitian yang jelas. ', 3),
            'rumusan_masalah' => str_repeat('Rumusan masalah yang jelas. ', 2),
        ];
    }

    private function tokenUntuk(User $user): string
    {
        return $user->createToken('uji-t06')->plainTextToken;
    }
}
