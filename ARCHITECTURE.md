# ARCHITECTURE.md — Thesis Guidance System

Dokumen ini mendefinisikan 3-Tier, skema database (ERD), aliran data, dan desain konkurensi. Aturan bisnis ada di REQUIREMENTS.md, konvensi kode di RULES.md.

## 1. Arsitektur 3-Tier

```mermaid
flowchart LR
  A["Tier 1: Klien<br/>Vue 3 (frontend/)"] -->|"HTTPS JSON, Bearer token"| B["Tier 2: REST API<br/>Laravel 12 MVC (backend/)"]
  B -->|"Transaksi ACID"| C["Tier 3: MySQL 8<br/>InnoDB"]
```

| Tier | Tanggung jawab | Tidak boleh |
|---|---|---|
| Klien (Vue 3) | UI, validasi form, state, memanggil API | Memutuskan aturan kuota |
| REST API (Laravel) | Routing, otorisasi, aturan bisnis, transaksi | Mempercayai data dari klien |
| Database (MySQL 8) | Integritas, constraint, kunci baris, transaksi | Menyimpan logika yang hanya ada di UI |

Prinsip utama: **klien hanya menampilkan, API memutuskan, database menjaga**. Walaupun UI dan API salah, database tetap menolak kuota yang melebihi batas.

## 2. Teknologi

| Lapisan | Pilihan |
|---|---|
| Frontend | Vue 3 (Composition API), Vite, Vue Router, Pinia, Axios |
| Backend | Laravel 12, PHP 8.3, Laravel Sanctum (token Bearer) |
| Database | MySQL 8, engine InnoDB, isolasi REPEATABLE READ (bawaan) |
| Skrip | Node.js 20 atau lebih baru, `concurrently` |
| Kualitas | aislop (`npx aislop`), PHPUnit (`php artisan test`) |

Lingkungan: Windows, PowerShell biasa, VS Code. MySQL 8 proyek berjalan di port **3307**. Port 3306 adalah MariaDB bawaan XAMPP dan tidak dipakai.

## 3. Struktur repo

```
tugas-akhir-yuliani/
├── REQUIREMENTS.md  ARCHITECTURE.md  RULES.md  TASKS.md
├── README.md
├── package.json              # perintah root: setup, start, demo:konkurensi, scan
├── scripts/
│   └── uji-konkurensi.mjs    # bukti multi-port 8001-8010
├── backend/                  # Laravel 12
│   ├── app/
│   │   ├── Http/Controllers/ # AuthController, DosenController, PengajuanController, DemoController
│   │   ├── Http/Requests/    # LoginRequest, AjukanPengajuanRequest, TolakPengajuanRequest, UbahKuotaRequest
│   │   ├── Http/Resources/   # DosenResource, PengajuanResource, UserResource
│   │   ├── Http/Middleware/  # EnsureRole
│   │   ├── Models/           # User, Dosen, Pengajuan, LogAktivitas
│   │   ├── Services/         # PersetujuanService (inti Hard Problem), PengajuanService
│   │   └── Exceptions/       # KuotaPenuhException, PengajuanSudahDiprosesException, dst.
│   ├── database/migrations/  database/seeders/
│   ├── routes/api.php
│   └── tests/Feature/
└── frontend/                 # Vue 3 + Vite
    └── src/
        ├── api/              # client.js (Axios + interceptor), dosen.js, pengajuan.js, auth.js
        ├── stores/           # auth.js, dosen.js, pengajuan.js
        ├── router/           # index.js (guard per peran)
        ├── layouts/          # AuthLayout.vue, AppLayout.vue (sidebar + header)
        ├── views/            # LoginView, mahasiswa/*, kaprodi/*
        ├── components/       # KuotaMeter, DosenCard, StatusBadge, StatCard, ToastHost
        └── styles/           # tokens.css (palet), base.css
```

## 4. Database (ERD)

```mermaid
erDiagram
  users ||--o{ pengajuan : "mengajukan (mahasiswa_id)"
  users ||--o{ pengajuan : "memproses (diproses_oleh)"
  dosen ||--o{ pengajuan : "dituju"
  users ||--o{ log_aktivitas : "pelaku"
  pengajuan ||--o{ log_aktivitas : "terkait"

  users {
    bigint id PK
    varchar username UK "NIM atau NIP"
    varchar nama
    varchar password "hash"
    enum role "mahasiswa, kaprodi"
  }
  dosen {
    bigint id PK
    varchar nama
    varchar bidang
    tinyint kuota_maks "CHECK 1..20"
    tinyint kuota_terisi "CHECK 0..kuota_maks"
  }
  pengajuan {
    bigint id PK
    bigint mahasiswa_id FK
    bigint dosen_id FK
    varchar judul
    text abstrak
    text latar_belakang
    text rumusan_masalah
    enum status "menunggu, disetujui, ditolak, dibatalkan"
    varchar alasan_penolakan "nullable"
    bigint diproses_oleh FK "nullable"
    datetime diproses_pada "nullable"
    bigint kunci_aktif UK "nullable"
  }
  log_aktivitas {
    bigint id PK
    bigint user_id FK
    varchar aksi
    bigint pengajuan_id FK "nullable"
    bigint dosen_id FK "nullable"
    varchar keterangan
    datetime created_at
  }
```

### Constraint (pagar database)

| Constraint | Menjaga aturan |
|---|---|
| `dosen`: `CHECK (kuota_terisi >= 0 AND kuota_terisi <= kuota_maks)` | BR-01, BR-03. Pagar terakhir: angka 6/5 tidak bisa tersimpan. |
| `dosen`: `CHECK (kuota_maks BETWEEN 1 AND 20)` | Nilai kuota masuk akal |
| `pengajuan.kunci_aktif` UNIQUE, berisi `mahasiswa_id` saat status `menunggu` atau `disetujui`, `NULL` selain itu | BR-04. MySQL mengizinkan banyak NULL pada indeks unik, sehingga hanya satu pengajuan aktif per mahasiswa. |
| `pengajuan.status` bertipe ENUM | BR-06 |
| FK `pengajuan.dosen_id`, `mahasiswa_id`, `diproses_oleh` | Referensi valid |
| `users.username` UNIQUE | Login tidak ambigu |

`dosen.kuota_terisi` adalah penghitung yang **hanya boleh diubah di dalam transaksi persetujuan**, dan harus selalu sama dengan jumlah `pengajuan` berstatus `disetujui` untuk dosen itu. Test memeriksa kesamaannya.

## 5. Desain konkurensi (inti 30%)

Masalah: dua request membaca `kuota_terisi = 4`, keduanya melihat "masih ada slot", keduanya menulis 5, lalu muncul pembimbing ke-6. Ini race condition **check-then-act**.

Solusi: serialkan semua persetujuan untuk dosen yang sama dengan kunci baris.

### Alur `PersetujuanService::setujui(pengajuanId, kaprodi)`

1. Baca `dosen_id` dari pengajuan (tanpa kunci, hanya untuk tahu baris dosen mana yang dikunci).
2. Mulai transaksi (`DB::transaction`, maksimal 3 percobaan bila terjadi deadlock).
3. `SELECT ... FOR UPDATE` pada baris **dosen**. Request lain untuk dosen yang sama menunggu di sini.
4. `SELECT ... FOR UPDATE` pada baris **pengajuan**. Jika status bukan `menunggu`, lempar `PengajuanSudahDiprosesException` (BR-07).
5. Jika `kuota_terisi >= kuota_maks`, lempar `KuotaPenuhException`. Transaksi di-rollback.
6. `kuota_terisi = kuota_terisi + 1` pada dosen.
7. Ubah pengajuan: `status = disetujui`, `diproses_oleh`, `diproses_pada`. `kunci_aktif` tetap berisi `mahasiswa_id`.
8. Tulis `log_aktivitas`. Commit, kunci dilepas.

Urutan kunci selalu **dosen dulu, lalu pengajuan**, di semua kode, supaya tidak terjadi deadlock silang.

```mermaid
sequenceDiagram
  participant K1 as Request 1
  participant K2 as Request 2
  participant DB as MySQL InnoDB
  K1->>DB: BEGIN, SELECT dosen FOR UPDATE
  K2->>DB: BEGIN, SELECT dosen FOR UPDATE
  Note over K2,DB: Request 2 menunggu kunci
  K1->>DB: kuota 4 < 5, naik jadi 5, COMMIT
  DB-->>K2: kunci terlepas, membaca kuota 5
  K2->>DB: kuota 5 >= 5, ROLLBACK
  DB-->>K2: KUOTA_PENUH (409)
```

Aturan tambahan:
- `tolak` dan `batal` memakai pola yang sama (kunci pengajuan, cek status `menunggu`), tanpa menyentuh kuota. Keduanya mengosongkan `kunci_aktif` (NULL) agar mahasiswa bisa mengajukan lagi.
- `ubahKuota` mengunci baris dosen, lalu menolak bila `kuota_maks` baru < `kuota_terisi` (BR-09).
- `pengajuan` baru: insert langsung. Pelanggaran `kunci_aktif` diterjemahkan menjadi `PENGAJUAN_AKTIF_ADA`.
- Time limit kunci: `innodb_lock_wait_timeout` bawaan (50 detik) cukup. Server tidak macet karena kunci dipegang sangat singkat.

### Bukti konkurensi

- **Uji beban di UI**: browser mengirim N request `setujui` paralel (`Promise.all`) ke satu server.
- **Multi-proses**: `scripts/uji-konkurensi.mjs` menjalankan 10 proses `php artisan serve` di port 8001–8010, lalu menembak 1 persetujuan ke tiap port pada saat yang sama. Karena tiap port adalah proses PHP terpisah, kuota hanya terjaga jika **database** yang menjadi penengah.

## 6. Kontrak REST API

Basis URL `http://127.0.0.1:8000/api`. Autentikasi Bearer token (Sanctum). Semua respons JSON.

| Metode | Path | Peran | Keterangan |
|---|---|---|---|
| POST | `/login` | publik | Body `username`, `password`. Hasil `token` dan `user`. |
| POST | `/logout` | login | Mencabut token |
| GET | `/me` | login | Profil pengguna aktif |
| GET | `/dosen` | login | Daftar dosen: `id, nama, bidang, kuota_maks, kuota_terisi, sisa_kuota, penuh` |
| PATCH | `/dosen/{id}/kuota` | kaprodi | Body `kuota_maks` |
| GET | `/pengajuan/saya` | mahasiswa | Riwayat pengajuan milik sendiri, terbaru dulu |
| POST | `/pengajuan` | mahasiswa | Body `dosen_id, judul, abstrak, latar_belakang, rumusan_masalah` |
| POST | `/pengajuan/{id}/batal` | mahasiswa | Hanya pengajuan sendiri yang menunggu |
| GET | `/pengajuan` | kaprodi | Filter `?status=`, `?dosen_id=`. Memuat nama mahasiswa, NIM, dosen. |
| POST | `/pengajuan/{id}/setujui` | kaprodi | **Hard Problem** |
| POST | `/pengajuan/{id}/tolak` | kaprodi | Body `alasan` |
| GET | `/log` | kaprodi | Log aktivitas terbaru |
| POST | `/demo/reset` | kaprodi | Jalankan ulang seeder. Hanya jika `APP_ENV` bukan `production`. |

### Format respons

Sukses: `{ "data": ..., "message": "..." }`. Gagal: `{ "message": "...", "code": "KODE", "errors": { } }`.

| HTTP | Kode | Pesan (Indonesia) |
|---|---|---|
| 401 | `KREDENSIAL_SALAH` | NIM/NIP atau password salah. |
| 401 | `TIDAK_TERAUTENTIKASI` | Sesi berakhir. Masuk lagi. |
| 403 | `DILARANG` | Anda tidak punya akses ke halaman ini. |
| 404 | `TIDAK_DITEMUKAN` | Data tidak ditemukan. |
| 409 | `KUOTA_PENUH` | Kuota bimbingan dosen ini sudah penuh. |
| 409 | `PENGAJUAN_SUDAH_DIPROSES` | Pengajuan ini sudah diproses. |
| 409 | `PENGAJUAN_AKTIF_ADA` | Anda masih punya pengajuan aktif. |
| 422 | `VALIDASI_GAGAL` | Isian belum benar. Rincian di `errors`. |
| 422 | `KUOTA_DI_BAWAH_TERISI` | Kuota tidak boleh lebih kecil dari mahasiswa yang sudah disetujui. |

Validasi pengajuan: `judul` wajib maksimal 200 karakter, `abstrak` dan `latar_belakang` minimal 50 karakter, `rumusan_masalah` minimal 20 karakter, `dosen_id` harus ada.

## 7. Aliran data

| Aksi | Alur |
|---|---|
| Login | Form login → `POST /login` → verifikasi hash → token disimpan di store dan `localStorage` → arahkan sesuai peran |
| Ajukan | Pilih dosen (data dari `GET /dosen`) → isi form → `POST /pengajuan` → validasi + cek kuota + insert → status Menunggu |
| Setujui | Tombol Setujui → `POST /pengajuan/{id}/setujui` → transaksi berkunci → respons sukses atau `KUOTA_PENUH` → UI menyegarkan daftar dan meter |
| Uji beban | Panel → N × `POST .../setujui` paralel → tabel hasil per request → segarkan kuota |

## 8. Frontend

| Rute | Peran | Halaman |
|---|---|---|
| `/login` | publik | LoginView |
| `/beranda` | mahasiswa | Beranda |
| `/pengajuan/baru` | mahasiswa | Pengajuan 2 langkah |
| `/pengajuan/status` | mahasiswa | Status pengajuan |
| `/kaprodi` | kaprodi | Dashboard |
| `/kaprodi/pengajuan` | kaprodi | Pengajuan masuk |
| `/kaprodi/dosen` | kaprodi | Dosen dan kuota |
| `/kaprodi/uji-beban` | kaprodi | Panel uji beban |

- Router guard: belum login → `/login`; peran salah → beranda sesuai perannya.
- Interceptor Axios: pasang token, tangani 401 (keluar dan ke login), tampilkan pesan dari `message` untuk error 4xx.
- Komponen inti: `KuotaMeter` (5 slot, terisi = burgundy, penuh = gold), `DosenCard`, `StatusBadge`, `StatCard`.
- Layout: kartu login tunggal di tengah (AuthLayout), sedangkan halaman lain memakai sidebar kiri dan header atas (AppLayout) seperti SIMTA.
- Palet dan token ada di RULES.md.

## 9. Konfigurasi dan perintah

`backend/.env`:

```
APP_ENV=local
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=thesis_guidance
DB_USERNAME=root
DB_PASSWORD=
```

`frontend/.env`: `VITE_API_URL=http://127.0.0.1:8000/api`

CORS mengizinkan origin `http://localhost:5173` dan `http://127.0.0.1:5173`.

| Perintah (dari root) | Fungsi |
|---|---|
| `npm run setup` | Pasang dependensi backend dan frontend, salin `.env`, `key:generate`, `migrate:fresh --seed` |
| `npm start` | Jalankan backend (port 8000) dan frontend (port 5173) bersamaan |
| `npm run reset-demo` | `migrate:fresh --seed` |
| `npm run demo:konkurensi` | Jalankan skrip multi-port 8001–8010 |
| `npm test` | `php artisan test` |
| `npm run scan` | `npx aislop scan` untuk `backend` dan `frontend` |
