<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PagarDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_update_sql_langsung_kuota_terisi_di_atas_kuota_maks_ditolak_check_constraint(): void
    {
        $dosen = Dosen::create([
            'nama' => 'Dr. Uji Pagar Kuota',
            'bidang' => 'Sistem informasi',
            'kuota_maks' => 5,
            'kuota_terisi' => 5,
        ]);

        try {
            DB::update('UPDATE dosen SET kuota_terisi = 6 WHERE id = ?', [$dosen->id]);
            $this->fail('UPDATE seharusnya ditolak CHECK constraint.');
        } catch (QueryException $exception) {
            $this->assertStringContainsString('chk_dosen_kuota_terisi', $exception->getMessage());
        }

        $this->assertSame(5, $dosen->fresh()->kuota_terisi);
    }

    public function test_insert_sql_langsung_pengajuan_aktif_kedua_ditolak_unique_kunci_aktif(): void
    {
        $mahasiswa = User::create([
            'username' => '2311017777',
            'nama' => 'Mahasiswa Uji Pagar',
            'password' => Hash::make('2311017777'),
            'role' => User::ROLE_MAHASISWA,
        ]);

        $dosen = Dosen::create([
            'nama' => 'Dr. Uji Pagar Aktif',
            'bidang' => 'Basis data',
            'kuota_maks' => 5,
            'kuota_terisi' => 0,
        ]);

        $sql = 'INSERT INTO pengajuan (mahasiswa_id, dosen_id, judul, abstrak, latar_belakang, rumusan_masalah, status, kunci_aktif) VALUES (?, ?, ?, ?, ?, ?, ?, ?)';
        $nilai = [
            $mahasiswa->id,
            $dosen->id,
            'Pengajuan Aktif Pertama',
            str_repeat('Abstrak penelitian ', 4),
            str_repeat('Latar belakang penelitian ', 4),
            str_repeat('Rumusan masalah ', 3),
            Pengajuan::STATUS_MENUNGGU,
            $mahasiswa->id,
        ];

        DB::insert($sql, $nilai);

        try {
            $nilai[2] = 'Pengajuan Aktif Kedua';
            DB::insert($sql, $nilai);
            $this->fail('INSERT kedua seharusnya ditolak UNIQUE kunci_aktif.');
        } catch (QueryException $exception) {
            $this->assertSame(1062, (int) ($exception->errorInfo[1] ?? 0));
        }

        $this->assertSame(1, Pengajuan::where('mahasiswa_id', $mahasiswa->id)->count());
    }
}
