<?php

namespace App\Models;

/**
 * Akun ber-role `dosen` (sekaligus admin sistem).
 * Semua query otomatis dibatasi role = dosen.
 */
class DosenModel extends UserModel
{
    // `role` diisi otomatis oleh paksaRole(), jadi tidak divalidasi dari input.
    protected $validationRules = [
        'nomor_induk' => 'required|max_length[20]|is_unique[users.nomor_induk,id,{id}]',
        'nama'        => 'required|max_length[100]',
        'email'       => 'permit_empty|valid_email|max_length[100]|is_unique[users.email,id,{id}]',
        'password'    => 'required|min_length[6]',
    ];

    protected $beforeInsert = ['hashPassword', 'paksaRole'];

    protected function paksaRole(array $data): array
    {
        $data['data']['role'] = 'dosen';
        return $data;
    }

    public function semua(): array
    {
        return $this->where('role', 'dosen')->orderBy('nama')->findAll();
    }

    public function cari(int $id): ?array
    {
        return $this->where('role', 'dosen')->find($id);
    }
}