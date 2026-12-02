<?php

namespace App\Models;

use CodeIgniter\Model;

class AbsensiModel extends Model
{
    protected $table         = 'absensi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['sesi_id', 'mahasiswa_id', 'status', 'keterangan', 'waktu_absen'];

    protected $validationRules = [
        'sesi_id'      => 'required|is_natural_no_zero|is_not_unique[sesi_absensi.id]',
        'mahasiswa_id' => 'required|is_natural_no_zero|is_not_unique[users.id]',
        'status'       => 'required|in_list[hadir,izin,sakit,alpha]',
        'keterangan'   => 'permit_empty|max_length[255]',
        'waktu_absen'  => 'required',
    ];

    public function sudahAbsen(int $sesiId, int $mahasiswaId): bool
    {
        return $this->where(['sesi_id' => $sesiId, 'mahasiswa_id' => $mahasiswaId])->countAllResults() > 0;
    }

    /**
     * Catat absensi dengan semua pengecekan bisnis.
     * Mengembalikan ['ok' => bool, 'pesan' => string].
     *
     * Mahasiswa hanya boleh memilih hadir/izin/sakit; "alpha" hanya dari dosen.
     */
    public function catat(int $sesiId, int $mahasiswaId, string $status, ?string $keterangan = null, bool $olehDosen = false): array
    {
        $sesi = model(SesiAbsensiModel::class)->find($sesiId);

        if ($sesi === null) {
            return ['ok' => false, 'pesan' => 'Sesi absensi tidak ditemukan.'];
        }
        if (! $olehDosen && $sesi['status'] !== 'dibuka') {
            return ['ok' => false, 'pesan' => 'Sesi absensi sudah ditutup.'];
        }
        if (! model(PesertaKuliahModel::class)->terdaftar((int) $sesi['mata_kuliah_id'], $mahasiswaId)) {
            return ['ok' => false, 'pesan' => 'Anda tidak terdaftar pada mata kuliah ini.'];
        }
        if (! $olehDosen && ! in_array($status, ['hadir', 'izin', 'sakit'], true)) {
            return ['ok' => false, 'pesan' => 'Status absensi tidak valid.'];
        }
        if (in_array($status, ['izin', 'sakit'], true) && trim((string) $keterangan) === '') {
            return ['ok' => false, 'pesan' => 'Keterangan wajib diisi untuk izin atau sakit.'];
        }
        if ($this->sudahAbsen($sesiId, $mahasiswaId)) {
            return ['ok' => false, 'pesan' => 'Anda sudah absen pada pertemuan ini.'];
        }

        $ok = $this->insert([
            'sesi_id'      => $sesiId,
            'mahasiswa_id' => $mahasiswaId,
            'status'       => $status,
            'keterangan'   => $keterangan !== null && trim($keterangan) !== '' ? trim($keterangan) : null,
            'waktu_absen'  => date('Y-m-d H:i:s'),
        ]);

        return $ok
            ? ['ok' => true, 'pesan' => 'Absensi berhasil dicatat.']
            : ['ok' => false, 'pesan' => implode(' ', $this->errors()) ?: 'Gagal menyimpan absensi.'];
    }

    /** Daftar kehadiran satu sesi: seluruh peserta, termasuk yang belum absen. */
    public function getBySesi(int $sesiId): array
    {
        return $this->db->table('sesi_absensi s')
            ->select('u.id AS mahasiswa_id, u.nomor_induk, u.nama, a.status, a.keterangan, a.waktu_absen')
            ->join('peserta_kuliah p', 'p.mata_kuliah_id = s.mata_kuliah_id')
            ->join('users u', 'u.id = p.mahasiswa_id')
            ->join('absensi a', 'a.sesi_id = s.id AND a.mahasiswa_id = u.id', 'left')
            ->where('s.id', $sesiId)
            ->orderBy('u.nomor_induk')
            ->get()->getResultArray();
    }

    /** Rekap per mahasiswa untuk satu mata kuliah (hadir/izin/sakit/alpha + persen). */
    public function rekapMataKuliah(int $mataKuliahId): array
    {
        $rows = $this->db->query(
            "SELECT u.id, u.nomor_induk, u.nama,
                    COALESCE(SUM(a.status = 'hadir'), 0) AS hadir,
                    COALESCE(SUM(a.status = 'izin'),  0) AS izin,
                    COALESCE(SUM(a.status = 'sakit'), 0) AS sakit,
                    COALESCE(SUM(a.status = 'alpha'), 0) AS alpha
               FROM peserta_kuliah p
               JOIN users u ON u.id = p.mahasiswa_id
          LEFT JOIN sesi_absensi s ON s.mata_kuliah_id = p.mata_kuliah_id
          LEFT JOIN absensi a ON a.sesi_id = s.id AND a.mahasiswa_id = u.id
              WHERE p.mata_kuliah_id = ?
           GROUP BY u.id, u.nomor_induk, u.nama
           ORDER BY u.nomor_induk",
            [$mataKuliahId]
        )->getResultArray();

        $totalSesi = model(SesiAbsensiModel::class)->where('mata_kuliah_id', $mataKuliahId)->countAllResults();

        foreach ($rows as &$r) {
            $r['total_sesi'] = $totalSesi;
            $r['persen']     = $totalSesi > 0 ? (int) round($r['hadir'] / $totalSesi * 100) : 0;
        }

        return $rows;
    }

    /**
     * Rekap kehadiran seorang mahasiswa per mata kuliah, untuk dashboard mahasiswa.
     * Tiap mata kuliah berisi `pertemuan` => [['ke' => 1, 'status' => 'hadir'|null, 'sesi' => 'dibuka'|'ditutup'], ...]
     */
    public function rekapMahasiswa(int $mahasiswaId): array
    {
        $mkList = model(MataKuliahModel::class)->getByMahasiswa($mahasiswaId);
        if ($mkList === []) {
            return [];
        }

        $rows = $this->db->table('sesi_absensi s')
            ->select('s.mata_kuliah_id, s.pertemuan_ke, s.status AS status_sesi, a.status')
            ->join('peserta_kuliah p', 'p.mata_kuliah_id = s.mata_kuliah_id AND p.mahasiswa_id = ' . (int) $mahasiswaId)
            ->join('absensi a', 'a.sesi_id = s.id AND a.mahasiswa_id = ' . (int) $mahasiswaId, 'left')
            ->orderBy('s.mata_kuliah_id')->orderBy('s.pertemuan_ke')
            ->get()->getResultArray();

        $per = [];
        foreach ($rows as $r) {
            $per[$r['mata_kuliah_id']][] = [
                'ke'     => (int) $r['pertemuan_ke'],
                'status' => $r['status'],
                'sesi'   => $r['status_sesi'],
            ];
        }

        foreach ($mkList as &$mk) {
            $mk['pertemuan'] = $per[$mk['id']] ?? [];
            $hitung = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpha' => 0];
            $dihitung = 0; // sesi yang sudah selesai atau sudah diabsen

            foreach ($mk['pertemuan'] as $p) {
                if ($p['status'] !== null) {
                    $hitung[$p['status']]++;
                }
                if ($p['status'] !== null || $p['sesi'] === 'ditutup') {
                    $dihitung++;
                }
            }

            $mk += $hitung;
            $mk['total_sesi'] = $dihitung;
            $mk['persen']     = $dihitung > 0 ? (int) round($hitung['hadir'] / $dihitung * 100) : 0;
        }

        return $mkList;
    }
}