<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// --- Autentikasi -----------------------------------------------------
$routes->get('/', 'AuthController::index');
$routes->get('login', 'AuthController::index');
$routes->post('login', 'AuthController::login');
$routes->get('logout', 'AuthController::logout');

// --- Area dosen (satu-satunya pengguna sistem) -----------------------
$routes->group('dosen', ['filter' => 'auth'], static function ($routes) {
    // Dashboard
    $routes->get('dashboard', 'DosenController::dashboard');

    // 2. Kelola data mahasiswa
    $routes->get('mahasiswa', 'MahasiswaController::index');
    $routes->post('mahasiswa/simpan', 'MahasiswaController::simpan');
    $routes->get('mahasiswa/(:num)/edit', 'MahasiswaController::edit/$1');
    $routes->post('mahasiswa/(:num)/update', 'MahasiswaController::update/$1');
    $routes->post('mahasiswa/(:num)/hapus', 'MahasiswaController::hapus/$1');

    // 3. Kelola mata kuliah (+ peserta)  &  4. Buat pertemuan
    $routes->get('mata-kuliah', 'MataKuliahController::index');
    $routes->post('mata-kuliah/simpan', 'MataKuliahController::simpan');
    $routes->get('mata-kuliah/(:num)', 'MataKuliahController::detail/$1');
    $routes->get('mata-kuliah/(:num)/edit', 'MataKuliahController::edit/$1');
    $routes->post('mata-kuliah/(:num)/update', 'MataKuliahController::update/$1');
    $routes->post('mata-kuliah/(:num)/hapus', 'MataKuliahController::hapus/$1');
    $routes->post('mata-kuliah/(:num)/peserta/tambah', 'MataKuliahController::tambahPeserta/$1');
    $routes->post('mata-kuliah/(:num)/peserta/(:num)/keluarkan', 'MataKuliahController::keluarkanPeserta/$1/$2');
    $routes->post('mata-kuliah/(:num)/pertemuan/buat', 'MataKuliahController::buatPertemuan/$1');

    // 5. Catat kehadiran
    $routes->get('pertemuan/(:num)', 'PertemuanController::absensi/$1');
    $routes->post('pertemuan/(:num)/simpan', 'PertemuanController::simpan/$1');
    $routes->post('pertemuan/(:num)/update', 'PertemuanController::update/$1');
    $routes->post('pertemuan/(:num)/hapus', 'PertemuanController::hapus/$1');

    // 6. Laporan
    $routes->get('laporan', 'LaporanController::index');
    $routes->get('laporan/(:num)', 'LaporanController::matkul/$1');
});
