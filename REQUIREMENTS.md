# REQUIREMENTS.md — Thesis Guidance System

Tema 5: Kuota dan Bimbingan Tugas Akhir. Dokumen ini adalah sumber kebenaran aturan bisnis, fitur, dan skenario. Jika kode bertentangan dengan dokumen ini, kode yang salah.

## 1. Tujuan

Mahasiswa mengajukan judul tugas akhir dan memilih dosen pembimbing. Kaprodi menyetujui atau menolak pengajuan. Setiap dosen punya **batas kuota bimbingan absolut** yang tidak boleh terlampaui dalam kondisi apa pun, termasuk saat banyak persetujuan masuk bersamaan.

## 2. Aktor

| Aktor | Login | Tugas |
|---|---|---|
| Mahasiswa | NIM + password | Melihat dosen dan kuota, mengajukan judul, memantau status |
| Kaprodi | NIP + password | Memproses pengajuan, mengatur kuota dosen, menjalankan uji beban |
| Dosen | Tidak ada | Hanya data (nama, bidang, kuota). Tidak punya akun. |

## 3. Aturan bisnis

| ID | Aturan |
|---|---|
| BR-01 | Setiap dosen punya `kuota_maks` (bawaan 5). Jumlah mahasiswa yang disetujui untuk satu dosen tidak boleh melebihi `kuota_maks`. |
| BR-02 | Kuota hanya terpakai saat pengajuan **disetujui**. Pengajuan berstatus menunggu tidak memakan kuota. |
| BR-03 | Persetujuan ke-(kuota_maks + 1) harus ditolak mutlak oleh database, apa pun kecepatan klik atau delay antarmuka. |
| BR-04 | Satu mahasiswa hanya boleh punya satu pengajuan aktif (menunggu atau disetujui). |
| BR-05 | Pengajuan wajib berisi dosen tujuan, judul, abstrak, latar belakang, dan rumusan masalah. |
| BR-06 | Status pengajuan: `menunggu`, `disetujui`, `ditolak`, `dibatalkan`. Hanya `menunggu` yang bisa berubah. |
| BR-07 | Pengajuan yang sudah diproses tidak boleh diproses lagi. Dua Kaprodi yang menyetujui pengajuan yang sama hanya menghasilkan satu hasil. |
| BR-08 | Penolakan wajib disertai alasan. |
| BR-09 | Kaprodi tidak boleh menurunkan `kuota_maks` di bawah jumlah mahasiswa yang sudah disetujui. |
| BR-10 | Sisa kuota yang tampil di layar mahasiswa hanya informasi, bukan jaminan. Keputusan akhir ada di transaksi persetujuan. |
| BR-11 | Mahasiswa tidak bisa mengajukan ke dosen yang kuotanya sudah penuh saat pengajuan dikirim (pagar UX, bukan pagar utama). |

## 4. Kebutuhan fungsional

Prioritas: **M** wajib, **S** disarankan jika waktu cukup.

### Mahasiswa

| ID | Fitur | P |
|---|---|---|
| FR-01 | Login dengan NIM dan password. Satu kartu di tengah layar. | M |
| FR-02 | Beranda: banner sambutan, kartu status pengajuan, ringkasan kuota semua dosen. | M |
| FR-03 | Pengajuan 2 langkah: (1) pilih dosen dari kartu dengan meter kuota, (2) isi judul, abstrak, latar belakang, rumusan masalah. | M |
| FR-04 | Halaman status pengajuan: riwayat, status berwarna, alasan penolakan bila ditolak. | M |
| FR-05 | Batalkan pengajuan yang masih menunggu. | S |
| FR-06 | Logout. | M |

### Kaprodi

| ID | Fitur | P |
|---|---|---|
| FR-10 | Login dengan NIP dan password. | M |
| FR-11 | Dashboard: jumlah dosen, slot terisi, pengajuan menunggu. | M |
| FR-12 | Daftar pengajuan dengan filter status. Tombol Setujui dan Tolak (dengan alasan). | M |
| FR-13 | Baris pengajuan menandai "Dosen penuh" bila kuota dosen tujuan sudah habis. | M |
| FR-14 | Daftar dosen dengan meter kuota dan ubah `kuota_maks`. | M |
| FR-15 | **Panel Uji Beban**: pilih dosen, tembakkan persetujuan semua pengajuan menunggu miliknya secara serentak, tampilkan hasil per request dan ringkasan. | M |
| FR-16 | Tombol reset data demo (hanya di lingkungan lokal). | M |
| FR-17 | Log aktivitas: siapa melakukan apa dan kapan. | S |

## 5. Kebutuhan non-fungsional

- **NFR-01 Integritas**: kuota tidak pernah melebihi `kuota_maks`, juga bukan karena bug aplikasi. Database punya pagar sendiri (lihat ARCHITECTURE.md).
- **NFR-02 Konkurensi**: 10 persetujuan serentak ke dosen yang sisa kuotanya 5 menghasilkan tepat 5 berhasil dan 5 ditolak, berulang kali tanpa hasil berbeda.
- **NFR-03 Pesan error jelas**: penolakan kuota mengembalikan kode `KUOTA_PENUH` dan pesan bahasa Indonesia, server tetap responsif.
- **NFR-04 Keamanan**: password di-hash, endpoint Kaprodi hanya untuk peran Kaprodi, mahasiswa hanya melihat pengajuannya sendiri.
- **NFR-05 Satu perintah**: aplikasi berjalan lengkap dengan `npm start` dari root repo.
- **NFR-06 Kualitas kode**: skor aislop minimal 85 untuk `backend` dan `frontend`.
- **NFR-07 Tampilan**: palet burgundy dan gold, tanpa warna hijau, tanpa tampilan polos.

## 6. The 30% Hard Problem

Dosen A kuota 5, sudah menyetujui 4 mahasiswa, lalu 3 pengajuan menunggu disetujui pada saat yang sama. Hasil yang benar: **tepat 1 berhasil**, 2 lainnya ditolak `KUOTA_PENUH`, `kuota_terisi` akhir = 5, dan tidak ada kondisi di mana angkanya menjadi 6 atau 7.

Solusi (rinci di ARCHITECTURE.md): transaksi ACID, kunci baris dosen (`SELECT ... FOR UPDATE`), hitung ulang kuota di dalam kunci, dan `CHECK` constraint sebagai pagar terakhir.

## 7. Data contoh (seeder)

Semua nama berupa nama orang, bukan "Dosen 1" atau "Mahasiswa 1". Password awal mahasiswa = NIM. Data ini hanya untuk demo.

**Kaprodi**: Dr. Muhammad Iqbal, M.Kom. — username `198001012005011001`, password `kaprodi123`.

**Dosen** (kuota_maks 5 semua):

| Dosen | Bidang | Disetujui | Keterangan demo |
|---|---|---|---|
| Dr. Ahmad Fauzi, M.Kom. | Sistem informasi | 4 | Sisa 1, punya 3 pengajuan menunggu. Skenario slide. |
| Dr. Siti Rahmawati, M.T. | Data mining | 2 | 1 pengajuan menunggu |
| Prof. Dr. Hendra Wijaya, M.Sc. | Jaringan komputer | 5 | Penuh |
| Dr. Nurul Hidayati, M.Kom. | Rekayasa perangkat lunak | 3 | Tanpa pengajuan menunggu |
| Dr. Rizky Maulana, M.T. | Keamanan informasi | 0 | 10 pengajuan menunggu. Skenario beban. |
| Dr. Dewi Lestari, M.Kom. | Basis data | 4 | Sisa 1 |

**Mahasiswa** (40 orang, NIM `2311010001` sampai `2311010040`, NIM = nomor urut):

| No | Nama | Kondisi awal |
|---|---|---|
| 1–4 | Budi Santoso, Citra Ayu Lestari, Dimas Prasetyo, Eka Putri Wulandari | Disetujui, Dr. Ahmad Fauzi |
| 5–6 | Fajar Nugroho, Gita Permata Sari | Disetujui, Dr. Siti Rahmawati |
| 7–11 | Hafidz Ramadhan, Indah Kurniasih, Joko Susilo, Kartika Dewi, Lukman Hakim | Disetujui, Prof. Dr. Hendra Wijaya |
| 12–14 | Maya Anggraini, Naufal Aziz, Olivia Rahmawati | Disetujui, Dr. Nurul Hidayati |
| 15–18 | Putra Mahendra, Qonita Zahra, Rangga Saputra, Salsabila Nur Aini | Disetujui, Dr. Dewi Lestari |
| 19–21 | Taufik Hidayat, Umi Kalsum, Vina Oktaviani | Menunggu, Dr. Ahmad Fauzi |
| 22 | Wahyu Setiawan | Menunggu, Dr. Siti Rahmawati |
| 23–32 | Zahra Aulia, Aditya Firmansyah, Bella Safitri, Candra Wijaya, Dian Pertiwi, Erlangga Putra, Farah Nabila, Galih Permana, Hana Maharani, Irfan Maulana | Menunggu, Dr. Rizky Maulana |
| 33–39 | Jihan Fadhila, Kevin Alfarizi, Laila Munawaroh, Muhammad Rifqi, Nadia Khairunnisa, Oka Wicaksono, Pandu Ardiansyah | Belum mengajukan |
| 40 | Yuliani | Belum mengajukan. Akun utama untuk demo sisi mahasiswa. |

Setiap pengajuan contoh punya judul, abstrak, latar belakang, dan rumusan masalah yang masuk akal untuk bidang dosennya. Seeder memakai daftar judul nyata, bukan teks pengisi.

## 8. Skenario uji dan demo

| ID | Skenario | Hasil yang benar |
|---|---|---|
| S-01 | Login Yuliani (NIM 2311010040), lihat beranda | Status "Belum ada pengajuan", kuota 6 dosen tampil |
| S-02 | Yuliani mengajukan ke Dr. Nurul Hidayati | Status menjadi Menunggu |
| S-03 | Yuliani mengajukan lagi saat masih menunggu | Ditolak `PENGAJUAN_AKTIF_ADA` |
| S-04 | Mahasiswa mengajukan ke Prof. Dr. Hendra Wijaya (penuh) | Ditolak `KUOTA_PENUH` |
| S-05 | Kaprodi menyetujui satu pengajuan Dr. Ahmad Fauzi | Kuota menjadi 5/5, dosen ditandai penuh |
| S-06 | Setelah S-05, Kaprodi menyetujui pengajuan Dr. Ahmad Fauzi yang lain | Ditolak `KUOTA_PENUH`, kuota tetap 5/5 |
| S-07 | **Uji beban A**: reset, lalu setujui serentak 3 pengajuan Dr. Ahmad Fauzi | 1 berhasil, 2 ditolak, kuota akhir 5/5 |
| S-08 | **Uji beban B**: reset, lalu setujui serentak 10 pengajuan Dr. Rizky Maulana | 5 berhasil, 5 ditolak, kuota akhir 5/5 |
| S-09 | **Bukti multi-proses**: 10 server di port 8001–8010 menerima 10 persetujuan serentak | Hasil sama dengan S-08 |
| S-10 | Setujui pengajuan yang sama dua kali serentak | 1 berhasil, 1 ditolak `PENGAJUAN_SUDAH_DIPROSES` |
| S-11 | Kaprodi menurunkan kuota Dr. Nurul Hidayati ke 2 (sudah 3 disetujui) | Ditolak `KUOTA_DI_BAWAH_TERISI` |
| S-12 | Mahasiswa membuka endpoint Kaprodi | Ditolak 403 `DILARANG` |

Presentasi memperagakan S-07, S-08, dan S-09 sebagai inti, bukan happy path.

## 9. Di luar cakupan

Akun dosen, upload file proposal, editor teks kaya, notifikasi email, ubah password, pendaftaran akun, pembatalan setelah disetujui, integrasi dengan SIAKAD atau SIMTA.

## 10. Halaman

| Aktor | Halaman |
|---|---|
| Umum | Login |
| Mahasiswa | Beranda, Pengajuan judul (2 langkah), Status pengajuan |
| Kaprodi | Dashboard, Pengajuan masuk, Dosen dan kuota, Uji beban |
