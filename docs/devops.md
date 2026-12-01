# Dokumentasi DevOps - Sistem Absensi Mahasiswa

## Siklus DevOps
Penerapan siklus DevOps dalam proyek ini:

1. **Plan**: Perancangan fitur absensi dan skema validasi data.
2. **Code**: Pengembangan menggunakan Vanilla JS dengan struktur modular.
3. **Build**: Proyek berbasis web statis, build difokuskan pada bundling atau linting jika diperlukan.
4. **Test**: Pengujian otomatis menggunakan Node.js built-in test runner.
5. **Release**: Versi aplikasi ditandai melalui commit atau tag di Git.
6. **Deploy**: Deployment otomatis via GitHub Actions ke GitHub Pages atau Vercel.
7. **Operate**: Aplikasi dijalankan di lingkungan produksi web.
8. **Monitor**: Pemantauan fungsionalitas dan error melalui logs (jika ada backend) atau manual feedback.

## Strategi Branching & Commits
### Branching Strategy
Menggunakan model **Feature Branching**:
- `main`: Branch stabil yang siap deploy.
- `feat/*`, `fix/*`, `test/*`: Branch temporer untuk pengembangan.

### Conventional Commits
Format pesan commit: `<type>: <description>`
- `feat`: Fitur baru.
- `fix`: Perbaikan bug.
- `docs`: Dokumentasi.
- `chore`: Perawatan repo (e.g. .gitignore).
- `test`: Menambah/mengubah test.

### Review Pull Request
Setiap PR wajib menyertakan deskripsi perubahan dan hasil test mandiri. Reviewer akan mengecek kualitas kode dan kesesuaian logic sebelum menyetujui merge ke `main`.
