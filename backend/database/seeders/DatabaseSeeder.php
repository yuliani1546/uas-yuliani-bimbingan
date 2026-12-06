<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Pengajuan;
use App\Models\User;
use Database\Seeders\Catalog\DaftarPenggunaDemo;
use Database\Seeders\Catalog\DaftarProposalDisetujui;
use Database\Seeders\Catalog\DaftarProposalMenunggu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $kaprodi = $this->seedKaprodi();
            $mahasiswaByNim = $this->seedMahasiswa();
            $dosenByNama = $this->seedDosen();

            $this->seedPengajuan($kaprodi, $mahasiswaByNim, $dosenByNama);
            $this->sinkronkanKuotaTerisi($dosenByNama);
        });
    }

    private function seedKaprodi(): User
    {
        $profil = DaftarPenggunaDemo::kaprodi();

        return User::create([
            'username' => $profil['username'],
            'nama' => $profil['nama'],
            'password' => Hash::make($profil['password']),
            'role' => User::ROLE_KAPRODI,
        ]);
    }

    /** @return array<string, User> */
    private function seedMahasiswa(): array
    {
        $mahasiswaByNim = [];
        foreach (DaftarPenggunaDemo::namaMahasiswa() as $index => $nama) {
            $nim = sprintf('231101%04d', $index + 1);
            $mahasiswaByNim[$nim] = User::create([
                'username' => $nim,
                'nama' => $nama,
                'password' => Hash::make($nim),
                'role' => User::ROLE_MAHASISWA,
            ]);
        }

        return $mahasiswaByNim;
    }

    /** @return array<string, Dosen> */
    private function seedDosen(): array
    {
        $dosenByNama = [];
        foreach (DaftarPenggunaDemo::dosen() as $profil) {
            $dosenByNama[$profil['nama']] = Dosen::create([
                'nama' => $profil['nama'],
                'bidang' => $profil['bidang'],
                'kuota_maks' => $profil['kuota_maks'],
                'kuota_terisi' => 0,
            ]);
        }

        return $dosenByNama;
    }

    /**
     * @param  array<string, User>  $mahasiswaByNim
     * @param  array<string, Dosen>  $dosenByNama
     */
    private function seedPengajuan(User $kaprodi, array $mahasiswaByNim, array $dosenByNama): void
    {
        $waktuDasar = now()->subDays(10);

        foreach (DaftarProposalDisetujui::semua() as $urutan => $proposal) {
            $mahasiswa = $mahasiswaByNim[$proposal['nim']];
            $dosen = $dosenByNama[$proposal['dosen']];

            Pengajuan::create([
                'mahasiswa_id' => $mahasiswa->id,
                'dosen_id' => $dosen->id,
                'judul' => $proposal['judul'],
                'abstrak' => $proposal['abstrak'],
                'latar_belakang' => $proposal['latar_belakang'],
                'rumusan_masalah' => $proposal['rumusan_masalah'],
                'status' => Pengajuan::STATUS_DISETUJUI,
                'diproses_oleh' => $kaprodi->id,
                'diproses_pada' => $waktuDasar->copy()->addHours($urutan + 1),
                'kunci_aktif' => $mahasiswa->id,
            ]);
        }

        foreach (DaftarProposalMenunggu::semua() as $proposal) {
            $mahasiswa = $mahasiswaByNim[$proposal['nim']];
            $dosen = $dosenByNama[$proposal['dosen']];

            Pengajuan::create([
                'mahasiswa_id' => $mahasiswa->id,
                'dosen_id' => $dosen->id,
                'judul' => $proposal['judul'],
                'abstrak' => $proposal['abstrak'],
                'latar_belakang' => $proposal['latar_belakang'],
                'rumusan_masalah' => $proposal['rumusan_masalah'],
                'status' => Pengajuan::STATUS_MENUNGGU,
                'kunci_aktif' => $mahasiswa->id,
            ]);
        }
    }

    /** @param  array<string, Dosen>  $dosenByNama */
    private function sinkronkanKuotaTerisi(array $dosenByNama): void
    {
        foreach ($dosenByNama as $dosen) {
            $jumlahDisetujui = Pengajuan::where('dosen_id', $dosen->id)
                ->where('status', Pengajuan::STATUS_DISETUJUI)
                ->count();

            $dosen->update(['kuota_terisi' => $jumlahDisetujui]);
        }
    }
}
