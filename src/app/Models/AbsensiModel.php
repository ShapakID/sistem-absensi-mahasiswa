<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Catatan kehadiran. SEMUA data diisi oleh dosen (mahasiswa tidak mengabsen sendiri).
 * Satu mahasiswa = satu catatan per pertemuan (UNIQUE pertemuan_id + mahasiswa_id),
 * jadi mengubah status = UPDATE pada catatan yang sama.
 */
class AbsensiModel extends Model
{
    public const STATUS = ['hadir', 'izin', 'sakit', 'alpa'];

    protected $table         = 'absensi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['pertemuan_id', 'mahasiswa_id', 'status', 'keterangan'];

    protected $validationRules = [
        'pertemuan_id' => 'required|is_natural_no_zero|is_not_unique[pertemuan.id]',
        'mahasiswa_id' => 'required|is_natural_no_zero|is_not_unique[mahasiswa.id]',
        'status'       => 'required|in_list[hadir,izin,sakit,alpa]',
        'keterangan'   => 'permit_empty|max_length[255]',
    ];

    /**
     * Daftar kehadiran satu pertemuan: SELURUH peserta mata kuliah,
     * termasuk yang belum dicatat (absensi_id & status = null).
     */
    public function getByPertemuan(int $pertemuanId): array
    {
        return $this->db->table('pertemuan t')
            ->select('a.id AS absensi_id, m.id AS mahasiswa_id, m.nim, m.nama, a.status, a.keterangan')
            ->join('peserta_kuliah p', 'p.mata_kuliah_id = t.mata_kuliah_id')
            ->join('mahasiswa m', 'm.id = p.mahasiswa_id')
            ->join('absensi a', 'a.pertemuan_id = t.id AND a.mahasiswa_id = m.id', 'left')
            ->where('t.id', $pertemuanId)
            ->orderBy('m.nim')
            ->get()->getResultArray();
    }

    /** Hitung jumlah tiap status dari hasil getByPertemuan(). */
    public function hitungStatus(array $peserta): array
    {
        $hitung = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpa' => 0, 'belum' => 0];
        foreach ($peserta as $p) {
            $hitung[$p['status'] ?? 'belum']++;
        }

        return $hitung;
    }

    /**
     * Simpan kehadiran seluruh mahasiswa satu pertemuan sekaligus (insert atau update).
     *
     * @param array $data [mahasiswa_id => ['status' => 'hadir', 'keterangan' => '...'], ...]
     * @return array ['ok' => bool, 'pesan' => string, 'jumlah' => int]
     */
    public function simpanBanyak(int $pertemuanId, array $data): array
    {
        $pertemuan = model(PertemuanModel::class)->find($pertemuanId);
        if ($pertemuan === null) {
            return ['ok' => false, 'pesan' => 'Pertemuan tidak ditemukan.', 'jumlah' => 0];
        }
        if ($data === []) {
            return ['ok' => false, 'pesan' => 'Tidak ada data kehadiran yang dikirim.', 'jumlah' => 0];
        }

        $peserta = model(PesertaKuliahModel::class);
        $mkId    = (int) $pertemuan['mata_kuliah_id'];

        // Validasi semua baris dulu agar tidak tersimpan setengah-setengah.
        $baris = [];
        foreach ($data as $mahasiswaId => $item) {
            $mahasiswaId = (int) $mahasiswaId;
            $status      = (string) ($item['status'] ?? '');
            $keterangan  = trim((string) ($item['keterangan'] ?? ''));

            if (! in_array($status, self::STATUS, true)) {
                return ['ok' => false, 'pesan' => 'Status kehadiran tidak valid.', 'jumlah' => 0];
            }
            if (! $peserta->terdaftar($mkId, $mahasiswaId)) {
                return ['ok' => false, 'pesan' => 'Ada mahasiswa yang tidak terdaftar pada mata kuliah ini.', 'jumlah' => 0];
            }
            if (mb_strlen($keterangan) > 255) {
                return ['ok' => false, 'pesan' => 'Keterangan maksimal 255 karakter.', 'jumlah' => 0];
            }

            $baris[$mahasiswaId] = [
                'status'     => $status,
                // keterangan hanya bermakna untuk izin/sakit/alpa
                'keterangan' => ($status !== 'hadir' && $keterangan !== '') ? $keterangan : null,
            ];
        }

        $this->db->transStart();

        foreach ($baris as $mahasiswaId => $isi) {
            $ada = $this->where(['pertemuan_id' => $pertemuanId, 'mahasiswa_id' => $mahasiswaId])->first();

            if ($ada !== null) {
                $this->update($ada['id'], $isi);
            } else {
                $this->insert($isi + ['pertemuan_id' => $pertemuanId, 'mahasiswa_id' => $mahasiswaId]);
            }
        }

        $this->db->transComplete();

        if (! $this->db->transStatus()) {
            return ['ok' => false, 'pesan' => 'Gagal menyimpan kehadiran.', 'jumlah' => 0];
        }

        return ['ok' => true, 'pesan' => count($baris) . ' catatan kehadiran disimpan.', 'jumlah' => count($baris)];
    }

    /** Kosongkan seluruh catatan kehadiran satu pertemuan. */
    public function kosongkanPertemuan(int $pertemuanId): int
    {
        $this->where('pertemuan_id', $pertemuanId)->delete();

        return $this->db->affectedRows();
    }

    /** Rekap per mahasiswa untuk satu mata kuliah (dari view v_rekap_matkul). */
    public function rekapMataKuliah(int $mataKuliahId): array
    {
        return $this->db->table('v_rekap_matkul')
            ->where('mata_kuliah_id', $mataKuliahId)
            ->orderBy('nim')
            ->get()->getResultArray();
    }

    /** Rekap per pertemuan untuk satu mata kuliah (dari view v_rekap_pertemuan). */
    public function rekapPertemuan(int $mataKuliahId): array
    {
        return $this->db->table('v_rekap_pertemuan')
            ->where('mata_kuliah_id', $mataKuliahId)
            ->orderBy('pertemuan_ke')
            ->get()->getResultArray();
    }

    /**
     * Matriks kehadiran: tiap peserta x tiap pertemuan.
     * Hasil: [mahasiswa_id => [pertemuan_id => status]]
     */
    public function matriks(int $mataKuliahId): array
    {
        $rows = $this->db->table('absensi a')
            ->select('a.mahasiswa_id, a.pertemuan_id, a.status')
            ->join('pertemuan t', 't.id = a.pertemuan_id')
            ->where('t.mata_kuliah_id', $mataKuliahId)
            ->get()->getResultArray();

        $peta = [];
        foreach ($rows as $r) {
            $peta[$r['mahasiswa_id']][$r['pertemuan_id']] = $r['status'];
        }

        return $peta;
    }
}
