<?php
// Najdenie vsetkych fotok v adresari, kde lezi tento skript
$files = glob(__DIR__ . '/*.{jpg,JPG,jpeg,JPEG,png,PNG}', GLOB_BRACE);
if (!$files) {
    http_response_code(404);
    exit('No images');
}

// Zotriedenie podla mena suboru (01.jpg, 02.jpg, ...)
sort($files);

// Fotka sa meni kazdu minutu, po poslednej zacni od zaciatku
$i = floor(time() / 120) % count($files);
$f = $files[$i];

// Spravne hlavicky: typ obrazka + zakaz cache
header('Content-Type: ' . (strtolower(pathinfo($f, PATHINFO_EXTENSION)) === 'png' ? 'image/png' : 'image/jpeg'));
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

readfile($f);
