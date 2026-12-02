<?php

namespace App\Models;

use CodeIgniter\Model;

/** Mahasiswa yang terdaftar pada suatu mata kuliah (tabel tanpa timestamp). */
class PesertaKuliahModel extends Model
{
    protected $table         = 'peserta_kuliah';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['mata_kuliah_id', 'mahasiswa_id'];

    protected $validationRules = [
        'mata_kuliah_id' => 'required|is_natural_no_zero|is_not_unique[mata_kuliah.id]',
        'mahasiswa_id'   => 'required|is_natural_no_zero|is_not_unique[users.id]',
    ];

    public function terdaftar(int $mataKuliahId, int $mahasiswaId): bool
    {
        return $this->where(['mata_kuliah_id' => $mataKuliahId, 'mahasiswa_id' => $mahasiswaId])
            ->countAllResults() > 0;
    }

    /** Daftarkan mahasiswa; false jika sudah terdaftar. */
    public function daftarkan(int $mataKuliahId, int $mahasiswaId): bool
    {
        if ($this->terdaftar($mataKuliahId, $mahasiswaId)) {
            return false;
        }

        return (bool) $this->insert(['mata_kuliah_id' => $mataKuliahId, 'mahasiswa_id' => $mahasiswaId]);
    }

    public function keluarkan(int $mataKuliahId, int $mahasiswaId): bool
    {
        return (bool) $this->where(['mata_kuliah_id' => $mataKuliahId, 'mahasiswa_id' => $mahasiswaId])->delete();
    }
}