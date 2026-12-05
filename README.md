# Sistem Absensi Mahasiswa

Sistem absensi mahasiswa berbasis web menggunakan **CodeIgniter 4 (PHP 8.3)** yang dikembangkan untuk tugas UAS RPL & DevOps CI/CD. Aplikasi ini dirancang dengan alur satu aktor (**Dosen**) untuk mengelola data mahasiswa, mata kuliah, sesi pertemuan, pencatatan kehadiran, hingga laporan rekapitulasi.

**Demo Live (Vercel):** https://sistem-absensi-mahasiswa-two.vercel.app/

## Anggota Kelompok 2

| No | Nama | NIM |
|---|---|---|
| 1 | Moh. Abdi Ramadhan | `F5212510001` |
| 2 | Khatamarrasyid | `F5212510002` |
| 3 | Aryadana Agung Karama | `F5212510013` |
| 4 | Shafairunizar Neirabista Ekazura | `F5212510018` |
| 5 | Muhammad Alfaizan Rifatullah | `F5212520036` |
| 6 | Moh. Daffa Setiawan | `F5212520039` |

## Akun Demo Dosen

| NIP | Nama | Kata Sandi |
|---|---|---|
| `198501012010011001` | Dr. Budi Santoso, M.Kom | `dosen123` |
| `198703152012012002` | Siti Rahmawati, M.T | `dosen123` |

## Fitur Utama
1. **Autentikasi Dosen** — Login/logout berbasis NIP dan kata sandi (`bcrypt`) dengan proteksi `AuthFilter`.
2. **Dashboard Dosen** — Ringkasan mata kuliah, pertemuan, dan akses cepat.
3. **Kelola Data Mahasiswa** — Tambah, ubah, dan hapus data master mahasiswa.
4. **Kelola Mata Kuliah & Peserta** — CRUD mata kuliah dan pengelolaan daftar peserta kuliah.
5. **Sesi Pertemuan & Pencatatan Kehadiran** — Buat pertemuan (1–16) dan catat status `hadir`, `izin`, `sakit`, `alpa` dengan validasi anti-duplikat.
6. **Laporan & Rekap** — Rekap kehadiran per mata kuliah (`v_rekap_matkul`) dan per pertemuan (`v_rekap_pertemuan`).

## Tangkapan Layar

| 1. Login Dosen | 2. Dashboard Dosen |
|---|---|
| ![Login Dosen](docs/images/01-login-masuk-dosen.jpg) | ![Dashboard Dosen](docs/images/02-dashboard-dosen.jpg) |

| 3. Data Mahasiswa | 4. Mata Kuliah |
|---|---|
| ![Data Mahasiswa](docs/images/03-data-mahasiswa.jpg) | ![Mata Kuliah](docs/images/04-mata-kuliah.jpg) |

| 5. Laporan Kehadiran | 6. Detail Laporan (RPL301) |
|---|---|
| ![Laporan Kehadiran](docs/images/05-laporan.jpg) | ![Detail Laporan RPL301](docs/images/06-laporan-detail-rpl301.jpg) |

## Struktur Folder
- `src/`: Aplikasi utama **CodeIgniter 4** (`app/`, `public/`, `api/`, `tests/`, `composer.json`, `vercel.json`).
  - `src/app/Database/db_absensi.sqlite`: Database SQLite bawaan (konversi dari `db_absensi.sql`) untuk fallback demo di Vercel.
- `db_absensi.sql`: Skema database MySQL lengkap (6 tabel, 2 view laporan, dan data contoh).
- `.github/workflows/ci_pipeline.yml`: Pipeline GitHub Actions untuk menjalankan unit test PHPUnit (PHP 8.3 + Xdebug coverage).
- `docs/`: Dokumentasi teknis dan panduan DevOps.
- `vercel.json` & `api/index.php`: Konfigurasi entry point Vercel (`vercel-php@0.7.3`).

## Menjalankan Secara Lokal
1. Import [db_absensi.sql](db_absensi.sql) ke MySQL lokal (HeidiSQL / phpMyAdmin).
2. Masuk ke folder `src/`, install dependency, lalu salin `env` menjadi `.env` dan sesuaikan konfigurasi database:
   ```bash
   cd src
   composer install
   php spark serve
   ```
3. Buka `http://localhost:8080`.

## Deployment Vercel & CI/CD
- **CI (GitHub Actions)**: Otomatis menjalankan `phpunit` setiap push/PR pada PHP 8.3.
- **CD (Vercel)**:
  - Root Directory: `src` (menggunakan runtime `vercel-php@0.7.3`).
  - Direktori `writable/` otomatis diarahkan ke `/tmp/writable` dan file statis `/assets/*` dilayani langsung dari `src/api/index.php`.
  - Jika Environment Variables MySQL (`database.default.*`) belum diisi di Vercel, aplikasi otomatis menggunakan SQLite seed (`/tmp/db_absensi.sqlite`) agar langsung bisa dicoba. Untuk penyimpanan permanen, cukup tambahkan `database.default.hostname`, `database.default.database`, `database.default.username`, `database.default.password`, dan `database.default.port` di **Vercel → Project Settings → Environment Variables**.
