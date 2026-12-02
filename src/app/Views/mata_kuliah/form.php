<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Edit <?= esc($mk['kode']) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<p><a href="<?= site_url('dosen/mata-kuliah') ?>">&larr; Kembali ke daftar mata kuliah</a></p>

<div class="page-head">
    <h1>Edit mata kuliah</h1>
    <p><?= esc($mk['kode']) ?> &middot; <?= esc($mk['nama']) ?></p>
</div>

<form class="panel" action="<?= site_url('dosen/mata-kuliah/' . (int) $mk['id'] . '/update') ?>" method="post" novalidate>
    <?= csrf_field() ?>
    <div class="grid-form">
        <div>
            <label for="kode">Kode</label>
            <input id="kode" name="kode" type="text" maxlength="10" value="<?= esc(old('kode', $mk['kode'])) ?>" required>
        </div>
        <div>
            <label for="nama">Nama mata kuliah</label>
            <input id="nama" name="nama" type="text" maxlength="100" value="<?= esc(old('nama', $mk['nama'])) ?>" required>
        </div>
        <div>
            <label for="sks">SKS</label>
            <input id="sks" name="sks" type="number" min="1" max="6" value="<?= esc(old('sks', $mk['sks'])) ?>" required>
        </div>
    </div>
    <div style="margin-top:1rem;display:flex;gap:.5rem;flex-wrap:wrap">
        <button class="btn" type="submit">Simpan perubahan</button>
        <a class="btn ghost" href="<?= site_url('dosen/mata-kuliah') ?>">Batal</a>
    </div>
</form>

<section aria-labelledby="h-bahaya">
    <h2 id="h-bahaya">Hapus mata kuliah</h2>
    <form class="panel" action="<?= site_url('dosen/mata-kuliah/' . (int) $mk['id'] . '/hapus') ?>" method="post"
          onsubmit="return confirm('Hapus <?= esc($mk['nama'], 'js') ?>? Seluruh peserta, pertemuan, dan catatan kehadirannya ikut terhapus dan tidak bisa dikembalikan.')">
        <?= csrf_field() ?>
        <p style="margin-top:0">Menghapus mata kuliah juga menghapus <b>semua peserta, pertemuan, dan catatan kehadiran</b> di dalamnya.</p>
        <button class="btn danger" type="submit">Hapus mata kuliah ini</button>
    </form>
</section>

<?= $this->endSection() ?>