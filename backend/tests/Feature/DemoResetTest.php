<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DemoResetTest extends TestCase
{
    use DatabaseMigrations;

    public function test_t10_kaprodi_reset_demo_mengembalikan_data_seed(): void
    {
        $this->seed();

        $kaprodi = User::where('role', User::ROLE_KAPRODI)->firstOrFail();
        $token = $kaprodi->createToken('uji-reset-demo')->plainTextToken;

        $jumlahPenggunaSeed = User::count();
        $jumlahPengajuanSeed = Pengajuan::count();

        User::create([
            'username' => '2311019999',
            'nama' => 'Mahasiswa Sisa Uji',
            'password' => '2311019999',
            'role' => User::ROLE_MAHASISWA,
        ]);

        Dosen::where('nama', 'Dr. Rizky Maulana, M.T.')->firstOrFail()
            ->update(['kuota_terisi' => 3]);

        $response = $this->withToken($token)->postJson('/api/demo/reset');

        $response->assertOk()
            ->assertJson([
                'data' => null,
                'message' => 'Data demo direset.',
            ]);

        $this->assertSame($jumlahPenggunaSeed, User::count());
        $this->assertSame($jumlahPengajuanSeed, Pengajuan::count());
        $this->assertDatabaseMissing('users', ['username' => '2311019999']);
        $this->assertSame(0, DB::table('personal_access_tokens')->count());

        $rizky = Dosen::where('nama', 'Dr. Rizky Maulana, M.T.')->firstOrFail();
        $this->assertSame(5, $rizky->kuota_maks);
        $this->assertSame(0, $rizky->kuota_terisi);
        $this->assertSame(
            10,
            Pengajuan::where('dosen_id', $rizky->id)
                ->where('status', Pengajuan::STATUS_MENUNGGU)
                ->count()
        );
    }

    public function test_t10_mahasiswa_ditolak_403_saat_reset_demo(): void
    {
        $this->seed();

        $mahasiswa = User::where('role', User::ROLE_MAHASISWA)->firstOrFail();
        $token = $mahasiswa->createToken('uji-reset-mahasiswa')->plainTextToken;
        $jumlahPengguna = User::count();

        $this->withToken($token)->postJson('/api/demo/reset')
            ->assertForbidden()
            ->assertJson([
                'message' => 'Anda tidak punya akses ke halaman ini.',
                'code' => 'DILARANG',
            ]);

        $this->assertSame($jumlahPengguna, User::count());
        $this->assertSame(1, DB::table('personal_access_tokens')->count());
    }

    public function test_t10_reset_demo_tidak_aktif_di_production(): void
    {
        $this->seed();

        $kaprodi = User::where('role', User::ROLE_KAPRODI)->firstOrFail();
        $token = $kaprodi->createToken('uji-reset-production')->plainTextToken;
        $jumlahPengguna = User::count();

        $this->app['env'] = 'production';

        try {
            $this->withToken($token)->postJson('/api/demo/reset')
                ->assertNotFound()
                ->assertJson([
                    'message' => 'Data tidak ditemukan.',
                    'code' => 'TIDAK_DITEMUKAN',
                ]);
        } finally {
            $this->app['env'] = 'testing';
        }

        $this->assertSame($jumlahPengguna, User::count());
        $this->assertSame(1, DB::table('personal_access_tokens')->count());
    }
}
