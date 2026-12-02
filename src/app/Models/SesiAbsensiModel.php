<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Pertemuan yang dibuka dosen (pengganti "JadwalModel" pada rancangan awal,
 * karena di database tabelnya bernama `sesi_absensi`).
 */
class SesiAbsensiModel extends Model
{
    protected $table         = 'sesi_absensi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'mata_kuliah_id', 'pertemuan_ke', 'tanggal',
        'jam_mulai', 'jam_selesai', 'materi', 'status',
    ];

    protected $validationRules = [
        'mata_kuliah_id' => 'required|is_natural_no_zero|is_not_unique[mata_kuliah.id]',
        'pertemuan_ke'   => 'required|is_natural_no_zero|less_than_equal_to[32]',
        'tanggal'        => 'required|valid_date[Y-m-d]',
        'jam_mulai'      => 'required|regex_match[/^\d{2}:\d{2}(:\d{2})?$/]',
        'jam_selesai'    => 'required|regex_match[/^\d{2}:\d{2}(:\d{2})?$/]',
        'materi'         => 'permit_empty|max_length[150]',
        'status'         => 'permit_empty|in_list[dibuka,ditutup]',
    ];

    protected $validationMessages = [
        'tanggal' => ['valid_date' => 'Tanggal tidak valid.'],
    ];

    /** Semua sesi milik dosen + jumlah peserta & yang sudah hadir. */
    public function getByDosen(int $dosenId, ?string $status = null): array
    {
        $builder = $this->select(
            "sesi_absensi.*, mk.kode, mk.nama AS mk_nama,
             (SELECT COUNT(*) FROM peserta_kuliah p
               WHERE p.mata_kuliah_id = sesi_absensi.mata_kuliah_id) AS jumlah_peserta,
             (SELECT COUNT(*) FROM absensi a
               WHERE a.sesi_id = sesi_absensi.id AND a.status = 'hadir') AS jumlah_hadir",
            false
        )
            ->join('mata_kuliah mk', 'mk.id = sesi_absensi.mata_kuliah_id')
            ->where('mk.dosen_id', $dosenId);

        if ($status !== null) {
            $builder->where('sesi_absensi.status', $status);
        }

        return $builder->orderBy('sesi_absensi.tanggal', 'DESC')
            ->orderBy('sesi_absensi.jam_mulai', 'DESC')
            ->findAll();
    }

    /**
     * Sesi berstatus "dibuka" pada mata kuliah yang diikuti mahasiswa,
     * dengan penanda apakah ia sudah absen.
     */
    public function getDibukaUntukMahasiswa(int $mahasiswaId): array
    {
        $rows = $this->select(
            'sesi_absensi.*, mk.kode, mk.nama AS mk_nama, a.status AS status_absen',
        )
            ->join('mata_kuliah mk', 'mk.id = sesi_absensi.mata_kuliah_id')
            ->join('peserta_kuliah p', 'p.mata_kuliah_id = mk.id AND p.mahasiswa_id = ' . (int) $mahasiswaId)
            ->join('absensi a', 'a.sesi_id = sesi_absensi.id AND a.mahasiswa_id = ' . (int) $mahasiswaId, 'left')
            ->where('sesi_absensi.status', 'dibuka')
            ->orderBy('sesi_absensi.tanggal')
            ->findAll();

        foreach ($rows as &$r) {
            $r['sudah_absen'] = $r['status_absen'] !== null;
        }

        return $rows;
    }

    public function jumlahDibukaByDosen(int $dosenId): int
    {
        return $this->join('mata_kuliah mk', 'mk.id = sesi_absensi.mata_kuliah_id')
            ->where(['mk.dosen_id' => $dosenId, 'sesi_absensi.status' => 'dibuka'])
            ->countAllResults();
    }

    /** Nomor pertemuan berikutnya untuk satu mata kuliah. */
    public function pertemuanBerikutnya(int $mataKuliahId): int
    {
        $max = $this->selectMax('pertemuan_ke', 'maks')
            ->where('mata_kuliah_id', $mataKuliahId)
            ->first();

        return ((int) ($max['maks'] ?? 0)) + 1;
    }

    public function buka(int $id): bool
    {
        return $this->update($id, ['status' => 'dibuka']);
    }

    public function tutup(int $id): bool
    {
        return $this->update($id, ['status' => 'ditutup']);
    }

    public function isDibuka(int $id): bool
    {
        return $this->where(['id' => $id, 'status' => 'dibuka'])->countAllResults() > 0;
    }
}