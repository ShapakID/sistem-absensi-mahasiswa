<?php

namespace App\Controllers;

use App\Models\MataKuliahModel;
use App\Models\PertemuanModel;
use App\Models\PesertaKuliahModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/** Alur 3 & 4: mata kuliah, peserta, dan pembuatan pertemuan. */
class MataKuliahController extends DosenBaseController
{
    /** Ambil mata kuliah HANYA jika diampu dosen yang login, selain itu 404. */
    private function milik(int $id): array
    {
        $mk = model(MataKuliahModel::class)->getMilik($id, $this->dosenId());

        if ($mk === null) {
            throw PageNotFoundException::forPageNotFound('Mata kuliah tidak ditemukan.');
        }

        return $mk;
    }

    private function dataForm(): array
    {
        return [
            'kode'     => strtoupper(trim((string) $this->request->getPost('kode'))),
            'nama'     => trim((string) $this->request->getPost('nama')),
            'sks'      => (int) $this->request->getPost('sks'),
            'dosen_id' => $this->dosenId(),
        ];
    }

    /** GET /dosen/mata-kuliah */
    public function index(): string
    {
        return $this->tampil('mata_kuliah/index', [
            'mataKuliah' => model(MataKuliahModel::class)->getByDosen($this->dosenId()),
        ], 'mata-kuliah');
    }

    /** POST /dosen/mata-kuliah/simpan */
    public function simpan(): RedirectResponse
    {
        $model = model(MataKuliahModel::class);

        if (! $model->insert($this->dataForm())) {
            return $this->gagal('dosen/mata-kuliah', $model->errors());
        }

        return redirect()->to('dosen/mata-kuliah/' . $model->getInsertID())
            ->with('sukses', 'Mata kuliah ditambahkan. Silakan tambah peserta dan buat pertemuan.');
    }

    /** GET /dosen/mata-kuliah/{id} : peserta + pertemuan */
    public function detail(int $id): string
    {
        $mk = $this->milik($id);

        return $this->tampil('mata_kuliah/detail', [
            'mk'             => $mk,
            'peserta'        => model(MataKuliahModel::class)->getPeserta($id),
            'belumTerdaftar' => model(MataKuliahModel::class)->getBelumTerdaftar($id),
            'pertemuan'      => model(PertemuanModel::class)->getByMataKuliah($id),
            'berikutnya'     => model(PertemuanModel::class)->pertemuanBerikutnya($id),
        ], 'mata-kuliah');
    }

    /** GET /dosen/mata-kuliah/{id}/edit */
    public function edit(int $id): string
    {
        return $this->tampil('mata_kuliah/form', ['mk' => $this->milik($id)], 'mata-kuliah');
    }

    /** POST /dosen/mata-kuliah/{id}/update */
    public function update(int $id): RedirectResponse
    {
        $this->milik($id);
        $model = model(MataKuliahModel::class);

        if (! $model->update($id, $this->dataForm() + ['id' => $id])) {
            return $this->gagal('dosen/mata-kuliah/' . $id . '/edit', $model->errors());
        }

        return redirect()->to('dosen/mata-kuliah/' . $id)->with('sukses', 'Mata kuliah diperbarui.');
    }

    /** POST /dosen/mata-kuliah/{id}/hapus (peserta, pertemuan, absensi ikut terhapus) */
    public function hapus(int $id): RedirectResponse
    {
        $this->milik($id);
        model(MataKuliahModel::class)->delete($id);

        return redirect()->to('dosen/mata-kuliah')->with('sukses', 'Mata kuliah dihapus.');
    }

    /** POST /dosen/mata-kuliah/{id}/peserta/tambah */
    public function tambahPeserta(int $id): RedirectResponse
    {
        $this->milik($id);

        $ids = $this->request->getPost('mahasiswa_id');
        if (! is_array($ids) || $ids === []) {
            return redirect()->to('dosen/mata-kuliah/' . $id)->with('error', 'Centang minimal satu mahasiswa.');
        }

        $jumlah = model(PesertaKuliahModel::class)->daftarkanBanyak($id, $ids);

        return redirect()->to('dosen/mata-kuliah/' . $id)->with('sukses', $jumlah . ' peserta ditambahkan.');
    }

    /** POST /dosen/mata-kuliah/{id}/peserta/{mahasiswaId}/keluarkan */
    public function keluarkanPeserta(int $id, int $mahasiswaId): RedirectResponse
    {
        $this->milik($id);
        model(PesertaKuliahModel::class)->keluarkan($id, $mahasiswaId);

        return redirect()->to('dosen/mata-kuliah/' . $id)->with('sukses', 'Peserta dikeluarkan dari mata kuliah.');
    }

    /** POST /dosen/mata-kuliah/{id}/pertemuan/buat */
    public function buatPertemuan(int $id): RedirectResponse
    {
        $this->milik($id);
        $model = model(PertemuanModel::class);
        $url   = 'dosen/mata-kuliah/' . $id;

        $data = [
            'mata_kuliah_id' => $id,
            'pertemuan_ke'   => (int) $this->request->getPost('pertemuan_ke'),
            'tanggal'        => (string) $this->request->getPost('tanggal'),
            'materi'         => $this->kosongJadiNull($this->request->getPost('materi')),
        ];

        if ($model->sudahAda($id, $data['pertemuan_ke'])) {
            return $this->gagal($url, ['Pertemuan ke-' . $data['pertemuan_ke'] . ' untuk mata kuliah ini sudah ada.']);
        }

        if (! $model->insert($data)) {
            return $this->gagal($url, $model->errors());
        }

        // Langsung ke halaman pencatatan kehadiran pertemuan yang baru dibuat.
        return redirect()->to('dosen/pertemuan/' . $model->getInsertID())
            ->with('sukses', 'Pertemuan ke-' . $data['pertemuan_ke'] . ' dibuat. Silakan catat kehadiran.');
    }
}
