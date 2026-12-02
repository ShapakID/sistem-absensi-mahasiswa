<?php
/**
 * Pencatatan kehadiran satu pertemuan (alur no. 5): dosen memilih Hadir / Izin / Sakit / Alpa
 * untuk SEMUA peserta lalu menyimpan sekaligus.
 * Variabel:
 *   $user, $aktif ('mata-kuliah')
 *   $pertemuan : PertemuanModel::getMilik()  (+ kode, mk_nama)
 *   $peserta   : AbsensiModel::getByPertemuan()
 *   $hitung    : AbsensiModel::hitungStatus()
 * Aksi (POST):
 *   dosen/pertemuan/{id}/simpan   -> kehadiran[mahasiswa_id][status], kehadiran[mahasiswa_id][keterangan]
 *   dosen/pertemuan/{id}/update   -> tanggal, materi
 *   dosen/pertemuan/{id}/hapus
 */
$id      = (int) $pertemuan['id'];
$labels  = ['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpa' => 'Alpa'];
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Kehadiran <?= esc($pertemuan['kode']) ?> P<?= (int) $pertemuan['pertemuan_ke'] ?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<p><a href="<?= site_url('dosen/mata-kuliah/' . (int) $pertemuan['mata_kuliah_id']) ?>">&larr; Kembali ke <?= esc($pertemuan['kode']) ?></a></p>

<div class="page-head">
    <h1><?= esc($pertemuan['kode']) ?> &middot; Pertemuan <?= (int) $pertemuan['pertemuan_ke'] ?></h1>
    <p>
        <?= esc($pertemuan['mk_nama']) ?>
        <?php if (! empty($pertemuan['materi'])): ?> &mdash; <?= esc($pertemuan['materi']) ?><?php endif ?>
        <br><?= esc(date('d M Y', strtotime($pertemuan['tanggal']))) ?>
    </p>
</div>

<div class="panel stats">
    <div class="stat"><b><?= (int) $hitung['hadir'] ?></b><span>Hadir</span></div>
    <div class="stat"><b><?= (int) $hitung['izin'] ?></b><span>Izin</span></div>
    <div class="stat"><b><?= (int) $hitung['sakit'] ?></b><span>Sakit</span></div>
    <div class="stat"><b><?= (int) $hitung['alpa'] ?></b><span>Alpa</span></div>
    <div class="stat"><b><?= (int) $hitung['belum'] ?></b><span>Belum dicatat</span></div>
</div>

<section aria-labelledby="h-absen">
    <div class="toolbar">
        <h2 id="h-absen">Catat kehadiran</h2>
        <?php if ($peserta !== []): ?>
            <div style="display:flex;gap:.5rem;flex-wrap:wrap">
                <button class="btn ghost sm" type="button" data-semua="hadir">Semua hadir</button>
                <button class="btn ghost sm" type="button" data-semua="alpa">Semua alpa</button>
            </div>
        <?php endif ?>
    </div>

    <?php if ($peserta === []): ?>
        <div class="panel empty">Mata kuliah ini belum punya peserta.
            <a href="<?= site_url('dosen/mata-kuliah/' . (int) $pertemuan['mata_kuliah_id']) ?>">Tambah peserta</a> dulu.</div>
    <?php else: ?>
    <form class="panel" id="form-absen" action="<?= site_url('dosen/pertemuan/' . $id . '/simpan') ?>" method="post" style="padding-bottom:0">
        <?= csrf_field() ?>
        <div class="table-wrap" style="border:0">
        <table>
            <thead><tr><th>NIM</th><th>Nama</th><th>Status kehadiran</th><th>Keterangan</th></tr></thead>
            <tbody>
            <?php foreach ($peserta as $p): ?>
                <?php
                $mid     = (int) $p['mahasiswa_id'];
                $current = $p['status'] ?? 'hadir'; // yang belum dicatat diberi pilihan awal "hadir"
                ?>
                <tr>
                    <td><?= esc($p['nim']) ?></td>
                    <td>
                        <b><?= esc($p['nama']) ?></b>
                        <?php if ($p['status'] === null): ?><br><span class="badge st-belum">belum dicatat</span><?php endif ?>
                    </td>
                    <td>
                        <div class="radios row" role="radiogroup" aria-label="Status <?= esc($p['nama'], 'attr') ?>">
                            <?php foreach ($labels as $val => $label): ?>
                                <label class="r-<?= $val ?>">
                                    <input type="radio" name="kehadiran[<?= $mid ?>][status]" value="<?= $val ?>"
                                           <?= $current === $val ? 'checked' : '' ?>>
                                    <?= $label ?>
                                </label>
                            <?php endforeach ?>
                        </div>
                    </td>
                    <td>
                        <input name="kehadiran[<?= $mid ?>][keterangan]" type="text" maxlength="255"
                               value="<?= esc($p['keterangan'] ?? '', 'attr') ?>" placeholder="Opsional"
                               aria-label="Keterangan <?= esc($p['nama'], 'attr') ?>">
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
        </div>
        <div class="sticky-save">
            <button class="btn" type="submit">Simpan kehadiran</button>
            <span class="muted small">Pilihan awal &ldquo;Hadir&rdquo; baru tersimpan setelah Anda menekan Simpan.</span>
        </div>
    </form>
    <?php endif ?>
</section>

<section aria-labelledby="h-edit">
    <h2 id="h-edit">Data pertemuan</h2>
    <div class="cols-2">
        <form class="panel" action="<?= site_url('dosen/pertemuan/' . $id . '/update') ?>" method="post" novalidate>
            <?= csrf_field() ?>
            <div class="field">
                <label for="tanggal">Tanggal</label>
                <input id="tanggal" name="tanggal" type="date" value="<?= esc(old('tanggal', $pertemuan['tanggal'])) ?>" required>
            </div>
            <div class="field">
                <label for="materi">Materi</label>
                <input id="materi" name="materi" type="text" maxlength="150" value="<?= esc(old('materi', $pertemuan['materi'] ?? '')) ?>">
            </div>
            <button class="btn ghost" type="submit">Simpan data pertemuan</button>
        </form>

        <form class="panel" action="<?= site_url('dosen/pertemuan/' . $id . '/hapus') ?>" method="post"
              onsubmit="return confirm('Hapus pertemuan ini beserta seluruh catatan kehadirannya?')">
            <?= csrf_field() ?>
            <p style="margin-top:0">Menghapus pertemuan juga menghapus <b>semua catatan kehadiran</b> di pertemuan ini.</p>
            <button class="btn danger" type="submit">Hapus pertemuan</button>
        </form>
    </div>
</section>

<script>
document.querySelectorAll('[data-semua]').forEach(function (tombol) {
    tombol.addEventListener('click', function () {
        var status = tombol.getAttribute('data-semua');
        document.querySelectorAll('#form-absen input[type=radio][value="' + status + '"]')
            .forEach(function (r) { r.checked = true; });
    });
});
</script>

<?= $this->endSection() ?>
