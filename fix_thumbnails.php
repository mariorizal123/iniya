<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$films = \App\Models\Film::select('id_film', 'thumbnail', 'judul')->latest('id_film')->take(10)->get();
echo json_encode($films->toArray(), JSON_PRETTY_PRINT);
