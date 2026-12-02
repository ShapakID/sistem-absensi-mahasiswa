<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// SEMENTARA: pratinjau tampilan dengan data contoh (hapus nanti).
if (ENVIRONMENT !== 'production') {
    $routes->group('preview', static function ($routes) {
        $routes->get('login', 'Preview::login');
        $routes->get('dosen', 'Preview::dosen');
        $routes->get('mahasiswa', 'Preview::mahasiswa');
    });
}