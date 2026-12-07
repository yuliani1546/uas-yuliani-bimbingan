# RULES.md — Aturan Kode dan Konvensi

Aturan ini wajib dipatuhi AI maupun manusia. Sebelum menulis kode, baca REQUIREMENTS.md, ARCHITECTURE.md, dan RULES.md, lalu kerjakan **hanya satu task** dari TASKS.md.

## 1. Aturan emas

1. Dokumen adalah sumber kebenaran. Mengubah kontrak API, tabel, atau aturan bisnis berarti mengubah dokumennya **dulu**.
2. Jangan menambah fitur di luar REQUIREMENTS.md (bagian "Di luar cakupan" dilarang).
3. Jangan menebak. Jika dokumen tidak menjelaskan sesuatu, berhenti dan tanyakan.
4. Satu task, satu perubahan kecil yang bisa diuji. Jangan mengerjakan task berikutnya sebelum yang ini lolos Definition of Done.
5. Aturan kuota tidak pernah boleh hanya ada di frontend.

## 2. Bahasa dan penamaan

| Hal | Aturan | Contoh |
|---|---|---|
| Istilah domain (tabel, kolom, path API, status) | Bahasa Indonesia, `snake_case` | `pengajuan`, `kuota_terisi`, `/pengajuan/saya` |
| Istilah teknis (kelas, method, variabel kode) | Bahasa Inggris atau domain, sesuai konvensi bahasa | `PersetujuanService`, `approve`, `dosenId` |
| Kelas PHP | `PascalCase`, PSR-12 | `KuotaPenuhException` |
| Method dan variabel PHP | `camelCase` | `hitungSisaKuota` |
| Komponen Vue | `PascalCase.vue` | `KuotaMeter.vue` |
| File JS | `camelCase.js` | `client.js` |
| Kode error API | `UPPER_SNAKE_CASE` | `KUOTA_PENUH` |
| Teks untuk pengguna | Bahasa Indonesia, huruf kapital hanya di awal kalimat, tombol diawali kata kerja | "Setujui", "Ajukan judul" |

Nama harus menjelaskan isi. Dilarang nama generik: `data`, `temp`, `result`, `handle`, `process`, `foo`, `item1`.

## 3. Aturan backend (Laravel)

- **Controller tipis**: terima request, panggil service, kembalikan resource. Tanpa aturan bisnis di controller.
- **Service** memegang aturan bisnis. `PersetujuanService` adalah satu-satunya tempat kuota berubah.
- **FormRequest** untuk semua validasi input. **Resource** untuk semua bentuk respons.
- **Eloquent** dan query builder dengan binding parameter. Dilarang menyusun SQL dari string input.
- Otorisasi lewat middleware `EnsureRole` per grup rute. Mahasiswa hanya boleh mengakses pengajuan miliknya (cek `mahasiswa_id`).
- Error bisnis dilempar sebagai exception khusus dan dipetakan ke kode dan HTTP status di satu tempat (exception handler). Dilarang `catch` kosong atau menelan error.
- Password selalu di-hash. Dilarang mencatat password atau token ke log.
- Tidak ada `dd()`, `dump()`, `var_dump()`, atau `Log::info` sisa debug di kode akhir.

## 4. Aturan ACID dan konkurensi (wajib)

1. Perubahan `dosen.kuota_terisi` hanya di dalam `DB::transaction`.
2. Di dalam transaksi, **kunci baris dosen dulu** (`lockForUpdate`), baru baca dan putuskan. Dilarang membaca kuota di luar kunci lalu menulis di dalam transaksi.
3. Urutan kunci selalu: dosen, lalu pengajuan. Jangan pernah dibalik.
4. Cek status `menunggu` dilakukan **setelah** pengajuan dikunci.
5. Gunakan percobaan ulang transaksi (3 kali) untuk deadlock. Tidak ada `sleep` atau polling.
6. Pagar database tidak boleh dilepas: `CHECK` kuota dan `UNIQUE kunci_aktif` harus ada di migrasi.
7. Dilarang mengganti penguncian dengan flag di memori, cache, session, atau variabel statis. Itu tidak bekerja lintas proses.
8. `kuota_terisi` harus selalu sama dengan jumlah pengajuan `disetujui` milik dosen itu.
9. Penolakan kuota tidak boleh membuat server macet atau mengembalikan 500. Hasilnya 409 `KUOTA_PENUH`.

## 5. Keamanan

- Semua rute kecuali `/login` butuh token. Peran dicek di server, bukan di UI.
- Validasi di server walaupun UI sudah memvalidasi.
- Pesan login salah tidak membedakan "NIM tidak ada" dan "password salah".
- `.env` tidak masuk git. Sediakan `.env.example`.
- `POST /demo/reset` hanya aktif bila `APP_ENV` bukan `production`.
- CORS hanya untuk origin frontend yang dikenal.

## 6. Aturan frontend (Vue 3)

- Hanya Composition API dengan `<script setup>`.
- Semua pemanggilan API lewat `src/api/*`. Komponen tidak memanggil Axios langsung.
- State bersama di Pinia. State lokal komponen tetap di komponen.
- Komponen kecil dan satu tujuan. File lebih dari sekitar 200 baris dipecah.
- Setiap layar punya tiga keadaan: memuat, kosong, dan error, dengan pesan jelas.
- Tombol aksi dinonaktifkan selama request berjalan supaya tidak terkirim ganda.
- Pesan error dari API (`message`) ditampilkan apa adanya lewat toast. Jangan menelan error.
- UI boleh menonaktifkan tombol "Setujui" pada dosen penuh, tetapi server tetap yang memutuskan.
- Tidak ada `console.log` sisa debug.

## 7. Tampilan: Burgundy dan Gold

Semua warna lewat token di `src/styles/tokens.css`. Dilarang menulis hex langsung di komponen.

| Token | Nilai | Pemakaian |
|---|---|---|
| `--wine-900` | `#3b1520` | Teks utama |
| `--wine-700` | `#5f1730` | Hover tombol, teks error |
| `--wine-600` | `#7b1e3a` | Warna utama, tombol, header, slot terisi |
| `--gold-500` | `#b8892b` | Aksen, slot penuh, status menunggu |
| `--gold-200` | `#f3d98b` | Teks di atas burgundy |
| `--gold-50` | `#fbf1d6` | Latar badge menunggu |
| `--cream-50` | `#faf5ec` | Latar halaman |
| `--cream-200` | `#e6d9c3` | Garis tepi |
| `--white` | `#ffffff` | Kartu |
| `--muted` | `#7a5c63` | Teks pendukung |
| `--grey-warm` | `#6b6266` | Status ditolak dan dibatalkan |

Aturan:
- **Tanpa warna hijau dan biru.** Status berhasil memakai burgundy atau gold, bukan hijau.
- Status: Menunggu = gold, Disetujui = burgundy penuh dengan teks gold muda, Ditolak dan Dibatalkan = abu hangat.
- Latar halaman krem, kartu putih bertepi tipis, sudut membulat 10 sampai 12 px, tanpa bayangan berlebihan.
- Header dan tombol utama burgundy dengan teks gold muda. Banner sambutan burgundy dengan garis emas.
- Font sistem (`Segoe UI`, `system-ui`). Ukuran isi 14 sampai 16 px.
- `KuotaMeter` selalu 5 slot sesuai `kuota_maks`: terisi burgundy, kosong krem tua, penuh gold dengan label "Penuh".
- Layout: login satu kartu tengah; halaman dalam memakai sidebar kiri dan header atas.
- Tidak boleh tampil polos: setiap halaman punya judul, ringkasan, dan keadaan kosong yang dirancang.

## 8. Kualitas dan aislop

aislop adalah pemindai kualitas kode yang mendeteksi pola "slop" khas AI dan memberi skor 0–100. Wajib Node.js 20 atau lebih baru.

- Jalankan `npx aislop scan` di `backend` dan di `frontend`. **Skor minimal 85** sebelum sebuah task dianggap selesai.
- Perbaikan otomatis: `npx aislop fix`, lalu periksa hasilnya dan jalankan ulang test.
- Gerbang akhir: `npx aislop ci` gagal bila skor di bawah ambang (`failBelow: 85`).
- Pastikan perintah dan nama konfigurasi sesuai versi terpasang dengan `npx aislop --help`.

Yang akan menurunkan skor dan harus dihindari:
- Komentar naratif atau komentar sepele yang hanya mengulang kode. Komentar hanya untuk **alasan** (mengapa), bukan **apa**.
- `console.log` dan `dd()` sisa debug, stub `TODO`, kode mati, impor tidak terpakai.
- `catch` kosong atau menelan error, `as any` dan sejenisnya, nama generik.

Batas ukuran: fungsi sekitar 40 baris, file sekitar 200 baris, maksimal 3 tingkat percabangan bersarang.

## 9. Testing

- Setiap task backend punya test fitur (`php artisan test`). Test Hard Problem wajib ada di `tests/Feature/PersetujuanKuotaTest`:
  - persetujuan ke-6 ditolak `KUOTA_PENUH` dan `kuota_terisi` tetap 5;
  - pengajuan yang sama diproses dua kali menghasilkan `PENGAJUAN_SUDAH_DIPROSES`;
  - `kuota_terisi` sama dengan jumlah pengajuan `disetujui` setelah rangkaian aksi;
  - `CHECK` constraint menolak penulisan langsung `kuota_terisi > kuota_maks`.
- Test berurutan tidak membuktikan konkurensi. Konkurensi dibuktikan oleh `npm run demo:konkurensi` dan panel Uji Beban.
- Frontend: uji manual skenario S-01 sampai S-12 di REQUIREMENTS.md sebelum selesai.

## 10. Git

- Satu commit per task, pesan berawalan ID task: `T-07: persetujuan berkunci dan test kuota`.
- Jangan commit `.env`, `vendor/`, `node_modules/`, atau file build.

## 11. Definition of Done (per task)

- [ ] Sesuai REQUIREMENTS.md dan kontrak di ARCHITECTURE.md
- [ ] Mengikuti RULES.md ini, tanpa pelanggaran bagian 4 untuk kode kuota
- [ ] Test terkait lulus
- [ ] `npx aislop scan` skor 85 atau lebih
- [ ] Dicoba langsung sampai ujung (end-to-end), bukan hanya "kode tertulis"
- [ ] Dokumen diperbarui bila ada kontrak yang berubah

## 12. Cara meminta AI mengerjakan task

Gunakan pola ini untuk setiap task:

> Baca REQUIREMENTS.md, ARCHITECTURE.md, RULES.md. Kerjakan hanya task **T-xx** dari TASKS.md. Jangan mengubah file di luar cakupan task. Setelah selesai, jalankan test dan `npx aislop scan`, lalu laporkan hasilnya.

Siklus per fitur: rancang konteks → AI membuat kode → kamu menguji dan menyelesaikan bagian 30% → integrasi end-to-end. Evaluasi lebih awal dan perbaiki cepat, bukan di akhir proyek.
