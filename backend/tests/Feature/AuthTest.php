<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_berhasil_dengan_nim_mahasiswa(): void
    {
        $this->seed();

        $response = $this->postJson('/api/login', [
            'username' => '2311010040',
            'password' => '2311010040',
        ]);

        $response->assertOk()
            ->assertJson([
                'data' => [
                    'user' => [
                        'username' => '2311010040',
                        'nama' => 'Yuliani',
                        'role' => User::ROLE_MAHASISWA,
                    ],
                ],
                'message' => 'Login berhasil.',
            ]);

        $this->assertNotEmpty($response->json('data.token'));
        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => User::where('username', '2311010040')->value('id'),
            'tokenable_type' => User::class,
        ]);
    }

    public function test_login_berhasil_dengan_nip_kaprodi(): void
    {
        $this->seed();

        $response = $this->postJson('/api/login', [
            'username' => '198001012005011001',
            'password' => 'kaprodi123',
        ]);

        $response->assertOk()
            ->assertJson([
                'data' => [
                    'user' => [
                        'username' => '198001012005011001',
                        'nama' => 'Dr. Muhammad Iqbal, M.Kom.',
                        'role' => User::ROLE_KAPRODI,
                    ],
                ],
                'message' => 'Login berhasil.',
            ]);

        $this->assertNotEmpty($response->json('data.token'));
    }

    public function test_login_gagal_memakai_pesan_sama_untuk_password_salah_dan_nim_tidak_ada(): void
    {
        $this->seed();

        $passwordSalah = $this->postJson('/api/login', [
            'username' => '2311010040',
            'password' => 'password-keliru',
        ]);

        $nimTidakAda = $this->postJson('/api/login', [
            'username' => '9999999999',
            'password' => 'password-keliru',
        ]);

        $passwordSalah->assertUnauthorized()
            ->assertJson([
                'message' => 'NIM/NIP atau password salah.',
                'code' => 'KREDENSIAL_SALAH',
            ]);

        $nimTidakAda->assertUnauthorized()
            ->assertJson([
                'message' => 'NIM/NIP atau password salah.',
                'code' => 'KREDENSIAL_SALAH',
            ]);

        $this->assertSame($passwordSalah->json('message'), $nimTidakAda->json('message'));
    }

    public function test_akses_tanpa_token_ditolak_dengan_kode_tidak_terautentikasi(): void
    {
        $response = $this->get('/api/me');

        $response->assertUnauthorized()
            ->assertJson([
                'message' => 'Sesi berakhir. Masuk lagi.',
                'code' => 'TIDAK_TERAUTENTIKASI',
                'errors' => [],
            ]);

        $this->assertStringContainsString('application/json', $response->headers->get('content-type'));
    }

    public function test_logout_mencabut_token_yang_dipakai(): void
    {
        $this->seed();

        $mahasiswa = User::where('username', '2311010040')->firstOrFail();
        $token = $mahasiswa->createToken('uji-logout')->plainTextToken;

        $this->withToken($token)->postJson('/api/logout')
            ->assertOk()
            ->assertJson([
                'data' => null,
                'message' => 'Logout berhasil.',
            ]);

        $this->assertSame(0, $mahasiswa->tokens()->count());

        $this->app['auth']->forgetGuards();

        $this->withToken($token)->getJson('/api/me')
            ->assertUnauthorized()
            ->assertJsonPath('code', 'TIDAK_TERAUTENTIKASI');
    }

    public function test_mahasiswa_ditolak_403_dilarang_pada_rute_khusus_kaprodi(): void
    {
        $this->seed();

        Route::middleware(['auth:sanctum', 'role:kaprodi'])
            ->get('/api/uji-kaprodi', fn () => response()->json(['data' => null, 'message' => 'Akses kaprodi.']));

        $mahasiswaToken = User::where('username', '2311010040')->firstOrFail()
            ->createToken('uji-role-mahasiswa')->plainTextToken;

        $this->withToken($mahasiswaToken)
            ->getJson('/api/uji-kaprodi')
            ->assertForbidden()
            ->assertJson([
                'message' => 'Anda tidak punya akses ke halaman ini.',
                'code' => 'DILARANG',
            ]);

        $kaprodiToken = User::where('role', User::ROLE_KAPRODI)->firstOrFail()
            ->createToken('uji-role-kaprodi')->plainTextToken;

        $this->app['auth']->forgetGuards();

        $this->withToken($kaprodiToken)
            ->getJson('/api/uji-kaprodi')
            ->assertOk()
            ->assertJsonPath('message', 'Akses kaprodi.');
    }

    public function test_validasi_login_gagal_mengembalikan_kode_validasi_gagal(): void
    {
        $response = $this->postJson('/api/login', []);

        $response->assertUnprocessable()
            ->assertJson([
                'message' => 'Isian belum benar.',
                'code' => 'VALIDASI_GAGAL',
            ])
            ->assertJsonStructure([
                'errors' => ['username', 'password'],
            ]);
    }

    public function test_rute_api_yang_tidak_ada_mengembalikan_json_tidak_ditemukan(): void
    {
        $response = $this->get('/api/rute-tidak-ada');

        $response->assertNotFound()
            ->assertJson([
                'message' => 'Data tidak ditemukan.',
                'code' => 'TIDAK_DITEMUKAN',
                'errors' => [],
            ]);

        $this->assertStringContainsString('application/json', $response->headers->get('content-type'));
    }
}
