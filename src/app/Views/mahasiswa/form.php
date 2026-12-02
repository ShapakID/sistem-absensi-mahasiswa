<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Edit Mahasiswa<?= $this->endSection() ?>

<?= $this->section('content') ?>

<p><a href="<?= site_url('dosen/mahasiswa') ?>">&larr; Kembali ke daftar mahasiswa</a></p>

<div class="page-head">
    <h1>Edit mahasiswa</h1>
    <p><?= esc($mhs['nim']) ?> &middot; <?= esc($mhs['nama']) ?></p>
</div>

<form class="panel" action="<?= site_url('dosen/mahasiswa/' . (int) $mhs['id'] . '/update') ?>" method="post" novalidate>
    <?= csrf_field() ?>
    <div class="grid-form">
        <div>
            <label for="nim">NIM</label>
            <input id="nim" name="nim" type="text" maxlength="20" value="<?= esc(old('nim', $mhs['nim'])) ?>" required>
        </div>
        <div>
            <label for="nama">Nama lengkap</label>
            <input id="nama" name="nama" type="text" maxlength="100" value="<?= esc(old('nama', $mhs['nama'])) ?>" required>
        </div>
        <div>
            <label for="email">Email</label>
            <input id="email" name="email" type="email" maxlength="100" value="<?= esc(old('email', $mhs['email'] ?? '')) ?>">
        </div>
        <div>
            <label for="prodi">Prodi</label>
            <input id="prodi" name="prodi" type="text" maxlength="100" value="<?= esc(old('prodi', $mhs['prodi'] ?? '')) ?>">
        </div>
        <div>
            <label for="angkatan">Angkatan</label>
            <input id="angkatan" name="angkatan" type="number" min="2000" max="2100" value="<?= esc(old('angkatan', $mhs['angkatan'] ?? '')) ?>">
        </div>
    </div>
    <div style="margin-top:1rem;display:flex;gap:.5rem">
        <button class="btn" type="submit">Simpan perubahan</button>
        <a class="btn ghost" href="<?= site_url('dosen/mahasiswa') ?>">Batal</a>
    </div>
</form>

<?= $this->endSection() ?>