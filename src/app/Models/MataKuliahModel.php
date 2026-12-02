<?php

namespace App\Models;

use CodeIgniter\Model;

class MataKuliahModel extends Model
{
    protected $table         = 'mata_kuliah';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['kode', 'nama', 'sks', 'dosen_id'];

    protected $validationRules = [
        'kode'     => 'required|max_length[10]|is_unique[mata_kuliah.kode,id,{id}]',
        'nama'     => 'required|max_length[100]',
        'sks'      => 'required|is_natural_no_zero|less_than_equal_to[6]',
        'dosen_id' => 'required|is_natural_no_zero|is_not_unique[dosen.id]',
        'id'       => 'permit_empty|is_natural_no_zero',
    ];

    protected $validationMessages = [
        'kode' => ['required' => 'Kode mata kuliah wajib diisi.', 'is_unique' => 'Kode mata kuliah sudah dipakai.'],
        'nama' => ['required' => 'Nama mata kuliah wajib diisi.'],
        'sks'  => ['less_than_equal_to' => 'SKS maksimal 6.'],
    ];

    /** Mata kuliah milik satu dosen, lengkap dengan jumlah peserta & pertemuan. */
    public function getByDosen(int $dosenId): array
    {
        return $this->select(
            'mata_kuliah.*,
             (SELECT COUNT(*) FROM peserta_kuliah p WHERE p.mata_kuliah_id = mata_kuliah.id) AS jumlah_peserta,
             (SELECT COUNT(*) FROM pertemuan t WHERE t.mata_kuliah_id = mata_kuliah.id)       AS jumlah_pertemuan',
            false
        )
            ->where('mata_kuliah.dosen_id', $dosenId)
            ->orderBy('mata_kuliah.kode')
            ->findAll();
    }

    /** Ambil satu mata kuliah HANYA jika diampu dosen tersebut; null jika bukan. */
    public function getMilik(int $mataKuliahId, int $dosenId): ?array
    {
        return $this->where(['id' => $mataKuliahId, 'dosen_id' => $dosenId])->first();
    }

    /** Pastikan mata kuliah ini memang diampu dosen tersebut. */
    public function milikDosen(int $mataKuliahId, int $dosenId): bool
    {
        return $this->where(['id' => $mataKuliahId, 'dosen_id' => $dosenId])->countAllResults() > 0;
    }

    /** Daftar mahasiswa peserta satu mata kuliah. */
    public function getPeserta(int $mataKuliahId): array
    {
        return $this->db->table('peserta_kuliah p')
            ->select('m.id, m.nim, m.nama, m.prodi, m.angkatan')
            ->join('mahasiswa m', 'm.id = p.mahasiswa_id')
            ->where('p.mata_kuliah_id', $mataKuliahId)
            ->orderBy('m.nim')
            ->get()->getResultArray();
    }

    /** Mahasiswa yang BELUM terdaftar di mata kuliah ini (untuk pilihan "tambah peserta"). */
    public function getBelumTerdaftar(int $mataKuliahId): array
    {
        return $this->db->table('mahasiswa m')
            ->select('m.id, m.nim, m.nama')
            ->where('m.id NOT IN (SELECT mahasiswa_id FROM peserta_kuliah WHERE mata_kuliah_id = ' . (int) $mataKuliahId . ')', null, false)
            ->orderBy('m.nim')
            ->get()->getResultArray();
    }

    public function jumlahByDosen(int $dosenId): int
    {
        return $this->where('dosen_id', $dosenId)->countAllResults();
    }

    /** Jumlah mahasiswa berbeda yang mengikuti mata kuliah milik dosen. */
    public function jumlahMahasiswaByDosen(int $dosenId): int
    {
        $row = $this->db->table('peserta_kuliah p')
            ->select('COUNT(DISTINCT p.mahasiswa_id) AS n')
            ->join('mata_kuliah mk', 'mk.id = p.mata_kuliah_id')
            ->where('mk.dosen_id', $dosenId)
            ->get()->getRowArray();

        return (int) ($row['n'] ?? 0);
    }
}
