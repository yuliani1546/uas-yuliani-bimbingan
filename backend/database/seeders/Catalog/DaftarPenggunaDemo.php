<?php

namespace Database\Seeders\Catalog;

class DaftarPenggunaDemo
{
    /** @return array{username: string, nama: string, password: string} */
    public static function kaprodi(): array
    {
        return [
            'username' => '198001012005011001',
            'nama' => 'Dr. Muhammad Iqbal, M.Kom.',
            'password' => 'kaprodi123',
        ];
    }

    /** @return list<array{nama: string, bidang: string, kuota_maks: int}> */
    public static function dosen(): array
    {
        return [
            ['nama' => 'Dr. Ahmad Fauzi, M.Kom.', 'bidang' => 'Sistem informasi', 'kuota_maks' => 5],
            ['nama' => 'Dr. Siti Rahmawati, M.T.', 'bidang' => 'Data mining', 'kuota_maks' => 5],
            ['nama' => 'Prof. Dr. Hendra Wijaya, M.Sc.', 'bidang' => 'Jaringan komputer', 'kuota_maks' => 5],
            ['nama' => 'Dr. Nurul Hidayati, M.Kom.', 'bidang' => 'Rekayasa perangkat lunak', 'kuota_maks' => 5],
            ['nama' => 'Dr. Rizky Maulana, M.T.', 'bidang' => 'Keamanan informasi', 'kuota_maks' => 5],
            ['nama' => 'Dr. Dewi Lestari, M.Kom.', 'bidang' => 'Basis data', 'kuota_maks' => 5],
        ];
    }

    /** @return list<string> */
    public static function namaMahasiswa(): array
    {
        return [
            'Budi Santoso', 'Citra Ayu Lestari', 'Dimas Prasetyo', 'Eka Putri Wulandari',
            'Fajar Nugroho', 'Gita Permata Sari', 'Hafidz Ramadhan', 'Indah Kurniasih',
            'Joko Susilo', 'Kartika Dewi', 'Lukman Hakim', 'Maya Anggraini',
            'Naufal Aziz', 'Olivia Rahmawati', 'Putra Mahendra', 'Qonita Zahra',
            'Rangga Saputra', 'Salsabila Nur Aini', 'Taufik Hidayat', 'Umi Kalsum',
            'Vina Oktaviani', 'Wahyu Setiawan', 'Zahra Aulia', 'Aditya Firmansyah',
            'Bella Safitri', 'Candra Wijaya', 'Dian Pertiwi', 'Erlangga Putra',
            'Farah Nabila', 'Galih Permana', 'Hana Maharani', 'Irfan Maulana',
            'Jihan Fadhila', 'Kevin Alfarizi', 'Laila Munawaroh', 'Muhammad Rifqi',
            'Nadia Khairunnisa', 'Oka Wicaksono', 'Pandu Ardiansyah', 'Yuliani',
        ];
    }
}
