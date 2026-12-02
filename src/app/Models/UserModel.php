<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Tabel `users` (dosen + mahasiswa, dibedakan kolom `role`).
 * Password otomatis di-hash (bcrypt) sebelum insert/update.
 */
class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = ['nomor_induk', 'nama', 'email', 'password', 'role'];

    protected $validationRules = [
        'nomor_induk' => 'required|max_length[20]|is_unique[users.nomor_induk,id,{id}]',
        'nama'        => 'required|max_length[100]',
        'email'       => 'permit_empty|valid_email|max_length[100]|is_unique[users.email,id,{id}]',
        'password'    => 'required|min_length[6]',
        'role'        => 'required|in_list[dosen,mahasiswa]',
    ];

    protected $validationMessages = [
        'nomor_induk' => [
            'required'  => 'NIP/NIM wajib diisi.',
            'is_unique' => 'NIP/NIM sudah terdaftar.',
        ],
        'nama'     => ['required' => 'Nama wajib diisi.'],
        'email'    => [
            'valid_email' => 'Format email tidak valid.',
            'is_unique'   => 'Email sudah dipakai.',
        ],
        'password' => [
            'required'   => 'Password wajib diisi.',
            'min_length' => 'Password minimal 6 karakter.',
        ],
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

    /** Dipakai AuthController nanti: cari akun berdasarkan NIP/NIM. */
    public function findByNomorInduk(string $nomorInduk): ?array
    {
        return $this->where('nomor_induk', $nomorInduk)->first();
    }

    /** Cek NIP/NIM + password. Mengembalikan data user (tanpa password) atau null. */
    public function attempt(string $nomorInduk, string $password): ?array
    {
        $user = $this->findByNomorInduk($nomorInduk);

        if ($user === null || ! password_verify($password, $user['password'])) {
            return null;
        }

        unset($user['password']);
        return $user;
    }
}