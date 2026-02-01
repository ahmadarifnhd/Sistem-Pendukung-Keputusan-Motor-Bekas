<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

$mobils = DB::table('mobils')->orderBy('nama')->get();

echo "=== DATA AKTUAL DI DATABASE ===\n\n";
echo sprintf("%-30s | %6s | %8s | %6s | %6s | %6s | %10s", "Nama", "C1", "C2", "C3", "C4", "C5", "C6") . "\n";
echo str_repeat("-", 90) . "\n";

foreach ($mobils as $m) {
    printf("%-30s | %6s | %8s | %6s | %6s | %6s | %-10s\n", 
        substr($m->nama, 0, 28),
        $m->c1,
        $m->c2,
        $m->c3,
        $m->c4,
        $m->c5,
        $m->c6
    );
}
