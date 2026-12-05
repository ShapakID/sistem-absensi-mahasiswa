<?php

// Vercel entry point at the repository root.
// Forwards all requests to the CodeIgniter 4 front controller in src/.
// This file exists so the project works even when the Vercel
// Root Directory is left empty (repository root).

// Serve static assets from src/public/ directly, so /assets/*
// requests do not go through CodeIgniter routing.
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
if (str_starts_with($uri, '/assets/')) {
    $asset = __DIR__ . '/../src/public' . $uri;
    $real  = realpath($asset);
    $base  = realpath(__DIR__ . '/../src/public/assets');
    if ($real !== false && $base !== false && str_starts_with($real, $base) && is_file($real)) {
        $mime = [
            'css'  => 'text/css',
            'js'   => 'application/javascript',
            'png'  => 'image/png',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif'  => 'image/gif',
            'svg'  => 'image/svg+xml',
            'ico'  => 'image/x-icon',
            'woff' => 'font/woff',
            'woff2' => 'font/woff2',
        ][strtolower(pathinfo($real, PATHINFO_EXTENSION))] ?? 'application/octet-stream';
        header('Content-Type: ' . $mime);
        header('Cache-Control: public, max-age=86400');
        readfile($real);
        exit;
    }
}

require __DIR__ . '/../src/public/index.php';
