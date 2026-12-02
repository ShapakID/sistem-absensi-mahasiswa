<?php

namespace App\Controllers;

use App\Models\MataKuliahModel;
use App\Models\PertemuanModel;

/** Dashboard dosen. */
class DosenController extends DosenBaseController
{
    /** GET /dosen/dashboard */
    public function dashboard(): string
    {
        $id = $this->dosenId();
        $mk = model(MataKuliahModel::class);

        return $this->tampil('dosen/dashboard', [
            'stat' => [
                'mata_kuliah' => $mk->jumlahByDosen($id),
                'mahasiswa'   => $mk->jumlahMahasiswaByDosen($id),
                'pertemuan'   => model(PertemuanModel::class)->jumlahByDosen($id),
            ],
            'mataKuliah' => $mk->getByDosen($id),
            'pertemuan'  => model(PertemuanModel::class)->getTerbaruByDosen($id),
        ], 'dashboard');
    }
}
