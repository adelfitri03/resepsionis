<?php

$storagePath = '/tmp/storage';

// Vercel filesystem read-only, jadi storage Laravel dipindah ke /tmp saat runtime
foreach (['framework/views', 'framework/cache/data', 'framework/sessions', 'logs'] as $dir) {
    $full = $storagePath . '/' . $dir;
    if (!is_dir($full)) {
        mkdir($full, 0775, true);
    }
}

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->useStoragePath($storagePath);

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$request = Illuminate\Http\Request::capture();
$response = $kernel->handle($request);
$response->send();

$kernel->terminate($request, $response);