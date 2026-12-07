<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\LogAktivitas;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PersetujuanKuotaTest extends TestCase
{
    use RefreshDatabase;

    public function test_s05_setujui_pengajuan_ahmad_menaikkan_kuota_dan_menandai_dosen_penuh(): void
    {
        $this->seed();

        $kaprodi = $this->kaprodi();
        $ahmad = $this->dosen('Dr. Ahmad Fauzi, M.Kom.');
        $pengajuan = $this->pengajuanMenunggu($ahmad, 1)->first();

        $response = $this->withToken($this->tokenUntuk($kaprodi))
            ->postJson("/api/pengajuan/{$pengajuan->id}/setujui");

        $response->assertOk()
            ->assertJsonPath('message', 'Pengajuan disetujui.')
            ->assertJsonPath('data.status', Pengajuan::STATUS_DISETUJUI)
            ->assertJsonPath('data.nama_mahasiswa', $pengajuan->mahasiswa->nama)
            ->assertJsonPath('data.nama_dosen', $ahmad->nama)
            ->assertJsonPath('data.dosen_penuh', true);

        $pengajuan->refresh();
        $this->assertSame(Pengajuan::STATUS_DISETUJUI, $pengajuan->status);
        $this->assertSame($kaprodi->id, $pengajuan->diproses_oleh);
        $this->assertNotNull($pengajuan->diproses_pada);
        $this->assertSame($pengajuan->mahasiswa_id, $pengajuan->kunci_aktif);
        $this->assertSame(5, $ahmad->fresh()->kuota_terisi);

        $this->assertDatabaseHas('log_aktivitas', [
            'user_id' => $kaprodi->id,
            'aksi' => 'SETUJUI_PENGAJUAN',
            'pengajuan_id' => $pengajuan->id,
            'dosen_id' => $ahmad->id,
        ]);

        $this->withToken($this->tokenUntuk($kaprodi))
            ->getJson('/api/dosen')
            ->assertOk()
            ->assertJsonFragment([
                'id' => $ahmad->id,
                'kuota_terisi' => 5,
                'sisa_kuota' => 0,
                'penuh' => true,
            ]);
    }

    public function test_s06_setujui_pengajuan_lain_pada_dosen_penuh_ditolak_dan_mencatat_log_sistem(): void
    {
        $this->seed();

        $kaprodi = $this->kaprodi();
        $ahmad = $this->dosen('Dr. Ahmad Fauzi, M.Kom.');
        [$pertama, $kedua] = $this->pengajuanMenunggu($ahmad, 2)->all();
        $token = $this->tokenUntuk($kaprodi);

        $this->withToken($token)
            ->postJson("/api/pengajuan/{$pertama->id}/setujui")
            ->assertOk();

        $this->withToken($token)
            ->postJson("/api/pengajuan/{$kedua->id}/setujui")
            ->assertStatus(409)
            ->assertJson([
                'message' => 'Kuota bimbingan dosen ini sudah penuh.',
                'code' => 'KUOTA_PENUH',
                'errors' => [],
            ]);

        $kedua->refresh();
        $this->assertSame(Pengajuan::STATUS_MENUNGGU, $kedua->status);
        $this->assertNull($kedua->diproses_oleh);
        $this->assertNull($kedua->diproses_pada);
        $this->assertSame($kedua->mahasiswa_id, $kedua->kunci_aktif);
        $this->assertSame(5, $ahmad->fresh()->kuota_terisi);

        $this->assertDatabaseHas('log_aktivitas', [
            'user_id' => $kaprodi->id,
            'aksi' => 'TOLAK_KUOTA_PENUH',
            'pengajuan_id' => $kedua->id,
            'dosen_id' => $ahmad->id,
        ]);
        $this->assertSame(1, LogAktivitas::where('aksi', 'TOLAK_KUOTA_PENUH')->count());
        $this->assertSame(1, LogAktivitas::where('aksi', 'SETUJUI_PENGAJUAN')->count());
    }

    public function test_s10_setujui_pengajuan_yang_sama_dua_kali_hanya_menghasilkan_satu_persetujuan(): void
    {
        $this->seed();

        $kaprodi = $this->kaprodi();
        $ahmad = $this->dosen('Dr. Ahmad Fauzi, M.Kom.');
        $pengajuan = $this->pengajuanMenunggu($ahmad, 1)->first();
        $token = $this->tokenUntuk($kaprodi);

        $this->withToken($token)
            ->postJson("/api/pengajuan/{$pengajuan->id}/setujui")
            ->assertOk();

        $this->withToken($token)
            ->postJson("/api/pengajuan/{$pengajuan->id}/setujui")
            ->assertStatus(409)
            ->assertJson([
                'message' => 'Pengajuan ini sudah diproses.',
                'code' => 'PENGAJUAN_SUDAH_DIPROSES',
                'errors' => [],
            ]);

        $this->assertSame(5, $ahmad->fresh()->kuota_terisi);
        $this->assertSame(
            1,
            LogAktivitas::where('pengajuan_id', $pengajuan->id)
                ->where('aksi', 'SETUJUI_PENGAJUAN')
                ->count()
        );
        $this->assertSame(
            0,
            LogAktivitas::where('pengajuan_id', $pengajuan->id)
                ->where('aksi', 'TOLAK_KUOTA_PENUH')
                ->count()
        );
    }

    public function test_invarian_kuota_sama_dengan_jumlah_disetujui_dan_tidak_melebihi_maks(): void
    {
        $this->seed();

        $token = $this->tokenUntuk($this->kaprodi());

        $ahmad = $this->dosen('Dr. Ahmad Fauzi, M.Kom.');
        $pendingAhmad = $this->pengajuanMenunggu($ahmad, 3)->values();
        $this->withToken($token)->postJson("/api/pengajuan/{$pendingAhmad[0]->id}/setujui")->assertOk();
        $this->withToken($token)->postJson("/api/pengajuan/{$pendingAhmad[1]->id}/setujui")->assertStatus(409);
        $this->withToken($token)
            ->postJson("/api/pengajuan/{$pendingAhmad[2]->id}/tolak", ['alasan' => 'Topik belum sesuai bidang dosen.'])
            ->assertOk();

        $rizky = $this->dosen('Dr. Rizky Maulana, M.T.');
        $pendingRizky = $this->pengajuanMenunggu($rizky, 6)->values();
        foreach ($pendingRizky->take(5) as $pengajuan) {
            $this->withToken($token)->postJson("/api/pengajuan/{$pengajuan->id}/setujui")->assertOk();
        }
        $this->withToken($token)->postJson("/api/pengajuan/{$pendingRizky[5]->id}/setujui")->assertStatus(409);

        foreach (Dosen::all() as $dosen) {
            $jumlahDisetujui = Pengajuan::where('dosen_id', $dosen->id)
                ->where('status', Pengajuan::STATUS_DISETUJUI)
                ->count();

            $this->assertSame($jumlahDisetujui, $dosen->kuota_terisi);
            $this->assertLessThanOrEqual($dosen->kuota_maks, $dosen->kuota_terisi);
        }

        $this->assertSame(5, $ahmad->fresh()->kuota_terisi);
        $this->assertSame(5, $rizky->fresh()->kuota_terisi);
    }

    public function test_setujui_pengajuan_tidak_ada_mengembalikan_404_tidak_ditemukan(): void
    {
        $this->seed();

        $this->withToken($this->tokenUntuk($this->kaprodi()))
            ->postJson('/api/pengajuan/999999/setujui')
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
    private function pengajuanMenunggu(Dosen $dosen, int $batas): Collection
    {
        return Pengajuan::where('dosen_id', $dosen->id)
            ->where('status', Pengajuan::STATUS_MENUNGGU)
            ->orderBy('id')
            ->limit($batas)
            ->get();
    }

    private function tokenUntuk(User $user): string
    {
        return $user->createToken('uji-t07')->plainTextToken;
    }
}
