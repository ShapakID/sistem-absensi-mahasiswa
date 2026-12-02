<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Tabel `dosen` : satu-satunya akun yang bisa login (sekaligus admin).
 * Password otomatis di-hash (bcrypt) sebelum insert/update.
 */
class DosenModel extends Model
{
    protected $table         = 'dosen';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['nip', 'nama', 'email', 'password'];

    protected $validationRules = [
        'nip'      => 'required|max_length[20]|is_unique[dosen.nip,id,{id}]',
        'nama'     => 'required|max_length[100]',
        'email'    => 'permit_empty|valid_email|max_length[100]|is_unique[dosen.email,id,{id}]',
        'password' => 'required|min_length[6]',
        'id'       => 'permit_empty|is_natural_no_zero',
    ];

    protected $validationMessages = [
        'nip'      => ['required' => 'NIP wajib diisi.', 'is_unique' => 'NIP sudah terdaftar.'],
        'nama'     => ['required' => 'Nama wajib diisi.'],
        'email'    => ['valid_email' => 'Format email tidak valid.', 'is_unique' => 'Email sudah dipakai.'],
        'password' => ['required' => 'Password wajib diisi.', 'min_length' => 'Password minimal 6 karakter.'],
    ];

    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data): array
    {
        if (! isset($data['data']['password'])) {
            return $data;
        }

        // Kosong saat update = tidak mengganti password.
        if ($data['data']['password'] === '') {
            unset($data['data']['password']);
            return $data;
        }

        // Sudah berupa hash? jangan di-hash dua kali.
        if (password_get_info($data['data']['password'])['algo'] === null) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }

        return $data;
    }

    /** Cek NIP + password. Mengembalikan data dosen (tanpa password) atau null. */
    public function attempt(string $nip, string $password): ?array
    {
        $dosen = $this->where('nip', $nip)->first();

        if ($dosen === null || ! password_verify($password, $dosen['password'])) {
            return null;
        }

        unset($dosen['password']);
        return $dosen;
    }
}
