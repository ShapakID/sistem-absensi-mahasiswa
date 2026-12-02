<?php

namespace App\Controllers;

use App\Models\AbsensiModel;
use App\Models\PertemuanModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/** Alur 5: dosen mencatat kehadiran (Hadir / Izin / Sakit / Alpa) per pertemuan. */
class PertemuanController extends DosenBaseController
{
    /** Ambil pertemuan HANYA jika mata kuliahnya diampu dosen yang login, selain itu 404. */
    private function milik(int $id): array
    {
        $pertemuan = model(PertemuanModel::class)->getMilik($id, $this->dosenId());

        if ($pertemuan === null) {
            throw PageNotFoundException::forPageNotFound('Pertemuan tidak ditemukan.');
        }

        return $pertemuan;
    }

    /** GET /dosen/pertemuan/{id} */
    public function absensi(int $id): string
    {
        $pertemuan = $this->milik($id);
        $absensi   = model(AbsensiModel::class);
        $peserta   = $absensi->getByPertemuan($id);

        return $this->tampil('pertemuan/absensi', [
            'pertemuan' => $pertemuan,
            'peserta'   => $peserta,
            'hitung'    => $absensi->hitungStatus($peserta),
        ], 'mata-kuliah');
    }

    /** POST /dosen/pertemuan/{id}/simpan : simpan kehadiran semua peserta sekaligus */
    public function simpan(int $id): RedirectResponse
    {
        $this->milik($id);

        $kehadiran = $this->request->getPost('kehadiran');
        $hasil     = model(AbsensiModel::class)->simpanBanyak($id, is_array($kehadiran) ? $kehadiran : []);

        return redirect()->to('dosen/pertemuan/' . $id)->with($hasil['ok'] ? 'sukses' : 'error', $hasil['pesan']);
    }

    /** POST /dosen/pertemuan/{id}/update : ubah tanggal & materi */
    public function update(int $id): RedirectResponse
    {
        $pertemuan = $this->milik($id);
        $model     = model(PertemuanModel::class);

        $data = [
            'mata_kuliah_id' => (int) $pertemuan['mata_kuliah_id'],
            'pertemuan_ke'   => (int) $pertemuan['pertemuan_ke'],
            'tanggal'        => (string) $this->request->getPost('tanggal'),
            'materi'         => $this->kosongJadiNull($this->request->getPost('materi')),
        ];

        if (! $model->update($id, $data)) {
            return $this->gagal('dosen/pertemuan/' . $id, $model->errors());
        }

        return redirect()->to('dosen/pertemuan/' . $id)->with('sukses', 'Data pertemuan diperbarui.');
    }

    /** POST /dosen/pertemuan/{id}/hapus (catatan kehadiran ikut terhapus) */
    public function hapus(int $id): RedirectResponse
    {
        $pertemuan = $this->milik($id);
        model(PertemuanModel::class)->delete($id);

        return redirect()->to('dosen/mata-kuliah/' . (int) $pertemuan['mata_kuliah_id'])
            ->with('sukses', 'Pertemuan dihapus.');
    }
}
