<?php
/**
 * Dashboard dosen.
 * Variabel:
 *   $user       : session user (id, nip, nama)
 *   $aktif      : 'dashboard'
 *   $stat       : ['mata_kuliah' => int, 'mahasiswa' => int, 'pertemuan' => int]
 *   $mataKuliah : MataKuliahModel::getByDosen()
 *   $pertemuan  : PertemuanModel::getTerbaruByDosen()
 */
$stat       = $stat ?? ['mata_kuliah' => 0, 'mahasiswa' => 0, 'pertemuan' => 0];
$mataKuliah = $mataKuliah ?? [];
$pertemuan  = $pertemuan ?? [];
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="page-head">
    <h1>Dashboard</h1>
    <p>Halo, <?= esc($user['nama']) ?>. Pilih mata kuliah untuk membuat pertemuan dan mencatat kehadiran.</p>
</div>

<div class="panel stats">
    <div class="stat"><b><?= (int) $stat['mata_kuliah'] ?></b><span>Mata kuliah diampu</span></div>
    <div class="stat"><b><?= (int) $stat['mahasiswa'] ?></b><span>Mahasiswa terdaftar</span></div>
    <div class="stat"><b><?= (int) $stat['pertemuan'] ?></b><span>Pertemuan dibuat</span></div>
</div>

<section aria-labelledby="h-mk">
    <div class="toolbar">
        <h2 id="h-mk">Mata kuliah saya</h2>
        <a class="btn ghost sm" href="<?= site_url('dosen/mata-kuliah') ?>">Kelola mata kuliah</a>
    </div>
    <div class="table-wrap">
    <table>
        <thead><tr><th>Kode</th><th>Nama</th><th class="num">SKS</th><th class="num">Peserta</th><th class="num">Pertemuan</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php if ($mataKuliah === []): ?>
            <tr><td colspan="6" class="empty">Belum ada mata kuliah. <a href="<?= site_url('dosen/mata-kuliah') ?>">Tambah mata kuliah</a>.</td></tr>
        <?php endif ?>
        <?php foreach ($mataKuliah as $mk): ?>
            <tr>
                <td><b><?= esc($mk['kode']) ?></b></td>
                <td><?= esc($mk['nama']) ?></td>
                <td class="num"><?= (int) $mk['sks'] ?></td>
                <td class="num"><?= (int) $mk['jumlah_peserta'] ?></td>
                <td class="num"><?= (int) $mk['jumlah_pertemuan'] ?></td>
                <td>
                    <a class="btn sm" href="<?= site_url('dosen/mata-kuliah/' . (int) $mk['id']) ?>">Buka</a>
                    <a class="btn ghost sm" href="<?= site_url('dosen/laporan/' . (int) $mk['id']) ?>">Laporan</a>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
    </div>
</section>

<section aria-labelledby="h-pt">
    <h2 id="h-pt">Pertemuan terbaru</h2>
    <div class="table-wrap">
    <table>
        <thead><tr><th>Mata kuliah</th><th>Pert.</th><th>Tanggal</th><th>Materi</th><th class="num">Hadir</th><th>Pencatatan</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php if ($pertemuan === []): ?>
            <tr><td colspan="7" class="empty">Belum ada pertemuan. Buka sebuah mata kuliah untuk membuat pertemuan.</td></tr>
        <?php endif ?>
        <?php foreach ($pertemuan as $t): ?>
            <?php $lengkap = (int) $t['jumlah_peserta'] > 0 && (int) $t['jumlah_tercatat'] >= (int) $t['jumlah_peserta']; ?>
            <tr>
                <td><b><?= esc($t['kode']) ?></b><br><span class="muted small"><?= esc($t['mk_nama']) ?></span></td>
                <td><?= (int) $t['pertemuan_ke'] ?></td>
                <td class="small nowrap"><?= esc(date('d M Y', strtotime($t['tanggal']))) ?></td>
                <td><?= esc($t['materi'] ?? '-') ?></td>
                <td class="num"><?= (int) $t['jumlah_hadir'] ?>/<?= (int) $t['jumlah_peserta'] ?></td>
                <td>
                    <span class="badge <?= $lengkap ? 'st-hadir' : 'st-dibuka' ?>">
                        <?= $lengkap ? 'lengkap' : (int) $t['jumlah_tercatat'] . '/' . (int) $t['jumlah_peserta'] . ' tercatat' ?>
                    </span>
                </td>
                <td><a class="btn sm" href="<?= site_url('dosen/pertemuan/' . (int) $t['id']) ?>">Catat kehadiran</a></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
    </div>
</section>

<?= $this->endSection() ?>
