# TASKS.md — Papan Kanban

Kerjakan **dari atas ke bawah**, satu task pada satu waktu. Pindahkan task antar kolom dengan memindahkan baris. Setiap task selesai hanya jika memenuhi Definition of Done di RULES.md (test lulus, aislop 85 atau lebih, dicoba end-to-end).

Perintah untuk AI: *"Baca REQUIREMENTS.md, ARCHITECTURE.md, RULES.md. Kerjakan hanya task T-xx. Setelah selesai, jalankan test dan `npx aislop scan`."*

## Sedang dikerjakan

_(kosong)_

## Selesai

_(kosong)_

## Backlog

### Fase 0 — Persiapan

**T-00 Cek lingkungan**
- Periksa di PowerShell: `php -v` (8.3), `composer -V`, `node -v` (20 atau lebih baru), `npm -v`.
- Periksa MySQL 8 di port 3307 dengan path lengkap ke `mysql.exe` atau `-P 3307`. Jangan memakai MariaDB XAMPP di port 3306.
- Buat database `thesis_guidance`.
- Selesai jika: `php artisan` bisa jalan nanti dan koneksi ke MySQL 8 port 3307 berhasil.

**T-01 Kerangka repo**
- Buat `backend/` (Laravel 12) dan `frontend/` (Vue 3 + Vite, dengan Router dan Pinia).
- Buat `package.json` di root dengan skrip `setup`, `start`, `reset-demo`, `demo:konkurensi`, `test`, `scan` (lihat ARCHITECTURE.md bagian 9).
- Buat `.gitignore`, `.env.example` di kedua folder, lalu `git init`.
- Selesai jika: `npm start` menampilkan halaman Laravel di port 8000 dan Vue di port 5173.

### Fase 1 — Database dan data

**T-02 Migrasi dan model**
- Tabel `users`, `dosen`, `pengajuan`, `log_aktivitas` sesuai ERD.
- Wajib: `CHECK` kuota dosen, `UNIQUE kunci_aktif`, ENUM status, semua FK.
- Model dan relasi Eloquent.
- Selesai jika: `migrate:fresh` sukses di MySQL 8 dan penulisan `kuota_terisi > kuota_maks` langsung lewat SQL ditolak.

**T-03 Seeder data bernama**
- Seed sesuai REQUIREMENTS.md bagian 7: 1 Kaprodi, 6 dosen, 40 mahasiswa bernama, pengajuan disetujui dan menunggu sesuai tabel.
- Judul dan uraian pengajuan realistis. Password di-hash.
- Selesai jika: `kuota_terisi` tiap dosen sama dengan jumlah pengajuan disetujui (4, 2, 5, 3, 0, 4) dan Yuliani (2311010040) belum punya pengajuan.

### Fase 2 — Backend (REST API)

**T-04 Autentikasi dan peran**
- `POST /login`, `POST /logout`, `GET /me` dengan Sanctum. Middleware `EnsureRole`.
- Format error sesuai ARCHITECTURE.md (`KREDENSIAL_SALAH`, `TIDAK_TERAUTENTIKASI`, `DILARANG`).
- Selesai jika: S-12 lolos dan login NIM/NIP berhasil dengan password seeder.

**T-05 Dosen dan pengajuan saya**
- `GET /dosen` (dengan `sisa_kuota` dan `penuh`), `GET /pengajuan/saya`.
- Selesai jika: data sesuai seeder dan mahasiswa tidak bisa melihat pengajuan orang lain.

**T-06 Ajukan dan batalkan pengajuan**
- `POST /pengajuan` dengan FormRequest, `POST /pengajuan/{id}/batal`.
- Selesai jika: S-02, S-03, S-04 lolos.

**T-07 Persetujuan berkunci (THE 30%)**
- `PersetujuanService::setujui` sesuai alur ARCHITECTURE.md bagian 5, termasuk percobaan ulang deadlock dan log aktivitas.
- `POST /pengajuan/{id}/setujui` dan `POST /pengajuan/{id}/tolak`, pemetaan exception ke 409.
- `GET /pengajuan` (filter status dan dosen) untuk Kaprodi.
- Selesai jika: S-05, S-06, S-10 lolos.

**T-08 Ubah kuota dan log**
- `PATCH /dosen/{id}/kuota` dengan kunci baris dosen, `GET /log`.
- Selesai jika: S-11 lolos.

**T-09 Test Hard Problem**
- `tests/Feature/PersetujuanKuotaTest` sesuai RULES.md bagian 9, plus test auth dan pengajuan.
- Selesai jika: `npm test` hijau.

**T-10 Reset demo dan skrip multi-port**
- `POST /demo/reset` (hanya `APP_ENV=local`).
- `scripts/uji-konkurensi.mjs`: jalankan `php artisan serve` di port 8001–8010, login Kaprodi, reset, tembak 1 persetujuan per port serentak untuk 10 pengajuan Dr. Rizky Maulana, cetak tabel hasil, matikan semua server.
- Selesai jika: hasil selalu 5 berhasil, 5 `KUOTA_PENUH`, kuota akhir 5/5, diulang minimal 5 kali dengan hasil sama (S-09).

### Fase 3 — Frontend (Vue 3, Burgundy dan Gold)

**T-11 Fondasi tampilan**
- `tokens.css` (palet RULES.md bagian 7), `base.css`, router dengan guard peran, store `auth`, client Axios dengan interceptor, `AuthLayout`, `AppLayout` (sidebar dan header), `ToastHost`.
- Komponen `KuotaMeter`, `DosenCard`, `StatusBadge`, `StatCard`.
- Selesai jika: layout tampil dengan palet benar, tanpa warna hijau atau biru.

**T-12 Halaman login**
- Satu kartu di tengah, field NIM/NIP dan password (ikon mata), tombol Masuk, pesan error dari API.
- Selesai jika: login mahasiswa masuk ke `/beranda`, Kaprodi ke `/kaprodi`.

**T-13 Beranda mahasiswa**
- Banner sambutan, kartu status pengajuan (4 keadaan), ringkasan kuota semua dosen.
- Selesai jika: S-01 lolos dengan akun Yuliani.

**T-14 Pengajuan 2 langkah**
- Langkah 1 kartu dosen dengan meter (dosen penuh tidak bisa dipilih). Langkah 2 form judul, abstrak, latar belakang, rumusan masalah dengan validasi.
- Selesai jika: S-02, S-03, S-04 lolos dari UI dengan pesan error yang jelas.

**T-15 Status pengajuan**
- Riwayat, status berwarna, alasan penolakan, tombol Batalkan untuk yang menunggu.
- Selesai jika: tampilan berubah benar setelah Kaprodi memproses.

**T-16 Dashboard dan pengajuan masuk (Kaprodi)**
- Dashboard dengan `StatCard`. Daftar pengajuan dengan filter, tombol Setujui dan Tolak (dialog alasan), penanda "Dosen penuh".
- Selesai jika: S-05 dan S-06 lolos dari UI.

**T-17 Dosen dan kuota (Kaprodi)**
- Daftar dosen dengan meter, ubah `kuota_maks`.
- Selesai jika: S-11 lolos dari UI.

**T-18 Panel Uji Beban**
- Pilih dosen, tampilkan jumlah pengajuan menunggu, tombol "Setujui semua serentak" (`Promise.all`), tabel hasil per request (nama mahasiswa, hasil, kode, waktu ms) dan ringkasan berhasil/ditolak/kuota akhir. Tombol Reset data demo.
- Selesai jika: S-07 dan S-08 menampilkan hasil yang benar berulang kali.

### Fase 4 — Penutupan

**T-19 aislop dan rapikan**
- `npx aislop scan` di `backend` dan `frontend` sampai skor 85 atau lebih, perbaiki dengan `npx aislop fix` dan manual. Hapus komentar naratif, `console.log`, kode mati.
- Selesai jika: kedua skor 85 atau lebih dan test tetap hijau.

**T-20 README dan latihan demo**
- `README.md`: cara pasang dan menjalankan di Windows PowerShell, akun demo, perintah.
- Latih urutan demo: S-07 → S-08 → S-09, lalu tunjukkan database menolak penulisan langsung yang melanggar `CHECK`.
- Selesai jika: dari nol, `npm run setup` lalu `npm start` berjalan tanpa langkah manual lain.

## Urutan demo (presentasi)

1. Tunjukkan Dr. Ahmad Fauzi 4/5 dengan 3 pengajuan menunggu. Jalankan uji beban A: hanya 1 berhasil.
2. Reset. Tunjukkan Dr. Rizky Maulana 0/5 dengan 10 pengajuan menunggu. Jalankan uji beban B: tepat 5 berhasil, 5 ditolak, kuota akhir 5/5.
3. Jalankan `npm run demo:konkurensi`: 10 server berbeda, hasil tetap sama. Penjelasan: kuota dijaga database, bukan aplikasi.
4. Tunjukkan skor aislop dan hasil `npm test`.
