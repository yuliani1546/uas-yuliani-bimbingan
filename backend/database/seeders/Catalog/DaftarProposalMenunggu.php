<?php

namespace Database\Seeders\Catalog;

class DaftarProposalMenunggu
{
    /** @return list<array{nim: string, dosen: string, judul: string, abstrak: string, latar_belakang: string, rumusan_masalah: string}> */
    public static function semua(): array
    {
        return array_merge(
            self::sistemInformasiDanDataMining(),
            self::keamananInformasiBagianSatu(),
            self::keamananInformasiBagianDua(),
        );
    }

    /** @return list<array{nim: string, dosen: string, judul: string, abstrak: string, latar_belakang: string, rumusan_masalah: string}> */
    private static function sistemInformasiDanDataMining(): array
    {
        return [
            [
                'nim' => '2311010019',
                'dosen' => 'Dr. Ahmad Fauzi, M.Kom.',
                'judul' => 'Sistem Informasi Pengelolaan Arsip Surat Masuk dan Keluar Berbasis Disposisi Digital',
                'abstrak' => 'Rancang bangun aplikasi tata persuratan elektronik yang mendukung penomoran otomatis, lembar disposisi berjenjang, serta pencarian arsip dokumen berdasarkan kata kunci.',
                'latar_belakang' => 'Pengarsipan surat fisik di sekretariat jurusan memperlambat tindak lanjut disposisi pimpinan dan menyulitkan pencarian kembali dokumen lama saat audit akreditasi.',
                'rumusan_masalah' => 'Bagaimana membangun sistem disposisi surat digital yang mempercepat alur persetujuan pimpinan?',
            ],
            [
                'nim' => '2311010020',
                'dosen' => 'Dr. Ahmad Fauzi, M.Kom.',
                'judul' => 'Pengembangan Dashboard Eksekutif Kinerja Akademik Program Studi Berbasis Business Intelligence',
                'abstrak' => 'Sistem visualisasi indikator kinerja utama program studi mencakup kelulusan tepat waktu, rasio pembimbingan, dan serapan lulusan dalam antarmuka analitik interaktif.',
                'latar_belakang' => 'Pimpinan jurusan membutuhkan ringkasan indikator kinerja akademik secara cepat tanpa harus menyusun rekap tabel secara manual dari berbagai berkas terpisah.',
                'rumusan_masalah' => 'Bagaimana merancang dashboard eksekutif yang menyajikan indikator kinerja program studi secara akurat?',
            ],
            [
                'nim' => '2311010021',
                'dosen' => 'Dr. Ahmad Fauzi, M.Kom.',
                'judul' => 'Sistem Informasi Penjadwalan Ruang Kuliah dan Deteksi Bentrok Otomatis pada Fakultas Teknik',
                'abstrak' => 'Aplikasi penyusunan jadwal perkuliahan berbasis web yang memvalidasi ketersediaan ruang, kapasitas kelas, dan jadwal dosen secara otomatis guna mencegah bentrok penggunaan ruangan.',
                'latar_belakang' => 'Penyusunan jadwal kuliah di awal semester secara manual kerap memicu tumpang tindih penggunaan ruang kelas maupun jadwal mengajar dosen.',
                'rumusan_masalah' => 'Bagaimana algoritma validasi jadwal dapat mendeteksi dan mencegah bentrok ruang serta waktu kuliah?',
            ],
            [
                'nim' => '2311010022',
                'dosen' => 'Dr. Siti Rahmawati, M.T.',
                'judul' => 'Analisis Sentimen Ulasan Layanan Perpustakaan Kampus Menggunakan Metode Naive Bayes',
                'abstrak' => 'Klasifikasi teks ulasan pemustaka ke dalam kategori positif, netral, dan negatif menggunakan prapemrosesan bahasa Indonesia, pembobotan TF-IDF, dan algoritma Multinomial Naive Bayes.',
                'latar_belakang' => 'Kuesioner kepuasan layanan perpustakaan menghasilkan ratusan komentar terbuka yang sulit dirangkum secara konsisten tanpa bantuan klasifikasi sentimen otomatis.',
                'rumusan_masalah' => 'Bagaimana tingkat akurasi Naive Bayes dan TF-IDF dalam mengklasifikasikan ulasan pemustaka?',
            ],
        ];
    }

    /** @return list<array{nim: string, dosen: string, judul: string, abstrak: string, latar_belakang: string, rumusan_masalah: string}> */
    private static function keamananInformasiBagianSatu(): array
    {
        return [
            [
                'nim' => '2311010023',
                'dosen' => 'Dr. Rizky Maulana, M.T.',
                'judul' => 'Implementasi Sistem Deteksi Intrusi Berbasis Suricata untuk Mitigasi Serangan Brute Force SSH',
                'abstrak' => 'Penerapan mesin inspeksi paket Suricata yang dikombinasikan dengan aturan pemblokiran otomatis untuk mendeteksi dan menahan upaya penebakan kata sandi SSH pada server laboratorium.',
                'latar_belakang' => 'Server yang terhubung ke jaringan publik terus-menerus menjadi sasaran pemindaian port dan percobaan masuk SSH berulang oleh bot otomatis.',
                'rumusan_masalah' => 'Bagaimana efektivitas aturan Suricata dalam mendeteksi dan memitigasi serangan brute force SSH?',
            ],
            [
                'nim' => '2311010024',
                'dosen' => 'Dr. Rizky Maulana, M.T.',
                'judul' => 'Pengamanan Pertukaran Data REST API Akademik Menggunakan JSON Web Encryption dan OAuth 2.0',
                'abstrak' => 'Perancangan lapisan keamanan pertukaran data mahasiswa antar layanan dengan mengombinasikan otorisasi OAuth 2.0 dan enkripsi muatan JSON Web Encryption.',
                'latar_belakang' => 'Integrasi data nilai dan identitas mahasiswa antar aplikasi kampus memerlukan perlindungan terhadap penyadapan muatan sensitif serta pembatasan hak akses antar klien.',
                'rumusan_masalah' => 'Bagaimana integrasi OAuth 2.0 dan JWE melindungi kerahasiaan data pada pertukaran REST API?',
            ],
            [
                'nim' => '2311010025',
                'dosen' => 'Dr. Rizky Maulana, M.T.',
                'judul' => 'Analisis Kerentanan Aplikasi Web Kampus Menggunakan Standar OWASP ASVS dan Pengujian Penetrasi',
                'abstrak' => 'Audit keamanan aplikasi web layanan mahasiswa berdasarkan daftar periksa OWASP Application Security Verification Standard Level 2 yang divalidasi melalui uji penetrasi terkendali.',
                'latar_belakang' => 'Pengembangan fitur baru yang cepat tanpa verifikasi keamanan berisiko meninggalkan celah kontrol akses dan eksposur data sensitif di sisi peladen.',
                'rumusan_masalah' => 'Kerentanan apa saja yang ditemukan melalui standar OWASP ASVS dan bagaimana langkah mitigasinya?',
            ],
            [
                'nim' => '2311010026',
                'dosen' => 'Dr. Rizky Maulana, M.T.',
                'judul' => 'Implementasi Autentikasi Dua Faktor Berbasis Time-Based One-Time Password pada Portal Mahasiswa',
                'abstrak' => 'Penambahan mekanisme verifikasi langkah kedua menggunakan algoritma TOTP RFC 6238 dengan penyimpanan rahasia terenkripsi pada proses login akun pengguna berhak akses tinggi.',
                'latar_belakang' => 'Penggunaan autentikasi tunggal hanya dengan kata sandi rentan disalahgunakan apabila kredensial pengguna bocor melalui serangan phishing.',
                'rumusan_masalah' => 'Bagaimana penerapan TOTP meningkatkan ketahanan mekanisme login terhadap pengambilalihan akun?',
            ],
            [
                'nim' => '2311010027',
                'dosen' => 'Dr. Rizky Maulana, M.T.',
                'judul' => 'Deteksi Serangan SQL Injection Menggunakan Ekstraksi Pola Payload dan Klasifikasi Support Vector Machine',
                'abstrak' => 'Penelitian ini melatih model Support Vector Machine dengan fitur leksikal dan panjang kueri HTTP untuk membedakan permintaan normal dari payload serangan SQL injection.',
                'latar_belakang' => 'Aturan tanda tangan statis pada firewall aplikasi web sering gagal mengenali variasi payload SQL injection yang disamarkan dengan teknik encoding tertentu.',
                'rumusan_masalah' => 'Bagaimana kinerja Support Vector Machine dalam mengenali payload SQL injection yang terobfuskasi?',
            ],
        ];
    }

    /** @return list<array{nim: string, dosen: string, judul: string, abstrak: string, latar_belakang: string, rumusan_masalah: string}> */
    private static function keamananInformasiBagianDua(): array
    {
        return [
            [
                'nim' => '2311010028',
                'dosen' => 'Dr. Rizky Maulana, M.T.',
                'judul' => 'Rancang Bangun Sistem Audit Trail Terenkripsi untuk Menjaga Integritas Log Transaksi Akademik',
                'abstrak' => 'Pengembangan mekanisme pencatatan jejak audit berantai hash kriptografis guna memastikan catatan perubahan data nilai tidak dapat dimanipulasi tanpa terdeteksi.',
                'latar_belakang' => 'Catatan aktivitas sistem yang disimpan sebagai baris teks biasa rentan diubah atau dihapus oleh pihak tidak berwenang untuk menutupi jejak modifikasi data.',
                'rumusan_masalah' => 'Bagaimana struktur rantai hash menjamin pembuktian integritas catatan log aktivitas akademik?',
            ],
            [
                'nim' => '2311010029',
                'dosen' => 'Dr. Rizky Maulana, M.T.',
                'judul' => 'Evaluasi Keamanan Konfigurasi Kontainer Docker Menggunakan Benchmark CIS untuk Layanan Web',
                'abstrak' => 'Evaluasi tingkat kepatuhan konfigurasi daemon dan image Docker pada lingkungan deploy aplikasi web menggunakan standar Center for Internet Security Benchmark.',
                'latar_belakang' => 'Penggunaan kontainer dengan hak akses root bawaan dan image dasar yang tidak dipindai berpotensi memperluas dampak peretasan jika aplikasi web berhasil dieksploitasi.',
                'rumusan_masalah' => 'Celah konfigurasi apa yang paling umum terjadi dan bagaimana perbaikannya sesuai CIS Benchmark?',
            ],
            [
                'nim' => '2311010030',
                'dosen' => 'Dr. Rizky Maulana, M.T.',
                'judul' => 'Penerapan Rate Limiting dan Web Application Firewall untuk Mitigasi Serangan DDoS Layer Aplikasi',
                'abstrak' => 'Perancangan arsitektur pembatasan laju permintaan per IP dan penyaringan pola anomali pada reverse proxy Nginx untuk menjaga ketersediaan API saat dibanjiri permintaan palsu.',
                'latar_belakang' => 'Lonjakan permintaan HTTP terdistribusi pada endpoint berat seperti pencarian dan pelaporan dapat menghabiskan sumber daya CPU peladen dengan cepat.',
                'rumusan_masalah' => 'Bagaimana konfigurasi rate limiting menjaga responsivitas layanan tanpa memblokir pengguna sah?',
            ],
            [
                'nim' => '2311010031',
                'dosen' => 'Dr. Rizky Maulana, M.T.',
                'judul' => 'Analisis Forensik Digital Artefak Browser pada Kasus Simulasi Kebocoran Kredensial Pengguna',
                'abstrak' => 'Investigasi forensik terhadap artefak riwayat peramban, cache sesi, dan berkas penyimpanan lokal untuk merekonstruksi kronologi kebocoran kredensial dalam skenario simulasi.',
                'latar_belakang' => 'Proses penelusuran insiden keamanan sisi klien membutuhkan metodologi terstruktur untuk mengekstrak bukti digital yang valid dari artefak peramban.',
                'rumusan_masalah' => 'Artefak browser apa yang paling informatif untuk merekonstruksi alur kebocoran kredensial?',
            ],
            [
                'nim' => '2311010032',
                'dosen' => 'Dr. Rizky Maulana, M.T.',
                'judul' => 'Manajemen Rahasia dan Rotasi Kunci Otomatis Menggunakan HashiCorp Vault pada Layanan Mikro',
                'abstrak' => 'Implementasi penyimpanan kredensial dinamis dan rotasi kata sandi basis data otomatis menggunakan HashiCorp Vault agar rahasia aplikasi tidak tertanam permanen di berkas konfigurasi.',
                'latar_belakang' => 'Penyimpanan kredensial basis data secara statis dalam berkas lingkungan meningkatkan risiko kebocoran jangka panjang ketika repositori atau peladen terkompromi.',
                'rumusan_masalah' => 'Bagaimana integrasi HashiCorp Vault mengotomatiskan rotasi kredensial tanpa mengganggu layanan?',
            ],
        ];
    }
}
