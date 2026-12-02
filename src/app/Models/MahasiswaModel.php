<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Tabel `mahasiswa` : data master mahasiswa yang dikelola dosen.
 * Mahasiswa TIDAK punya akun login.
 */
class MahasiswaModel extends Model
{
    protected $table         = 'mahasiswa';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['nim', 'nama', 'email', 'prodi', 'angkatan'];

    protected $validationRules = [
        'nim'      => 'required|max_length[20]|is_unique[mahasiswa.nim,id,{id}]',
        'nama'     => 'required|max_length[100]',
        'email'    => 'permit_empty|valid_email|max_length[100]|is_unique[mahasiswa.email,id,{id}]',
        'prodi'    => 'permit_empty|max_length[100]',
        'angkatan' => 'permit_empty|exact_length[4]|is_natural_no_zero',
        'id'       => 'permit_empty|is_natural_no_zero',
    ];

    protected $validationMessages = [
        'nim'      => ['required' => 'NIM wajib diisi.', 'is_unique' => 'NIM sudah terdaftar.'],
        'nama'     => ['required' => 'Nama wajib diisi.'],
        'email'    => ['valid_email' => 'Format email tidak valid.', 'is_unique' => 'Email sudah dipakai.'],
        'angkatan' => ['exact_length' => 'Angkatan harus 4 digit (contoh 2023).', 'is_natural_no_zero' => 'Angkatan harus berupa angka.'],
    ];

    /**
     * Daftar mahasiswa (opsional dicari berdasarkan NIM / nama),
     * lengkap dengan jumlah mata kuliah yang diikuti.
     */
    public function cari(?string $kata = null): array
    {
        $builder = $this->select(
            'mahasiswa.*,
             (SELECT COUNT(*) FROM peserta_kuliah p WHERE p.mahasiswa_id = mahasiswa.id) AS jumlah_mk',
            false
        );

        $kata = trim((string) $kata);
        if ($kata !== '') {
            $builder->groupStart()
                ->like('mahasiswa.nim', $kata)
                ->orLike('mahasiswa.nama', $kata)
                ->groupEnd();
        }

        return $builder->orderBy('mahasiswa.nim')->findAll();
    }

    public function jumlah(): int
    {
        return $this->countAllResults();
    }

    /** Apakah mahasiswa ini sudah punya catatan absensi? (tidak boleh dihapus jika ya) */
    public function punyaAbsensi(int $id): bool
    {
        return $this->db->table('absensi')->where('mahasiswa_id', $id)->countAllResults() > 0;
    }

    /**
     * Hapus mahasiswa. Ditolak jika sudah punya riwayat absensi,
     * agar laporan tidak hilang tanpa sengaja.
     * Mengembalikan ['ok' => bool, 'pesan' => string].
     */
    public function hapusAman(int $id): array
    {
        if ($this->find($id) === null) {
            return ['ok' => false, 'pesan' => 'Mahasiswa tidak ditemukan.'];
        }
        if ($this->punyaAbsensi($id)) {
            return ['ok' => false, 'pesan' => 'Mahasiswa sudah memiliki riwayat absensi sehingga tidak dapat dihapus. Keluarkan dari mata kuliah jika perlu.'];
        }

        return $this->delete($id)
            ? ['ok' => true, 'pesan' => 'Mahasiswa dihapus.']
            : ['ok' => false, 'pesan' => 'Gagal menghapus mahasiswa.'];
    }
}
