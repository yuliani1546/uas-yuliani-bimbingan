<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\LogAktivitas;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SchemaConstraintTest extends TestCase
{
    use RefreshDatabase;

    public function test_check_constraint_menolak_kuota_terisi_melebihi_kuota_maks(): void
    {
        $this->expectException(QueryException::class);

        DB::insert(
            'INSERT INTO dosen (nama, bidang, kuota_maks, kuota_terisi) VALUES (?, ?, ?, ?)',
            ['Dr. Uji Kuota', 'Sistem informasi', 5, 6]
        );
    }

    public function test_check_constraint_menolak_update_kuota_terisi_melebihi_kuota_maks(): void
    {
        $dosen = Dosen::create([
            'nama' => 'Dr. Uji Update',
            'bidang' => 'Basis data',
            'kuota_maks' => 5,
            'kuota_terisi' => 5,
        ]);

        $this->expectException(QueryException::class);

        DB::update('UPDATE dosen SET kuota_terisi = 6 WHERE id = ?', [$dosen->id]);
    }

    public function test_check_constraint_menolak_kuota_maks_di_luar_rentang(): void
    {
        $this->expectException(QueryException::class);

        DB::insert(
            'INSERT INTO dosen (nama, bidang, kuota_maks, kuota_terisi) VALUES (?, ?, ?, ?)',
            ['Dr. Uji Rentang', 'Jaringan komputer', 21, 0]
        );
    }

    public function test_unique_kunci_aktif_menolak_dua_pengajuan_aktif_tetapi_mengizinkan_banyak_null(): void
    {
        $mahasiswa = User::create([
            'username' => '2311019999',
            'nama' => 'Mahasiswa Uji',
            'password' => Hash::make('2311019999'),
            'role' => User::ROLE_MAHASISWA,
        ]);

        $dosen = Dosen::create([
            'nama' => 'Dr. Pembimbing',
            'bidang' => 'Rekayasa perangkat lunak',
            'kuota_maks' => 5,
            'kuota_terisi' => 0,
        ]);

        Pengajuan::create([
            'mahasiswa_id' => $mahasiswa->id,
            'dosen_id' => $dosen->id,
            'judul' => 'Riwayat Ditolak Pertama',
            'abstrak' => str_repeat('Abstrak penelitian ', 4),
            'latar_belakang' => str_repeat('Latar belakang penelitian ', 4),
            'rumusan_masalah' => str_repeat('Rumusan masalah ', 3),
            'status' => Pengajuan::STATUS_DITOLAK,
            'alasan_penolakan' => 'Perlu perbaikan topik.',
            'kunci_aktif' => null,
        ]);

        Pengajuan::create([
            'mahasiswa_id' => $mahasiswa->id,
            'dosen_id' => $dosen->id,
            'judul' => 'Riwayat Dibatalkan Kedua',
            'abstrak' => str_repeat('Abstrak penelitian ', 4),
            'latar_belakang' => str_repeat('Latar belakang penelitian ', 4),
            'rumusan_masalah' => str_repeat('Rumusan masalah ', 3),
            'status' => Pengajuan::STATUS_DIBATALKAN,
            'kunci_aktif' => null,
        ]);

        Pengajuan::create([
            'mahasiswa_id' => $mahasiswa->id,
            'dosen_id' => $dosen->id,
            'judul' => 'Pengajuan Aktif Pertama',
            'abstrak' => str_repeat('Abstrak penelitian ', 4),
            'latar_belakang' => str_repeat('Latar belakang penelitian ', 4),
            'rumusan_masalah' => str_repeat('Rumusan masalah ', 3),
            'status' => Pengajuan::STATUS_MENUNGGU,
            'kunci_aktif' => $mahasiswa->id,
        ]);

        $this->expectException(QueryException::class);

        Pengajuan::create([
            'mahasiswa_id' => $mahasiswa->id,
            'dosen_id' => $dosen->id,
            'judul' => 'Pengajuan Aktif Kedua',
            'abstrak' => str_repeat('Abstrak penelitian ', 4),
            'latar_belakang' => str_repeat('Latar belakang penelitian ', 4),
            'rumusan_masalah' => str_repeat('Rumusan masalah ', 3),
            'status' => Pengajuan::STATUS_MENUNGGU,
            'kunci_aktif' => $mahasiswa->id,
        ]);
    }

    public function test_relasi_eloquent_antar_model_berjalan(): void
    {
        $mahasiswa = User::create([
            'username' => '2311018888',
            'nama' => 'Siti Uji',
            'password' => Hash::make('2311018888'),
            'role' => User::ROLE_MAHASISWA,
        ]);

        $kaprodi = User::create([
            'username' => '198001012005011999',
            'nama' => 'Dr. Kaprodi Uji',
            'password' => Hash::make('kaprodi123'),
            'role' => User::ROLE_KAPRODI,
        ]);

        $dosen = Dosen::create([
            'nama' => 'Dr. Dosen Relasi',
            'bidang' => 'Keamanan informasi',
            'kuota_maks' => 5,
            'kuota_terisi' => 1,
        ]);

        $pengajuan = Pengajuan::create([
            'mahasiswa_id' => $mahasiswa->id,
            'dosen_id' => $dosen->id,
            'judul' => 'Analisis Keamanan Protokol',
            'abstrak' => str_repeat('Abstrak penelitian ', 4),
            'latar_belakang' => str_repeat('Latar belakang penelitian ', 4),
            'rumusan_masalah' => str_repeat('Rumusan masalah ', 3),
            'status' => Pengajuan::STATUS_DISETUJUI,
            'diproses_oleh' => $kaprodi->id,
            'diproses_pada' => now(),
            'kunci_aktif' => $mahasiswa->id,
        ]);

        $log = LogAktivitas::create([
            'user_id' => $kaprodi->id,
            'aksi' => 'SETUJUI_PENGAJUAN',
            'pengajuan_id' => $pengajuan->id,
            'dosen_id' => $dosen->id,
            'keterangan' => 'Menyetujui pengajuan uji relasi',
        ]);

        $this->assertSame($mahasiswa->id, $pengajuan->mahasiswa->id);
        $this->assertSame($dosen->id, $pengajuan->dosen->id);
        $this->assertSame($kaprodi->id, $pengajuan->pemroses->id);
        $this->assertCount(1, $mahasiswa->pengajuan);
        $this->assertCount(1, $kaprodi->pengajuanDiproses);
        $this->assertCount(1, $dosen->pengajuan);
        $this->assertCount(1, $pengajuan->logAktivitas);
        $this->assertSame($kaprodi->id, $log->user->id);
        $this->assertSame($pengajuan->id, $log->pengajuan->id);
        $this->assertSame($dosen->id, $log->dosen->id);
    }
}
