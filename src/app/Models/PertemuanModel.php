<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Tabel `pertemuan` (sebelumnya `sesi_absensi`): sesi pertemuan per mata kuliah
 * yang dibuat dosen. Tidak ada status buka/tutup, dosen mengendalikan penuh.
 */
class PertemuanModel extends Model
{
    protected $table         = 'pertemuan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['mata_kuliah_id', 'pertemuan_ke', 'tanggal', 'materi'];

    protected $validationRules = [
        'mata_kuliah_id' => 'required|is_natural_no_zero|is_not_unique[mata_kuliah.id]',
        'pertemuan_ke'   => 'required|is_natural_no_zero|less_than_equal_to[16]',
        'tanggal'        => 'required|valid_date[Y-m-d]',
        'materi'         => 'permit_empty|max_length[150]',
    ];

    protected $validationMessages = [
        'pertemuan_ke' => [
            'required'           => 'Pertemuan ke- wajib diisi.',
            'less_than_equal_to' => 'Pertemuan maksimal ke-16.',
        ],
        'tanggal' => ['required' => 'Tanggal wajib diisi.', 'valid_date' => 'Tanggal tidak valid.'],
    ];

    /** Subquery penghitung status, dipakai ulang di beberapa query. */
    private const HITUNG = "
        (SELECT COUNT(*) FROM peserta_kuliah pk WHERE pk.mata_kuliah_id = pertemuan.mata_kuliah_id) AS jumlah_peserta,
        (SELECT COUNT(*) FROM absensi a WHERE a.pertemuan_id = pertemuan.id)                         AS jumlah_tercatat,
        (SELECT COUNT(*) FROM absensi a WHERE a.pertemuan_id = pertemuan.id AND a.status = 'hadir')  AS jumlah_hadir";

    /** Semua pertemuan satu mata kuliah (urut pertemuan ke-). */
    public function getByMataKuliah(int $mataKuliahId): array
    {
        return $this->select('pertemuan.*, ' . self::HITUNG, false)
            ->where('pertemuan.mata_kuliah_id', $mataKuliahId)
            ->orderBy('pertemuan.pertemuan_ke')
            ->findAll();
    }

    /** Pertemuan terbaru milik dosen (untuk dashboard). */
    public function getTerbaruByDosen(int $dosenId, int $batas = 8): array
    {
        return $this->select('pertemuan.*, mk.kode, mk.nama AS mk_nama, ' . self::HITUNG, false)
            ->join('mata_kuliah mk', 'mk.id = pertemuan.mata_kuliah_id')
            ->where('mk.dosen_id', $dosenId)
            ->orderBy('pertemuan.tanggal', 'DESC')
            ->orderBy('pertemuan.id', 'DESC')
            ->findAll($batas);
    }

    /** Ambil satu pertemuan HANYA jika mata kuliahnya diampu dosen tersebut. */
    public function getMilik(int $id, int $dosenId): ?array
    {
        return $this->select('pertemuan.*, mk.kode, mk.nama AS mk_nama, ' . self::HITUNG, false)
            ->join('mata_kuliah mk', 'mk.id = pertemuan.mata_kuliah_id')
            ->where('pertemuan.id', $id)
            ->where('mk.dosen_id', $dosenId)
            ->first();
    }

    /** Sudah ada pertemuan ke-N di mata kuliah ini? ($kecualiId dipakai saat edit) */
    public function sudahAda(int $mataKuliahId, int $pertemuanKe, ?int $kecualiId = null): bool
    {
        $builder = $this->where(['mata_kuliah_id' => $mataKuliahId, 'pertemuan_ke' => $pertemuanKe]);
        if ($kecualiId !== null) {
            $builder->where('id !=', $kecualiId);
        }

        return $builder->countAllResults() > 0;
    }

    /** Nomor pertemuan berikutnya untuk satu mata kuliah (maks 16). */
    public function pertemuanBerikutnya(int $mataKuliahId): int
    {
        $max = $this->selectMax('pertemuan_ke', 'maks')
            ->where('mata_kuliah_id', $mataKuliahId)
            ->first();

        return min(16, ((int) ($max['maks'] ?? 0)) + 1);
    }

    /** Jumlah pertemuan di seluruh mata kuliah milik dosen. */
    public function jumlahByDosen(int $dosenId): int
    {
        return $this->join('mata_kuliah mk', 'mk.id = pertemuan.mata_kuliah_id')
            ->where('mk.dosen_id', $dosenId)
            ->countAllResults();
    }
}
