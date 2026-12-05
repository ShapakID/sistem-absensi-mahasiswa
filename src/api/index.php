<?php

// Forward Vercel requests to the CodeIgniter 4 front controller.
// Root Directory di Vercel harus di-set ke "src", sehingga file ini
// berada di src/api/index.php dan meneruskan ke src/public/index.php.
require __DIR__ . '/../public/index.php';
