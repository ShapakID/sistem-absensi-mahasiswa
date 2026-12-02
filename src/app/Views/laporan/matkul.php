<?php
/**
 * Laporan satu mata kuliah (alur no. 6): per mahasiswa, per pertemuan, dan matriks.
 * Variabel:
 *   $user, $aktif ('laporan')
 *   $mk              : baris mata_kuliah
 *   $rekap           : AbsensiModel::rekapMataKuliah()   (view v_rekap_matkul, per mahasiswa)
 *   $rekapPertemuan  : AbsensiModel::rekapPertemuan()    (view v_rekap_pertemuan, per pertemuan)
 *   $matriks         : AbsensiModel::matriks()           [mahasiswa_id => [pertemuan_id => status]]
 */
$rekap          = $rekap ?? [];
$rekapPertemuan = $rekapPertemuan ?? [];
$matriks        = $matriks ?? [];
$huruf          = ['hadir' => 'H', 'izin' => 'I', 'sakit' => 'S', 'alpa' => 'A'];
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Laporan <?= esc($mk['kode']) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<p><a href="<?= site_url('dosen/laporan') ?>">&larr; Kembali ke laporan</a></p>

<div class="page-head">
    <h1>Laporan &middot; <?= esc($mk['kode']) ?></h1>
    <p><?= esc($mk['nama']) ?> &middot; <?= count($rekapPertemuan) ?> pertemuan &middot; <?= count($rekap) ?> peserta</p>
    <p style="margin-top:.6rem"><button class="btn ghost sm" type="button" onclick="window.print()">Cetak</button></p>
</div>

<section aria-labelledby="h-mhs" style="margin-top:0">
    <h2 id="h-mhs">Rekap per mahasiswa</h2>
    <div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>NIM</th><th>Nama</th>
                <th class="num">Hadir</th><th class="num">Izin</th><th class="num">Sakit</th><th class="num">Alpa</th>
                <th class="num">Kehadiran</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($rekap === []): ?>
            <tr><td colspan="7" class="empty">Belum ada peserta terdaftar.</td></tr>
        <?php endif ?>
        <?php foreach ($rekap as $r): ?>
            <?php $persen = $r['persen_hadir']; ?>
            <tr>
                <td><?= esc($r['nim']) ?></td>
                <td><?= esc($r['mahasiswa']) ?></td>
                <td class="num"><?= (int) $r['hadir'] ?></td>
                <td class="num"><?= (int) $r['izin'] ?></td>
                <td class="num"><?= (int) $r['sakit'] ?></td>
                <td class="num"><?= (int) $r['alpa'] ?></td>
                <td class="num">
                    <?php if ($persen === null): ?>
                        <span class="muted">-</span>
                    <?php else: ?>
                        <b <?= (float) $persen < 75 ? 'style="color:var(--alpha)"' : '' ?>><?= esc(rtrim(rtrim(number_format((float) $persen, 1, '.', ''), '0'), '.')) ?>%</b>
                    <?php endif ?>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
    </div>
    <p class="muted small">Persentase = jumlah hadir dibagi seluruh pertemuan yang sudah dibuat. Di bawah 75% ditandai merah.</p>
</section>

<section aria-labelledby="h-pt">
    <h2 id="h-pt">Rekap per pertemuan</h2>
    <div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Pert.</th><th>Tanggal</th><th>Materi</th>
                <th class="num">Hadir</th><th class="num">Izin</th><th class="num">Sakit</th><th class="num">Alpa</th>
                <th class="num">Belum dicatat</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($rekapPertemuan === []): ?>
            <tr><td colspan="9" class="empty">Belum ada pertemuan.</td></tr>
        <?php endif ?>
        <?php foreach ($rekapPertemuan as $t): ?>
            <tr>
                <td><b><?= (int) $t['pertemuan_ke'] ?></b></td>
                <td class="small nowrap"><?= esc(date('d M Y', strtotime($t['tanggal']))) ?></td>
                <td><?= esc($t['materi'] ?? '-') ?></td>
                <td class="num"><?= (int) $t['hadir'] ?></td>
                <td class="num"><?= (int) $t['izin'] ?></td>
                <td class="num"><?= (int) $t['sakit'] ?></td>
                <td class="num"><?= (int) $t['alpa'] ?></td>
                <td class="num"><?= (int) $t['belum_dicatat'] ?></td>
                <td><a class="btn ghost sm" href="<?= site_url('dosen/pertemuan/' . (int) $t['pertemuan_id']) ?>">Buka</a></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
    </div>
</section>

<?php if ($rekapPertemuan !== [] && $rekap !== []): ?>
<section aria-labelledby="h-mx">
    <h2 id="h-mx">Matriks kehadiran</h2>
    <div class="table-wrap">
    <table class="matrix">
        <thead>
            <tr>
                <th>NIM</th><th>Nama</th>
                <?php foreach ($rekapPertemuan as $t): ?><th>P<?= (int) $t['pertemuan_ke'] ?></th><?php endforeach ?>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($rekap as $r): ?>
            <tr>
                <td><?= esc($r['nim']) ?></td>
                <td><?= esc($r['mahasiswa']) ?></td>
                <?php foreach ($rekapPertemuan as $t): ?>
                    <?php $st = $matriks[$r['mahasiswa_id']][$t['pertemuan_id']] ?? null; ?>
                    <td>
                        <?php if ($st === null): ?>
                            <span class="badge st-belum" title="Belum dicatat">-</span>
                        <?php else: ?>
                            <span class="badge st-<?= esc($st, 'attr') ?>" title="<?= esc(ucfirst($st), 'attr') ?>"><?= $huruf[$st] ?></span>
                        <?php endif ?>
                    </td>
                <?php endforeach ?>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
    </div>
    <p class="muted small">H = Hadir, I = Izin, S = Sakit, A = Alpa, - = belum dicatat.</p>
</section>
<?php endif ?>

<?= $this->endSection() ?>
