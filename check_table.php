<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "=== STRUKTUR TABEL SUB_KRITERIAS ===\n";
$columns = Schema::getColumnListing('sub_kriterias');
foreach ($columns as $col) {
    echo "- $col\n";
}

echo "\n=== DATA SUB_KRITERIAS (SEMUA) ===\n";
$data = DB::table('sub_kriterias')->get();
foreach ($data as $row) {
    echo json_encode($row, JSON_PRETTY_PRINT) . "\n";
}
?>
