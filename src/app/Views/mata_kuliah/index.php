<?php
$mataKuliah = $mataKuliah ?? [];
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Mata Kuliah<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="page-head">
    <h1>Mata Kuliah</h1>
    <p>Pilih mata kuliah yang Anda ajar untuk mengelola peserta, pertemuan, dan kehadiran.</p>
</div>

<section aria-labelledby="h-mk" style="margin-top:0">
    <h2 id="h-mk">Mata kuliah yang diampu</h2>
    <div class="table-wrap">
    <table>
        <thead><tr><th>Kode</th><th>Nama</th><th class="num">SKS</th><th class="num">Peserta</th><th class="num">Pertemuan</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php if ($mataKuliah === []): ?>
            <tr><td colspan="6" class="empty">Belum ada mata kuliah. Tambahkan di bawah.</td></tr>
        <?php endif ?>
        <?php foreach ($mataKuliah as $mk): ?>
            <tr>
                <td><b><?= esc($mk['kode']) ?></b></td>
                <td><?= esc($mk['nama']) ?></td>
                <td class="num"><?= (int) $mk['sks'] ?></td>
                <td class="num"><?= (int) $mk['jumlah_peserta'] ?></td>
                <td class="num"><?= (int) $mk['jumlah_pertemuan'] ?></td>
                <td>
                    <a class="btn sm" href="<?= site_url('dosen/mata-kuliah/' . (int) $mk['id']) ?>">Kelola</a>
                    <a class="btn ghost sm" href="<?= site_url('dosen/laporan/' . (int) $mk['id']) ?>">Laporan</a>
                    <a class="btn ghost sm" href="<?= site_url('dosen/mata-kuliah/' . (int) $mk['id'] . '/edit') ?>">Edit</a>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
    </div>
</section>

<section aria-labelledby="h-tambah">
    <h2 id="h-tambah">Tambah mata kuliah</h2>
    <form class="panel" action="<?= site_url('dosen/mata-kuliah/simpan') ?>" method="post" novalidate>
        <?= csrf_field() ?>
        <div class="grid-form">
            <div>
                <label for="kode">Kode</label>
                <input id="kode" name="kode" type="text" maxlength="10" value="<?= esc(old('kode')) ?>" required>
            </div>
            <div>
                <label for="nama">Nama mata kuliah</label>
                <input id="nama" name="nama" type="text" maxlength="100" value="<?= esc(old('nama')) ?>" required>
            </div>
            <div>
                <label for="sks">SKS</label>
                <input id="sks" name="sks" type="number" min="1" max="6" value="<?= esc(old('sks') ?: 2) ?>" required>
            </div>
        </div>
        <button class="btn" type="submit" style="margin-top:1rem">Simpan mata kuliah</button>
    </form>
</section>

<?= $this->endSection() ?>