<?php
/**
 * Pilih mata kuliah untuk dilihat laporannya (alur no. 6).
 * Variabel: $user, $aktif ('laporan'), $mataKuliah (MataKuliahModel::getByDosen())
 * Link: dosen/laporan/{mata_kuliah_id}
 */
$mataKuliah = $mataKuliah ?? [];
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Laporan<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="page-head">
    <h1>Laporan Absensi</h1>
    <p>Pilih mata kuliah untuk melihat rekap kehadiran per mahasiswa dan per pertemuan.</p>
</div>

<div class="table-wrap">
<table>
    <thead><tr><th>Kode</th><th>Mata kuliah</th><th class="num">Peserta</th><th class="num">Pertemuan</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php if ($mataKuliah === []): ?>
        <tr><td colspan="5" class="empty">Belum ada mata kuliah.</td></tr>
    <?php endif ?>
    <?php foreach ($mataKuliah as $mk): ?>
        <tr>
            <td><b><?= esc($mk['kode']) ?></b></td>
            <td><?= esc($mk['nama']) ?></td>
            <td class="num"><?= (int) $mk['jumlah_peserta'] ?></td>
            <td class="num"><?= (int) $mk['jumlah_pertemuan'] ?></td>
            <td><a class="btn sm" href="<?= site_url('dosen/laporan/' . (int) $mk['id']) ?>">Lihat laporan</a></td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table>
</div>

<?= $this->endSection() ?>
