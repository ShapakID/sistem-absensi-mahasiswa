<?php

namespace App\Controllers;

use App\Models\AbsensiModel;
use App\Models\MataKuliahModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Alur 6: laporan rekap kehadiran per mata kuliah dan per pertemuan. */
class LaporanController extends DosenBaseController
{
    /** GET /dosen/laporan */
    public function index(): string
    {
        return $this->tampil('laporan/index', [
            'mataKuliah' => model(MataKuliahModel::class)->getByDosen($this->dosenId()),
        ], 'laporan');
    }

    /** GET /dosen/laporan/{mata_kuliah_id} */
    public function matkul(int $id): string
    {
        $mk = model(MataKuliahModel::class)->getMilik($id, $this->dosenId());

        if ($mk === null) {
            throw PageNotFoundException::forPageNotFound('Mata kuliah tidak ditemukan.');
        }

        $absensi = model(AbsensiModel::class);

        return $this->tampil('laporan/matkul', [
            'mk'             => $mk,
            'rekap'          => $absensi->rekapMataKuliah($id),
            'rekapPertemuan' => $absensi->rekapPertemuan($id),
            'matriks'        => $absensi->matriks($id),
        ], 'laporan');
    }
}
