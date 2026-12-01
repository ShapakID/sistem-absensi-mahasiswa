# Sistem Absensi Mahasiswa

Sistem absensi mahasiswa berbasis web sederhana yang dikembangkan untuk memenuhi tugas UAS DevOps & CI/CD. Aplikasi ini memungkinkan pencatatan kehadiran mahasiswa dengan validasi data ganda.

## Struktur Folder
- `src/`: Source code utama aplikasi (HTML, CSS, JS).
- `tests/`: Kumpulan file pengujian unit.
- `docs/`: Dokumentasi teknis dan panduan DevOps.
- `.github/`: Konfigurasi GitHub Actions dan template Pull Request.

## Aturan Kolaborasi (Git Flow)
Tim wajib mengikuti aturan berikut:

### Naming Convention Branch
- `feat/`: Untuk fitur baru (misal: `feat/frontend`, `feat/logic`).
- `test/`: Untuk pembuatan atau perbaikan test case (misal: `test/qa`).
- `ci/`: Untuk konfigurasi CI/CD (misal: `ci/workflow`).
- `fix/`: Untuk perbaikan bug.
- `chore/`: Untuk update tools/dokumentasi ringan.

### Alur Kerja
1. Checkout ke branch fitur dari `main`.
2. Lakukan commit dengan pesan yang jelas (Conventional Commits).
3. Push branch fitur ke repository.
4. Buat **Pull Request (PR)** ke branch `main`.
5. PR wajib direview dan lolos pengujian (CI) sebelum di-merge.
