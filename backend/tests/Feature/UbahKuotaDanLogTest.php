<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\LogAktivitas;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class UbahKuotaDanLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_s11_kaprodi_tidak_boleh_menurunkan_kuota_di_bawah_jumlah_disetujui(): void
    {
        $this->seed();

        $kaprodi = $this->kaprodi();
        $nurul = $this->dosen('Dr. Nurul Hidayati, M.Kom.');

        $this->withToken($this->tokenUntuk($kaprodi))
            ->patchJson("/api/dosen/{$nurul->id}/kuota", ['kuota_maks' => 2])
            ->assertUnprocessable()
            ->assertJson([
                'message' => 'Kuota tidak boleh lebih kecil dari mahasiswa yang sudah disetujui.',
                'code' => 'KUOTA_DI_BAWAH_TERISI',
                'errors' => [],
            ]);

        $this->assertSame(5, $nurul->fresh()->kuota_maks);
        $this->assertSame(0, LogAktivitas::where('aksi', 'UBAH_KUOTA')->count());
    }

    public function test_ubah_kuota_berhasil_mengembalikan_resource_dan_mencatat_log(): void
    {
        $this->seed();

        $kaprodi = $this->kaprodi();
        $nurul = $this->dosen('Dr. Nurul Hidayati, M.Kom.');

        $this->withToken($this->tokenUntuk($kaprodi))
            ->patchJson("/api/dosen/{$nurul->id}/kuota", ['kuota_maks' => 3])
            ->assertOk()
            ->assertJsonPath('message', 'Kuota dosen diperbarui.')
            ->assertJsonPath('data.id', $nurul->id)
            ->assertJsonPath('data.kuota_maks', 3)
            ->assertJsonPath('data.kuota_terisi', 3)
            ->assertJsonPath('data.sisa_kuota', 0)
            ->assertJsonPath('data.penuh', true);

        $this->assertSame(3, $nurul->fresh()->kuota_maks);

        $this->assertDatabaseHas('log_aktivitas', [
            'user_id' => $kaprodi->id,
            'aksi' => 'UBAH_KUOTA',
            'dosen_id' => $nurul->id,
        ]);
    }

    public function test_validasi_kuota_maks_wajib_integer_antara_1_dan_20(): void
    {
        $this->seed();

        $dosen = $this->dosen('Dr. Dewi Lestari, M.Kom.');
        $token = $this->tokenUntuk($this->kaprodi());

        foreach ([0, 21, 'lima'] as $nilaiTidakValid) {
            $this->withToken($token)
                ->patchJson("/api/dosen/{$dosen->id}/kuota", ['kuota_maks' => $nilaiTidakValid])
                ->assertUnprocessable()
                ->assertJsonPath('code', 'VALIDASI_GAGAL');
        }

        $this->withToken($token)
            ->patchJson("/api/dosen/{$dosen->id}/kuota", [])
            ->assertUnprocessable()
            ->assertJsonPath('code', 'VALIDASI_GAGAL');

        $this->assertSame(5, $dosen->fresh()->kuota_maks);
    }

    public function test_ubah_kuota_dosen_tidak_ada_mengembalikan_404(): void
    {
        $this->seed();

        $this->withToken($this->tokenUntuk($this->kaprodi()))
            ->patchJson('/api/dosen/999999/kuota', ['kuota_maks' => 6])
            ->assertNotFound()
            ->assertJson([
                'message' => 'Data tidak ditemukan.',
                'code' => 'TIDAK_DITEMUKAN',
                'errors' => [],
            ]);
    }

    public function test_daftar_log_memuat_50_terbaru_terbaru_dulu_dengan_nama_pelaku(): void
    {
        $this->seed();

        $kaprodi = $this->kaprodi();

        foreach (range(0, 54) as $urutan) {
            LogAktivitas::create([
                'user_id' => $kaprodi->id,
                'aksi' => "UJI_LOG_{$urutan}",
                'keterangan' => "Catatan aktivitas urutan {$urutan}.",
                'created_at' => now()->subMinutes($urutan),
            ]);
        }

        $token = $this->tokenUntuk($kaprodi);

        DB::flushQueryLog();
        DB::enableQueryLog();

        $response = $this->withToken($token)->getJson('/api/log');

        $jumlahQuery = count(DB::getQueryLog());
        DB::disableQueryLog();

        $response->assertOk()
            ->assertJsonPath('message', 'Log aktivitas.')
            ->assertJsonCount(50, 'data')
            ->assertJsonPath('data.0.nama_pelaku', $kaprodi->nama)
            ->assertJsonPath('data.0.aksi', 'UJI_LOG_0')
            ->assertJsonPath('data.49.aksi', 'UJI_LOG_49')
            ->assertJsonStructure([
                'data' => ['*' => ['id', 'nama_pelaku', 'aksi', 'keterangan', 'waktu']],
            ]);

        $this->assertLessThanOrEqual(5, $jumlahQuery);
    }

    public function test_menaikkan_kuota_dosen_penuh_membuat_pengajuan_menunggu_bisa_disetujui_lagi(): void
    {
        $this->seed();

        $kaprodi = $this->kaprodi();
        $token = $this->tokenUntuk($kaprodi);
        $ahmad = $this->dosen('Dr. Ahmad Fauzi, M.Kom.');
        $pengajuanMenunggu = Pengajuan::where('dosen_id', $ahmad->id)
            ->where('status', Pengajuan::STATUS_MENUNGGU)
            ->orderBy('id')
            ->limit(3)
            ->get();

        $this->withToken($token)
            ->postJson("/api/pengajuan/{$pengajuanMenunggu[0]->id}/setujui")
            ->assertOk();

        $this->withToken($token)
            ->postJson("/api/pengajuan/{$pengajuanMenunggu[1]->id}/setujui")
            ->assertStatus(409)
            ->assertJsonPath('code', 'KUOTA_PENUH');

        $this->withToken($token)
            ->patchJson("/api/dosen/{$ahmad->id}/kuota", ['kuota_maks' => 6])
            ->assertOk()
            ->assertJsonPath('data.kuota_maks', 6)
            ->assertJsonPath('data.kuota_terisi', 5)
            ->assertJsonPath('data.sisa_kuota', 1)
            ->assertJsonPath('data.penuh', false);

        $this->withToken($token)
            ->postJson("/api/pengajuan/{$pengajuanMenunggu[1]->id}/setujui")
            ->assertOk();

        $this->withToken($token)
            ->postJson("/api/pengajuan/{$pengajuanMenunggu[2]->id}/setujui")
            ->assertStatus(409)
            ->assertJsonPath('code', 'KUOTA_PENUH');

        $this->assertSame(6, $ahmad->fresh()->kuota_terisi);
    }

    public function test_mahasiswa_ditolak_403_dilarang_di_endpoint_ubah_kuota_dan_log(): void
    {
        $this->seed();

        $mahasiswa = User::where('username', '2311010040')->firstOrFail();
        $ahmad = $this->dosen('Dr. Ahmad Fauzi, M.Kom.');
        $token = $this->tokenUntuk($mahasiswa);

        $this->withToken($token)
            ->patchJson("/api/dosen/{$ahmad->id}/kuota", ['kuota_maks' => 6])
            ->assertForbidden()
            ->assertJson([
                'message' => 'Anda tidak punya akses ke halaman ini.',
                'code' => 'DILARANG',
                'errors' => [],
            ]);

        $this->withToken($token)
            ->getJson('/api/log')
            ->assertForbidden()
            ->assertJsonPath('code', 'DILARANG');

        $this->assertSame(5, $ahmad->fresh()->kuota_maks);
        $this->assertSame(0, LogAktivitas::where('aksi', 'UBAH_KUOTA')->count());
    }

    private function kaprodi(): User
    {
        return User::where('role', User::ROLE_KAPRODI)->firstOrFail();
    }

    private function dosen(string $nama): Dosen
    {
        return Dosen::where('nama', $nama)->firstOrFail();
    }

    private function tokenUntuk(User $user): string
    {
        return $user->createToken('uji-t08')->plainTextToken;
    }
}
