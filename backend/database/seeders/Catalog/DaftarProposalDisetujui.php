<?php

namespace Database\Seeders\Catalog;

class DaftarProposalDisetujui
{
    /** @return list<array{nim: string, dosen: string, judul: string, abstrak: string, latar_belakang: string, rumusan_masalah: string}> */
    public static function semua(): array
    {
        return array_merge(
            self::sistemInformasiDanDataMining(),
            self::jaringanKomputer(),
            self::rplDanBasisData(),
        );
    }

    /** @return list<array{nim: string, dosen: string, judul: string, abstrak: string, latar_belakang: string, rumusan_masalah: string}> */
    private static function sistemInformasiDanDataMining(): array
    {
        return [
            [
                'nim' => '2311010001',
                'dosen' => 'Dr. Ahmad Fauzi, M.Kom.',
                'judul' => 'Sistem Informasi Manajemen Inventaris Laboratorium Komputer Berbasis Web dengan Barcode',
                'abstrak' => 'Penelitian ini merancang sistem informasi manajemen inventaris laboratorium berbasis web yang terintegrasi pemindaian barcode untuk mempercepat pencatatan peminjaman dan audit aset perangkat keras.',
                'latar_belakang' => 'Pencatatan peralatan laboratorium yang masih memakai buku log manual sering menyebabkan selisih stok, keterlambatan pelacakan barang dipinjam, dan kesulitan penyusunan laporan kondisi aset semesteran.',
                'rumusan_masalah' => 'Bagaimana merancang sistem inventaris berbasis barcode yang akurat dan mempercepat pelacakan aset?',
            ],
            [
                'nim' => '2311010002',
                'dosen' => 'Dr. Ahmad Fauzi, M.Kom.',
                'judul' => 'Rancang Bangun Sistem Informasi Pelayanan Akademik Fakultas Menggunakan Pendekatan REST API',
                'abstrak' => 'Pengembangan portal pelayanan administrasi akademik berbasis arsitektur REST API untuk menyatukan pengajuan surat aktif kuliah, legalisir, dan pemantauan status layanan mahasiswa secara daring.',
                'latar_belakang' => 'Layanan persuratan akademik masih tersebar di beberapa loket tanpa pelacakan status terpusat sehingga mahasiswa harus berulang kali datang menanyakan progres dokumen.',
                'rumusan_masalah' => 'Bagaimana membangun sistem pelayanan akademik terpadu dengan REST API dan pelacakan status real-time?',
            ],
            [
                'nim' => '2311010003',
                'dosen' => 'Dr. Ahmad Fauzi, M.Kom.',
                'judul' => 'Sistem Pendukung Keputusan Pemilihan Beasiswa Mahasiswa Menggunakan Metode TOPSIS',
                'abstrak' => 'Sistem pendukung keputusan berbasis web menggunakan metode Technique for Order Preference by Similarity to Ideal Solution untuk membantu panitia menyeleksi penerima beasiswa secara objektif.',
                'latar_belakang' => 'Proses seleksi beasiswa dengan banyak pelamar dan kriteria majemuk seperti IPK, penghasilan orang tua, dan prestasi rentan subjektivitas bila hanya diolah dengan lembar kerja manual.',
                'rumusan_masalah' => 'Bagaimana menerapkan metode TOPSIS dalam sistem pendukung keputusan seleksi beasiswa yang transparan?',
            ],
            [
                'nim' => '2311010004',
                'dosen' => 'Dr. Ahmad Fauzi, M.Kom.',
                'judul' => 'Sistem Informasi Pemantauan Magang Mahasiswa dan Evaluasi Mitra Industri Terintegrasi',
                'abstrak' => 'Platform terintegrasi untuk mencatat logbook harian magang mahasiswa, bimbingan dosen lapangan, serta penilaian kinerja oleh pembimbing industri secara terstruktur.',
                'latar_belakang' => 'Koordinator program studi kesulitan memantau keaktifan mahasiswa selama program magang di berbagai perusahaan karena laporan dikumpulkan terpisah di akhir semester.',
                'rumusan_masalah' => 'Bagaimana merancang sistem pemantauan logbook dan evaluasi magang mahasiswa secara terpadu?',
            ],
            [
                'nim' => '2311010005',
                'dosen' => 'Dr. Siti Rahmawati, M.T.',
                'judul' => 'Klasterisasi Pola Kelulusan Mahasiswa Menggunakan Algoritma K-Means untuk Pemetaan Masa Studi',
                'abstrak' => 'Studi data mining ini menerapkan algoritma K-Means pada riwayat nilai mata kuliah dasar dan jumlah SKS per semester untuk mengelompokkan profil mahasiswa berdasarkan kecenderungan lama studi.',
                'latar_belakang' => 'Program studi membutuhkan pemetaan dini terhadap pola capaian akademik mahasiswa agar pembimbing akademik dapat memberikan pendampingan yang tepat sasaran sebelum semester akhir.',
                'rumusan_masalah' => 'Bagaimana pola klaster mahasiswa yang terbentuk dengan K-Means berdasarkan histori indeks prestasi?',
            ],
            [
                'nim' => '2311010006',
                'dosen' => 'Dr. Siti Rahmawati, M.T.',
                'judul' => 'Prediksi Mahasiswa Berisiko Putus Studi Menggunakan Algoritma Random Forest pada Data Akademik',
                'abstrak' => 'Penelitian ini membangun model klasifikasi Random Forest untuk memprediksi risiko mahasiswa berhenti studi sejak semester keempat berdasarkan presensi, tren IPS, dan status pengulangan mata kuliah.',
                'latar_belakang' => 'Tingginya angka mahasiswa yang tidak melakukan registrasi ulang sering baru disadari setelah melewati batas masa studi sehingga intervensi akademik menjadi terlambat.',
                'rumusan_masalah' => 'Seberapa akurat model Random Forest dalam mendeteksi mahasiswa berisiko putus studi?',
            ],
        ];
    }

    /** @return list<array{nim: string, dosen: string, judul: string, abstrak: string, latar_belakang: string, rumusan_masalah: string}> */
    private static function jaringanKomputer(): array
    {
        return [
            [
                'nim' => '2311010007',
                'dosen' => 'Prof. Dr. Hendra Wijaya, M.Sc.',
                'judul' => 'Implementasi Software-Defined Networking untuk Optimasi Manajemen Bandwidth Jaringan Kampus',
                'abstrak' => 'Penerapan arsitektur Software-Defined Networking dengan kontroler terpusat untuk mengatur alokasi bandwidth dinamis antar gedung kuliah sesuai jadwal kepadatan trafik jaringan.',
                'latar_belakang' => 'Jaringan kampus tradisional sulit menyesuaikan prioritas trafik secara cepat saat jam kuliah berlangsung bersamaan dengan pelaksanaan ujian berbasis komputer.',
                'rumusan_masalah' => 'Bagaimana efektivitas SDN dalam mengoptimalkan pembagian bandwidth dibanding jaringan konvensional?',
            ],
            [
                'nim' => '2311010008',
                'dosen' => 'Prof. Dr. Hendra Wijaya, M.Sc.',
                'judul' => 'Analisis Kinerja Quality of Service pada Jaringan Nirkabel Gedung Kuliah Menggunakan Metode Queuing',
                'abstrak' => 'Evaluasi parameter delay, jitter, packet loss, dan throughput pada jaringan Wi-Fi gedung perkuliahan dengan membandingkan mekanisme antrean HTB dan PCQ pada jam sibuk.',
                'latar_belakang' => 'Kepadatan perangkat mahasiswa di ruang kelas kerap menurunkan kestabilan koneksi nirkabel sehingga mengganggu akses materi kuliah dan konferensi video.',
                'rumusan_masalah' => 'Metode antrean mana yang menghasilkan Quality of Service paling stabil pada beban tinggi?',
            ],
            [
                'nim' => '2311010009',
                'dosen' => 'Prof. Dr. Hendra Wijaya, M.Sc.',
                'judul' => 'Perancangan Sistem Load Balancing dan Failover Multi-ISP Berbasis Mikrotik pada Jaringan Fakultas',
                'abstrak' => 'Perancangan topologi jaringan dengan dua penyedia layanan internet menggunakan metode Per Connection Classifier dan mekanisme failover otomatis untuk menjaga ketersediaan koneksi.',
                'latar_belakang' => 'Gangguan pada satu jalur internet utama dapat melumpuhkan layanan akademik dan akses laboratorium apabila tidak tersedia jalur cadangan yang berpindah otomatis.',
                'rumusan_masalah' => 'Bagaimana rancangan load balancing dan failover yang meminimalkan waktu henti saat satu ISP terputus?',
            ],
            [
                'nim' => '2311010010',
                'dosen' => 'Prof. Dr. Hendra Wijaya, M.Sc.',
                'judul' => 'Simulasi dan Evaluasi Perutean Dinamis OSPF dan BGP pada Topologi Jaringan Multi-Kampus',
                'abstrak' => 'Simulasi komparatif waktu konvergensi dan efisiensi jalur paket antara protokol perutean OSPF dan BGP dalam menghubungkan tiga segmen jaringan kampus yang terpisah secara geografis.',
                'latar_belakang' => 'Pertumbuhan koneksi antar kampus membutuhkan protokol perutean yang mampu beradaptasi cepat terhadap putusnya tautan tanpa menimbulkan routing loop.',
                'rumusan_masalah' => 'Bagaimana perbandingan waktu konvergensi OSPF dan BGP ketika terjadi kegagalan tautan?',
            ],
            [
                'nim' => '2311010011',
                'dosen' => 'Prof. Dr. Hendra Wijaya, M.Sc.',
                'judul' => 'Pemantauan Lalu Lintas Jaringan Real-Time Berbasis SNMP dan Prometheus untuk Deteksi Anomali',
                'abstrak' => 'Pengembangan sistem pemantauan kesehatan perangkat jaringan yang mengumpulkan metrik antarmuka melalui SNMP ke Prometheus dan memicu peringatan dini saat lonjakan trafik tidak wajar.',
                'latar_belakang' => 'Administrator jaringan sering baru mengetahui terjadinya kemacetan atau kegagalan switch setelah menerima keluhan langsung dari pengguna di lapangan.',
                'rumusan_masalah' => 'Bagaimana integrasi SNMP dan Prometheus mendeteksi anomali trafik jaringan secara real-time?',
            ],
        ];
    }

    /** @return list<array{nim: string, dosen: string, judul: string, abstrak: string, latar_belakang: string, rumusan_masalah: string}> */
    private static function rplDanBasisData(): array
    {
        return [
            [
                'nim' => '2311010012',
                'dosen' => 'Dr. Nurul Hidayati, M.Kom.',
                'judul' => 'Penerapan Automated End-to-End Testing pada Aplikasi Web Akademik Menggunakan Playwright',
                'abstrak' => 'Implementasi rangkaian pengujian otomatis end-to-end berbasis Playwright dalam alur integrasi berkelanjutan untuk memverifikasi fitur krusial aplikasi akademik sebelum rilis produksi.',
                'latar_belakang' => 'Pengujian regresi manual pada setiap pembaruan modul aplikasi web memakan waktu lama dan kerap melewatkan bug integrasi antar halaman.',
                'rumusan_masalah' => 'Sejauh mana automated end-to-end testing menurunkan tingkat cacat regresi pada rilis aplikasi?',
            ],
            [
                'nim' => '2311010013',
                'dosen' => 'Dr. Nurul Hidayati, M.Kom.',
                'judul' => 'Refactoring Arsitektur Monolitik ke Modular Service pada Sistem Informasi Keuangan Kampus',
                'abstrak' => 'Studi kasus penerapan pola service layer dan pemisahan dependensi pada kode warisan monolitik guna meningkatkan keterujian unit serta kemudahan pemeliharaan fitur pembayaran.',
                'latar_belakang' => 'Kode logika bisnis yang menumpuk di dalam controller menyulitkan tim pengembang menambah metode pembayaran baru tanpa memicu efek samping pada modul lain.',
                'rumusan_masalah' => 'Bagaimana strategi refactoring ke modular service meningkatkan maintainability dan test coverage?',
            ],
            [
                'nim' => '2311010014',
                'dosen' => 'Dr. Nurul Hidayati, M.Kom.',
                'judul' => 'Evaluasi Kualitas Perangkat Lunak Sistem Pendaftaran Kuliah Menggunakan Standar ISO/IEC 25010',
                'abstrak' => 'Penelitian evaluatif yang mengukur delapan karakteristik kualitas perangkat lunak berdasarkan model ISO/IEC 25010 pada sistem pendaftaran kuliah daring menggunakan instrumen metrik dan uji beban.',
                'latar_belakang' => 'Keluhan mahasiswa terkait kelambatan antarmuka dan kejelasan pesan kesalahan saat pengisian kartu rencana studi memerlukan audit kualitas perangkat lunak yang terstandar.',
                'rumusan_masalah' => 'Bagaimana profil kualitas sistem pendaftaran kuliah menurut metrik standar ISO/IEC 25010?',
            ],
            [
                'nim' => '2311010015',
                'dosen' => 'Dr. Dewi Lestari, M.Kom.',
                'judul' => 'Optimasi Kueri Pelaporan Akademik Menggunakan Indexing Komposit dan Materialized View di MySQL',
                'abstrak' => 'Analisis peningkatan waktu eksekusi kueri agregasi transkrip nilai dan rekapitulasi kelulusan menggunakan strategi indeks komposit serta tabel ringkasan terindeks pada MySQL 8.',
                'latar_belakang' => 'Kueri laporan akademik yang menggabungkan jutaan baris tabel nilai mengalami penurunan performa tajam setiap menjelang masa yudisium.',
                'rumusan_masalah' => 'Seberapa besar penurunan waktu eksekusi kueri setelah penerapan indeks komposit dan tabel ringkasan?',
            ],
            [
                'nim' => '2311010016',
                'dosen' => 'Dr. Dewi Lestari, M.Kom.',
                'judul' => 'Perancangan Replikasi Master-Replica MySQL 8 untuk Ketersediaan Tinggi Sistem Informasi Kampus',
                'abstrak' => 'Implementasi arsitektur replikasi berbasis GTID pada MySQL 8 dengan pemisahan lalu lintas baca dan tulis untuk meningkatkan ketahanan layanan basis data terhadap kegagalan simpul.',
                'latar_belakang' => 'Ketergantungan seluruh aplikasi kampus pada satu instans basis data tunggal berisiko menyebabkan penghentian layanan menyeluruh ketika server mengalami gangguan perangkat keras.',
                'rumusan_masalah' => 'Bagaimana konfigurasi replikasi GTID menjaga konsistensi data dan mengurangi lag pembacaan?',
            ],
            [
                'nim' => '2311010017',
                'dosen' => 'Dr. Dewi Lestari, M.Kom.',
                'judul' => 'Analisis Dampak Tingkat Isolasi Transaksi dan Penguncian Baris terhadap Konkurensi Basis Data Relasional',
                'abstrak' => 'Eksperimen komparatif antara penguncian pesimis SELECT FOR UPDATE dan optimis pada tingkat isolasi REPEATABLE READ di MySQL InnoDB dalam skenario transaksi kuota berkapasitas terbatas.',
                'latar_belakang' => 'Kondisi balap pada pembaruan stok atau kuota yang diakses serentak dapat melanggar aturan bisnis apabila mekanisme penguncian baris basis data tidak dirancang dengan tepat.',
                'rumusan_masalah' => 'Bagaimana perbedaan konsistensi dan latensi antara penguncian pesimis dan optimis saat beban serentak?',
            ],
            [
                'nim' => '2311010018',
                'dosen' => 'Dr. Dewi Lestari, M.Kom.',
                'judul' => 'Desain Skema Data Warehouse untuk Analisis Beban Mengajar dan Sebaran Nilai Mahasiswa',
                'abstrak' => 'Perancangan model skema bintang data warehouse beserta proses ETL dari basis data operasional akademik guna mendukung analisis multidimensi sebaran nilai dan rasio dosen-mahasiswa.',
                'latar_belakang' => 'Data akademik historis yang tersimpan di berbagai tabel transaksional sulit dianalisis lintas tahun ajaran tanpa membebani performa server operasional.',
                'rumusan_masalah' => 'Bagaimana desain skema bintang dan proses ETL yang mendukung analisis akademik lintas periode?',
            ],
        ];
    }
}
