<?php
/**
 * Layout utama (khusus dosen).
 * Variabel: $user (id, nip, nama), $aktif (dashboard|mahasiswa|mata-kuliah|laporan)
 * Flash: 'sukses', 'error' (string), 'errors' (array pesan validasi)
 * Section: 'title' dan 'content'
 */
$user  = $user ?? ['nama' => '', 'nip' => ''];
$aktif = $aktif ?? '';
$menu  = [
    'dashboard'   => ['Dashboard',   'dosen/dashboard'],
    'mahasiswa'   => ['Mahasiswa',   'dosen/mahasiswa'],
    'mata-kuliah' => ['Mata Kuliah', 'dosen/mata-kuliah'],
    'laporan'     => ['Laporan',     'dosen/laporan'],
];
$flashErrors = session()->getFlashdata('errors') ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->renderSection('title') ?> | Absensi Mahasiswa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700&family=Public+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
<header class="topbar">
    <div class="in">
        <span class="brand">Absensi Mahasiswa</span>
        <nav aria-label="Menu utama">
            <?php foreach ($menu as $kunci => [$label, $url]): ?>
                <a href="<?= site_url($url) ?>" class="<?= $aktif === $kunci ? 'on' : '' ?>"
                   <?= $aktif === $kunci ? 'aria-current="page"' : '' ?>><?= esc($label) ?></a>
            <?php endforeach ?>
        </nav>
        <div class="who">
            <b><?= esc($user['nama']) ?></b>
            <span>Dosen &middot; <?= esc($user['nip']) ?></span>
        </div>
        <a class="btn-out" href="<?= site_url('logout') ?>">Keluar</a>
    </div>
</header>

<main>
    <?php if (session()->getFlashdata('sukses')): ?>
        <div class="alert ok" role="status"><?= esc(session()->getFlashdata('sukses')) ?></div>
    <?php endif ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert err" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif ?>
    <?php foreach ($flashErrors as $e): ?>
        <div class="alert err" role="alert"><?= esc($e) ?></div>
    <?php endforeach ?>

    <?= $this->renderSection('content') ?>
</main>
</body>
</html>
