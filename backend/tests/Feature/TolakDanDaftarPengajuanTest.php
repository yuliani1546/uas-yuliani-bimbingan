<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\LogAktivitas;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TolakDanDaftarPengajuanTest extends TestCase
{
    use RefreshDatabase;

    public function test_tolak_menyimpan_alasan_mengosongkan_kunci_dan_membebaskan_mahasiswa(): void
    {
        $this->seed();

        $kaprodi = $this->kaprodi();
        $ahmad = $this->dosen('Dr. Ahmad Fauzi, M.Kom.');
        $pengajuan = $this->pengajuanMenunggu($ahmad)->first();
        $mahasiswa = $pengajuan->mahasiswa;
        $token = $this->tokenUntuk($kaprodi);
        $alasan = 'Topik belum sesuai dengan bidang dosen.';

        $this->withToken($token)
            ->postJson("/api/pengajuan/{$pengajuan->id}/tolak", ['alasan' => $alasan])
            ->assertOk()
            ->assertJsonPath('message', 'Pengajuan ditolak.')
            ->assertJsonPath('data.status', Pengajuan::STATUS_DITOLAK)
            ->assertJsonPath('data.alasan_penolakan', $alasan);

        $pengajuan->refresh();
        $this->assertSame(Pengajuan::STATUS_DITOLAK, $pengajuan->status);
        $this->assertSame($alasan, $pengajuan->alasan_penolakan);
        $this->assertNull($pengajuan->kunci_aktif);
        $this->assertSame($kaprodi->id, $pengajuan->diproses_oleh);
        $this->assertNotNull($pengajuan->diproses_pada);
        $this->assertSame(4, $ahmad->fresh()->kuota_terisi);

        $this->assertDatabaseHas('log_aktivitas', [
            'user_id' => $kaprodi->id,
            'aksi' => 'TOLAK_PENGAJUAN',
            'pengajuan_id' => $pengajuan->id,
            'dosen_id' => $ahmad->id,
        ]);

        $this->withToken($token)
            ->postJson("/api/pengajuan/{$pengajuan->id}/tolak", ['alasan' => 'Alasan kedua yang tetap valid.'])
            ->assertStatus(409)
            ->assertJsonPath('code', 'PENGAJUAN_SUDAH_DIPROSES');

        $this->withToken($token)
            ->postJson("/api/pengajuan/{$pengajuan->id}/setujui")
            ->assertStatus(409)
            ->assertJsonPath('code', 'PENGAJUAN_SUDAH_DIPROSES');
        $this->assertSame(4, $ahmad->fresh()->kuota_terisi);

        $this->app['auth']->forgetGuards();

        $this->withToken($this->tokenUntuk($mahasiswa))
            ->postJson('/api/pengajuan', $this->isianPengajuan(
                $this->dosen('Dr. Nurul Hidayati, M.Kom.')->id
            ))
            ->assertCreated()
            ->assertJsonPath('data.status', Pengajuan::STATUS_MENUNGGU);
    }

    public function test_tolak_tanpa_alasan_atau_alasan_kurang_lima_karakter_ditolak_422(): void
    {
        $this->seed();

        $ahmad = $this->dosen('Dr. Ahmad Fauzi, M.Kom.');
        $pengajuan = $this->pengajuanMenunggu($ahmad)->first();
        $token = $this->tokenUntuk($this->kaprodi());
        $kuotaAwal = $ahmad->kuota_terisi;

        $this->withToken($token)
            ->postJson("/api/pengajuan/{$pengajuan->id}/tolak")
            ->assertUnprocessable()
            ->assertJsonPath('code', 'VALIDASI_GAGAL')
            ->assertJsonPath('errors.alasan.0', 'Alasan penolakan wajib diisi.');

        $this->withToken($token)
            ->postJson("/api/pengajuan/{$pengajuan->id}/tolak", ['alasan' => 'no'])
            ->assertUnprocessable()
            ->assertJsonPath('errors.alasan.0', 'Alasan penolakan minimal 5 karakter.');

        $pengajuan->refresh();
        $this->assertSame(Pengajuan::STATUS_MENUNGGU, $pengajuan->status);
        $this->assertNull($pengajuan->alasan_penolakan);
        $this->assertSame($pengajuan->mahasiswa_id, $pengajuan->kunci_aktif);
        $this->assertSame($kuotaAwal, $ahmad->fresh()->kuota_terisi);
        $this->assertSame(0, LogAktivitas::where('aksi', 'TOLAK_PENGAJUAN')->count());
    }

    public function test_mahasiswa_dilarang_pada_semua_endpoint_kaprodi(): void
    {
        $this->seed();

        $mahasiswa = User::where('username', '2311010040')->firstOrFail();
        $ahmad = $this->dosen('Dr. Ahmad Fauzi, M.Kom.');
        $pengajuan = $this->pengajuanMenunggu($ahmad)->first();
        $token = $this->tokenUntuk($mahasiswa);

        $this->withToken($token)
            ->getJson('/api/pengajuan')
            ->assertForbidden()
            ->assertJson([
                'message' => 'Anda tidak punya akses ke halaman ini.',
                'code' => 'DILARANG',
            ]);

        $this->withToken($token)
            ->postJson("/api/pengajuan/{$pengajuan->id}/setujui")
            ->assertForbidden()
            ->assertJsonPath('code', 'DILARANG');

        $this->withToken($token)
            ->postJson("/api/pengajuan/{$pengajuan->id}/tolak", ['alasan' => 'Mencoba menolak pengajuan.'])
            ->assertForbidden()
            ->assertJsonPath('code', 'DILARANG');

        $pengajuan->refresh();
        $this->assertSame(Pengajuan::STATUS_MENUNGGU, $pengajuan->status);
        $this->assertSame(4, $ahmad->fresh()->kuota_terisi);
        $this->assertSame(0, LogAktivitas::count());
    }

    public function test_daftar_pengajuan_memfilter_status_dosen_dan_memuat_relasi_lengkap(): void
    {
        $this->seed();

        $token = $this->tokenUntuk($this->kaprodi());
        $ahmad = $this->dosen('Dr. Ahmad Fauzi, M.Kom.');
        $hendra = $this->dosen('Prof. Dr. Hendra Wijaya, M.Sc.');

        DB::flushQueryLog();
        DB::enableQueryLog();

        $response = $this->withToken($token)
            ->getJson("/api/pengajuan?status=menunggu&dosen_id={$ahmad->id}");

        $jumlahQuery = count(DB::getQueryLog());
        DB::disableQueryLog();

        $response->assertOk()
            ->assertJsonPath('message', 'Daftar pengajuan.')
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure([
                'data' => ['*' => [
                    'id',
                    'mahasiswa_id',
                    'nama_mahasiswa',
                    'nim',
                    'dosen_id',
                    'nama_dosen',
                    'bidang_dosen',
                    'judul',
                    'abstrak',
                    'latar_belakang',
                    'rumusan_masalah',
                    'status',
                    'alasan_penolakan',
                    'dosen_penuh',
                    'diproses_pada',
                    'created_at',
                ]],
                'message',
            ]);

        $data = $response->json('data');
        $this->assertSame(
            ['2311010019', '2311010020', '2311010021'],
            collect($data)->pluck('nim')->sort()->values()->all()
        );

        foreach ($data as $item) {
            $this->assertSame('Dr. Ahmad Fauzi, M.Kom.', $item['nama_dosen']);
            $this->assertSame(Pengajuan::STATUS_MENUNGGU, $item['status']);
            $this->assertFalse($item['dosen_penuh']);
            $this->assertNotEmpty($item['nama_mahasiswa']);
            $this->assertNotEmpty($item['judul']);
            $this->assertNotEmpty($item['abstrak']);
            $this->assertNotEmpty($item['latar_belakang']);
            $this->assertNotEmpty($item['rumusan_masalah']);
        }

        $this->assertLessThan(10, $jumlahQuery);

        $disetujuiHendra = $this->withToken($token)
            ->getJson("/api/pengajuan?status=disetujui&dosen_id={$hendra->id}")
            ->assertOk()
            ->assertJsonCount(5, 'data');

        foreach ($disetujuiHendra->json('data') as $item) {
            $this->assertTrue($item['dosen_penuh']);
            $this->assertSame('Prof. Dr. Hendra Wijaya, M.Sc.', $item['nama_dosen']);
            $this->assertSame(Pengajuan::STATUS_DISETUJUI, $item['status']);
        }

        $this->withToken($token)
            ->getJson('/api/pengajuan?status=menunggu')
            ->assertOk()
            ->assertJsonCount(14, 'data');
    }

    public function test_tolak_pengajuan_tidak_ada_mengembalikan_404_tidak_ditemukan(): void
    {
        $this->seed();

        $this->withToken($this->tokenUntuk($this->kaprodi()))
            ->postJson('/api/pengajuan/999999/tolak', ['alasan' => 'Alasan yang valid.'])
            ->assertNotFound()
            ->assertJson([
                'message' => 'Data tidak ditemukan.',
                'code' => 'TIDAK_DITEMUKAN',
                'errors' => [],
            ]);
    }

    private function kaprodi(): User
    {
        return User::where('role', User::ROLE_KAPRODI)->firstOrFail();
    }

    private function dosen(string $nama): Dosen
    {
        return Dosen::where('nama', $nama)->firstOrFail();
    }

    /** @return Collection<int, Pengajuan> */
    private function pengajuanMenunggu(Dosen $dosen): Collection
    {
        return Pengajuan::where('dosen_id', $dosen->id)
            ->where('status', Pengajuan::STATUS_MENUNGGU)
            ->orderBy('id')
            ->get();
    }

    /** @return array<string, mixed> */
    private function isianPengajuan(int $dosenId): array
    {
        return [
            'dosen_id' => $dosenId,
            'judul' => 'Sistem Informasi Pengelolaan Arsip Digital Terintegrasi',
            'abstrak' => str_repeat('Abstrak penelitian yang jelas. ', 3),
            'latar_belakang' => str_repeat('Latar belakang penelitian yang jelas. ', 3),
            'rumusan_masalah' => str_repeat('Rumusan masalah yang jelas. ', 2),
        ];
    }

    private function tokenUntuk(User $user): string
    {
        return $user->createToken('uji-t07')->plainTextToken;
    }
}
