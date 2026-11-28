<?php
$files = glob(__DIR__ . '/*.{jpg,JPG,jpeg,JPEG,png,PNG}', GLOB_BRACE);
if (!$files) { http_response_code(404); exit('No images'); }
$f = $files[array_rand($files)];
header('Content-Type: ' . (strtolower(pathinfo($f, PATHINFO_EXTENSION)) === 'png' ? 'image/png' : 'image/jpeg'));
readfile($f);
