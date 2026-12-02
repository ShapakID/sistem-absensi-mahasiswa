<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/** Alur 2: dosen mengelola data mahasiswa. */
class MahasiswaController extends DosenBaseController
{
    private function dataForm(): array
    {
        return [
            'nim'      => trim((string) $this->request->getPost('nim')),
            'nama'     => trim((string) $this->request->getPost('nama')),
            'email'    => $this->kosongJadiNull($this->request->getPost('email')),
            'prodi'    => $this->kosongJadiNull($this->request->getPost('prodi')),
            'angkatan' => $this->kosongJadiNull($this->request->getPost('angkatan')),
        ];
    }

    private function ambil(int $id): array
    {
        $mhs = model(MahasiswaModel::class)->find($id);

        if ($mhs === null) {
            throw PageNotFoundException::forPageNotFound('Mahasiswa tidak ditemukan.');
        }

        return $mhs;
    }

    /** GET /dosen/mahasiswa */
    public function index(): string
    {
        $q = trim((string) $this->request->getGet('q'));

        return $this->tampil('mahasiswa/index', [
            'daftar' => model(MahasiswaModel::class)->cari($q),
            'q'      => $q,
        ], 'mahasiswa');
    }

    /** POST /dosen/mahasiswa/simpan */
    public function simpan(): RedirectResponse
    {
        $model = model(MahasiswaModel::class);

        if (! $model->insert($this->dataForm())) {
            return $this->gagal('dosen/mahasiswa', $model->errors());
        }

        return redirect()->to('dosen/mahasiswa')->with('sukses', 'Mahasiswa berhasil ditambahkan.');
    }

    /** GET /dosen/mahasiswa/{id}/edit */
    public function edit(int $id): string
    {
        return $this->tampil('mahasiswa/form', ['mhs' => $this->ambil($id)], 'mahasiswa');
    }

    /** POST /dosen/mahasiswa/{id}/update */
    public function update(int $id): RedirectResponse
    {
        $this->ambil($id);
        $model = model(MahasiswaModel::class);

        // 'id' ikut dikirim agar {id} pada aturan is_unique terisi (data sendiri tidak dianggap duplikat).
        if (! $model->update($id, $this->dataForm() + ['id' => $id])) {
            return $this->gagal('dosen/mahasiswa/' . $id . '/edit', $model->errors());
        }

        return redirect()->to('dosen/mahasiswa')->with('sukses', 'Data mahasiswa diperbarui.');
    }

    /** POST /dosen/mahasiswa/{id}/hapus */
    public function hapus(int $id): RedirectResponse
    {
        $hasil = model(MahasiswaModel::class)->hapusAman($id);

        return redirect()->to('dosen/mahasiswa')->with($hasil['ok'] ? 'sukses' : 'error', $hasil['pesan']);
    }
}
