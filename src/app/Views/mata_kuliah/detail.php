<?php
$peserta        = $peserta ?? [];
$belumTerdaftar = $belumTerdaftar ?? [];
$pertemuan      = $pertemuan ?? [];
$mkId           = (int) $mk['id'];
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= esc($mk['kode']) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<p><a href="<?= site_url('dosen/mata-kuliah') ?>">&larr; Kembali ke daftar mata kuliah</a></p>

<div class="page-head">
    <h1><?= esc($mk['kode']) ?> &middot; <?= esc($mk['nama']) ?></h1>
    <p><?= (int) $mk['sks'] ?> SKS &middot; <?= count($peserta) ?> peserta &middot; <?= count($pertemuan) ?> pertemuan</p>
    <p style="margin-top:.6rem">
        <a class="btn ghost sm" href="<?= site_url('dosen/laporan/' . $mkId) ?>">Lihat laporan</a>
        <a class="btn ghost sm" href="<?= site_url('dosen/mata-kuliah/' . $mkId . '/edit') ?>">Edit mata kuliah</a>
    </p>
</div>

<section aria-labelledby="h-pt" style="margin-top:0">
    <h2 id="h-pt">Pertemuan</h2>
    <div class="table-wrap">
    <table>
        <thead><tr><th>Pert.</th><th>Tanggal</th><th>Materi</th><th class="num">Hadir</th><th>Pencatatan</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php if ($pertemuan === []): ?>
            <tr><td colspan="6" class="empty">Belum ada pertemuan. Buat pertemuan pertama di bawah.</td></tr>
        <?php endif ?>
        <?php foreach ($pertemuan as $t): ?>
            <?php $lengkap = (int) $t['jumlah_peserta'] > 0 && (int) $t['jumlah_tercatat'] >= (int) $t['jumlah_peserta']; ?>
            <tr>
                <td><b><?= (int) $t['pertemuan_ke'] ?></b></td>
                <td class="small nowrap"><?= esc(date('d M Y', strtotime($t['tanggal']))) ?></td>
                <td><?= esc($t['materi'] ?? '-') ?></td>
                <td class="num"><?= (int) $t['jumlah_hadir'] ?>/<?= (int) $t['jumlah_peserta'] ?></td>
                <td>
                    <span class="badge <?= $lengkap ? 'st-hadir' : ((int) $t['jumlah_tercatat'] === 0 ? 'st-belum' : 'st-dibuka') ?>">
                        <?= $lengkap ? 'lengkap' : ((int) $t['jumlah_tercatat'] === 0 ? 'belum dicatat' : (int) $t['jumlah_tercatat'] . '/' . (int) $t['jumlah_peserta']) ?>
                    </span>
                </td>
                <td><a class="btn sm" href="<?= site_url('dosen/pertemuan/' . (int) $t['id']) ?>">Catat kehadiran</a></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
    </div>

    <form class="panel" action="<?= site_url('dosen/mata-kuliah/' . $mkId . '/pertemuan/buat') ?>" method="post" novalidate style="margin-top:1rem">
        <?= csrf_field() ?>
        <h3 style="margin-top:0">Buat pertemuan baru</h3>
        <div class="grid-form">
            <div>
                <label for="pertemuan_ke">Pertemuan ke</label>
                <input id="pertemuan_ke" name="pertemuan_ke" type="number" min="1" max="16"
                       value="<?= esc(old('pertemuan_ke') ?: $berikutnya) ?>" required>
            </div>
            <div>
                <label for="tanggal">Tanggal</label>
                <input id="tanggal" name="tanggal" type="date" value="<?= esc(old('tanggal') ?: date('Y-m-d')) ?>" required>
            </div>
            <div>
                <label for="materi">Materi <span class="muted">(opsional)</span></label>
                <input id="materi" name="materi" type="text" maxlength="150" value="<?= esc(old('materi')) ?>">
            </div>
        </div>
        <button class="btn" type="submit" style="margin-top:1rem">Buat pertemuan</button>
    </form>
</section>

<section aria-labelledby="h-peserta">
    <h2 id="h-peserta">Peserta kuliah</h2>
    <div class="cols-2">
        <div class="table-wrap">
        <table>
            <thead><tr><th>NIM</th><th>Nama</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if ($peserta === []): ?>
                <tr><td colspan="3" class="empty">Belum ada peserta.</td></tr>
            <?php endif ?>
            <?php foreach ($peserta as $p): ?>
                <tr>
                    <td><?= esc($p['nim']) ?></td>
                    <td><?= esc($p['nama']) ?></td>
                    <td>
                        <form class="inline" action="<?= site_url('dosen/mata-kuliah/' . $mkId . '/peserta/' . (int) $p['id'] . '/keluarkan') ?>" method="post"
                              onsubmit="return confirm('Keluarkan <?= esc($p['nama'], 'js') ?> dari mata kuliah ini? Riwayat absensinya tetap tersimpan.')">
                            <?= csrf_field() ?>
                            <button class="btn danger sm" type="submit">Keluarkan</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
        </div>

        <form class="panel" action="<?= site_url('dosen/mata-kuliah/' . $mkId . '/peserta/tambah') ?>" method="post">
            <?= csrf_field() ?>
            <h3 style="margin-top:0">Tambah peserta</h3>
            <?php if ($belumTerdaftar === []): ?>
                <p class="muted">Semua mahasiswa sudah terdaftar. Tambahkan mahasiswa baru di menu
                    <a href="<?= site_url('dosen/mahasiswa') ?>">Mahasiswa</a>.</p>
            <?php else: ?>
                <fieldset style="border:0;padding:0;margin:0;max-height:16rem;overflow:auto">
                    <legend class="muted small" style="padding:0;margin-bottom:.4rem">Centang mahasiswa yang akan ditambahkan</legend>
                    <?php foreach ($belumTerdaftar as $m): ?>
                        <label style="display:flex;gap:.5rem;align-items:center;font-weight:500;margin:.2rem 0">
                            <input type="checkbox" name="mahasiswa_id[]" value="<?= (int) $m['id'] ?>" style="width:auto">
                            <?= esc($m['nim']) ?> &ndash; <?= esc($m['nama']) ?>
                        </label>
                    <?php endforeach ?>
                </fieldset>
                <button class="btn" type="submit" style="margin-top:.9rem">Tambahkan yang dicentang</button>
            <?php endif ?>
        </form>
    </div>
</section>

<?= $this->endSection() ?>