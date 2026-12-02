<?php
/** Flash 'error' dari AuthController ditampilkan di atas form. */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | Absensi Mahasiswa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700&family=Public+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
<div class="login">
        <div class="login-art">
        <span class="orb orb-1" aria-hidden="true"></span>
        <span class="orb orb-2" aria-hidden="true"></span>

        <div class="art-content">
            <div class="art-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="5" y="4" width="14" height="17" rx="2.5"/>
                    <path d="M9 4.5h6v2.2a.7.7 0 0 1-.7.7H9.7A.7.7 0 0 1 9 6.7z"/>
                    <path d="m8.8 13.2 2.2 2.2 4.4-4.6"/>
                </svg>
            </div>

            <h1>SISTEM ABSENSI MAHASISWA</h1>
            <p class="art-sub">Kelola mahasiswa dan mata kuliah, buat pertemuan, catat kehadiran, lalu lihat rekapnya.</p>

            <ul class="art-steps" aria-label="Alur penggunaan">
                <li><b>1</b><span>Mahasiswa</span></li>
                <li><b>2</b><span>Mata kuliah</span></li>
                <li><b>3</b><span>Kehadiran</span></li>
                <li><b>4</b><span>Laporan</span></li>
            </ul>
        </div>
    </div>

    <div class="login-form">
        <form action="<?= site_url('login') ?>" method="post" novalidate>
            <?= csrf_field() ?>
            <h2>Masuk Dosen</h2>
            <p class="muted" style="margin:0 0 1.5rem">Gunakan NIP dan kata sandi akun dosen.</p>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert err" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif ?>

            <div class="field">
                <label for="nip">NIP</label>
                <input id="nip" name="nip" type="text" inputmode="numeric"
                       value="<?= esc(old('nip')) ?>" autocomplete="username" required autofocus>
            </div>
            <div class="field">
                <label for="password">Kata sandi</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
            </div>
            <button class="btn" type="submit">Masuk</button>
        </form>
    </div>
</div>
</body>
</html>
