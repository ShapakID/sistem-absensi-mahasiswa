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
        'dosen_id' => 'required|is_natural_no_zero|is_not_unique[users.id]',
    ];

    /** Mata kuliah milik satu dosen, lengkap dengan jumlah peserta. */
    public function getByDosen(int $dosenId): array
    {
        return $this->select('mata_kuliah.*, COUNT(p.id) AS jumlah_peserta')
            ->join('peserta_kuliah p', 'p.mata_kuliah_id = mata_kuliah.id', 'left')
            ->where('mata_kuliah.dosen_id', $dosenId)
            ->groupBy('mata_kuliah.id')
            ->orderBy('mata_kuliah.kode')
            ->findAll();
    }

    /** Mata kuliah yang diikuti seorang mahasiswa. */
    public function getByMahasiswa(int $mahasiswaId): array
    {
        return $this->select('mata_kuliah.*, u.nama AS nama_dosen')
            ->join('peserta_kuliah p', 'p.mata_kuliah_id = mata_kuliah.id')
            ->join('users u', 'u.id = mata_kuliah.dosen_id')
            ->where('p.mahasiswa_id', $mahasiswaId)
            ->orderBy('mata_kuliah.kode')
            ->findAll();
    }

    /** Daftar mahasiswa peserta satu mata kuliah. */
    public function getPeserta(int $mataKuliahId): array
    {
        return $this->db->table('peserta_kuliah p')
            ->select('u.id, u.nomor_induk, u.nama')
            ->join('users u', 'u.id = p.mahasiswa_id')
            ->where('p.mata_kuliah_id', $mataKuliahId)
            ->orderBy('u.nomor_induk')
            ->get()->getResultArray();
    }

    /** Pastikan mata kuliah ini memang diampu dosen tersebut. */
    public function milikDosen(int $mataKuliahId, int $dosenId): bool
    {
        return $this->where(['id' => $mataKuliahId, 'dosen_id' => $dosenId])->countAllResults() > 0;
    }
}