<?php

// Forward Vercel requests to the CodeIgniter 4 front controller.
// Root Directory di Vercel di-set ke "src", sehingga file ini
// berada di src/api/index.php dan meneruskan ke src/public/index.php.

// Serve static assets from src/public/ directly so /assets/* and /favicon.ico
// do not fall through to CodeIgniter routing.
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
if (str_starts_with($uri, '/assets/') || $uri === '/favicon.ico') {
    $publicDir = realpath(__DIR__ . '/../public');
    $real      = realpath(__DIR__ . '/../public' . $uri);
    if ($real !== false && $publicDir !== false && str_starts_with($real, $publicDir) && is_file($real)) {
        $mime = [
            'css'   => 'text/css; charset=UTF-8',
            'js'    => 'application/javascript; charset=UTF-8',
            'png'   => 'image/png',
            'jpg'   => 'image/jpeg',
            'jpeg'  => 'image/jpeg',
            'gif'   => 'image/gif',
            'svg'   => 'image/svg+xml',
            'ico'   => 'image/x-icon',
            'woff'  => 'font/woff',
            'woff2' => 'font/woff2',
        ][strtolower(pathinfo($real, PATHINFO_EXTENSION))] ?? 'application/octet-stream';
        header('Content-Type: ' . $mime);
        header('Cache-Control: public, max-age=86400');
        readfile($real);
        exit;
    }
}

require __DIR__ . '/../public/index.php';
