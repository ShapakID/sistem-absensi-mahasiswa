<?php
/**
 * Kelola data mahasiswa (alur no. 2).
 * Variabel: $user, $aktif ('mahasiswa'), $daftar (MahasiswaModel::cari()), $q (kata pencarian)
 * Aksi (POST): dosen/mahasiswa/simpan, dosen/mahasiswa/{id}/hapus
 * Link: dosen/mahasiswa/{id}/edit
 */
$daftar = $daftar ?? [];
$q      = $q ?? '';
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Mahasiswa<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="page-head">
    <h1>Data Mahasiswa</h1>
    <p>Mahasiswa hanya sebagai data. Kehadiran dicatat oleh dosen.</p>
</div>

<section aria-labelledby="h-daftar" style="margin-top:0">
    <div class="toolbar">
        <h2 id="h-daftar">Daftar mahasiswa <span class="muted small">(<?= count($daftar) ?>)</span></h2>
        <form action="<?= site_url('dosen/mahasiswa') ?>" method="get" role="search">
            <input type="search" name="q" value="<?= esc($q, 'attr') ?>" placeholder="Cari NIM atau nama" aria-label="Cari mahasiswa">
            <button class="btn ghost sm" type="submit">Cari</button>
            <?php if ($q !== ''): ?><a class="btn ghost sm" href="<?= site_url('dosen/mahasiswa') ?>">Reset</a><?php endif ?>
        </form>
    </div>
    <div class="table-wrap">
    <table>
        <thead><tr><th>NIM</th><th>Nama</th><th>Prodi</th><th>Angkatan</th><th class="num">Mata kuliah</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php if ($daftar === []): ?>
            <tr><td colspan="6" class="empty"><?= $q !== '' ? 'Tidak ada mahasiswa yang cocok.' : 'Belum ada mahasiswa. Tambahkan di bawah.' ?></td></tr>
        <?php endif ?>
        <?php foreach ($daftar as $m): ?>
            <tr>
                <td><?= esc($m['nim']) ?></td>
                <td><b><?= esc($m['nama']) ?></b><?php if (! empty($m['email'])): ?><br><span class="muted small"><?= esc($m['email']) ?></span><?php endif ?></td>
                <td><?= esc($m['prodi'] ?? '-') ?></td>
                <td><?= esc($m['angkatan'] ?? '-') ?></td>
                <td class="num"><?= (int) $m['jumlah_mk'] ?></td>
                <td>
                    <a class="btn ghost sm" href="<?= site_url('dosen/mahasiswa/' . (int) $m['id'] . '/edit') ?>">Edit</a>
                    <form class="inline" action="<?= site_url('dosen/mahasiswa/' . (int) $m['id'] . '/hapus') ?>" method="post"
                          onsubmit="return confirm('Hapus mahasiswa <?= esc($m['nama'], 'js') ?>?')">
                        <?= csrf_field() ?>
                        <button class="btn danger sm" type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
    </div>
</section>

<section aria-labelledby="h-tambah">
    <h2 id="h-tambah">Tambah mahasiswa</h2>
    <form class="panel" action="<?= site_url('dosen/mahasiswa/simpan') ?>" method="post" novalidate>
        <?= csrf_field() ?>
        <div class="grid-form">
            <div>
                <label for="nim">NIM</label>
                <input id="nim" name="nim" type="text" maxlength="20" value="<?= esc(old('nim')) ?>" required>
            </div>
            <div>
                <label for="nama">Nama lengkap</label>
                <input id="nama" name="nama" type="text" maxlength="100" value="<?= esc(old('nama')) ?>" required>
            </div>
            <div>
                <label for="email">Email <span class="muted">(opsional)</span></label>
                <input id="email" name="email" type="email" maxlength="100" value="<?= esc(old('email')) ?>">
            </div>
            <div>
                <label for="prodi">Prodi <span class="muted">(opsional)</span></label>
                <input id="prodi" name="prodi" type="text" maxlength="100" value="<?= esc(old('prodi')) ?>">
            </div>
            <div>
                <label for="angkatan">Angkatan <span class="muted">(opsional)</span></label>
                <input id="angkatan" name="angkatan" type="number" min="2000" max="2100" value="<?= esc(old('angkatan')) ?>">
            </div>
        </div>
        <button class="btn" type="submit" style="margin-top:1rem">Simpan mahasiswa</button>
    </form>
</section>

<?= $this->endSection() ?>
