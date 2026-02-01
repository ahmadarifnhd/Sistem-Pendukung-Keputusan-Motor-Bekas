<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "=== STRUKTUR TABEL MOBILS ===\n";
$columns = Schema::getColumnListing('mobils');
foreach ($columns as $col) {
    echo "- $col\n";
}

echo "\n=== DATA MOBILS (1 ROW) ===\n";
$row = DB::table('mobils')->limit(1)->first();
if ($row) {
    echo json_encode($row, JSON_PRETTY_PRINT) . "\n";
} else {
    echo "Tabel kosong atau tidak ditemukan\n";
}
?>
