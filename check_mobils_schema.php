<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

echo "=== KOLOM DI TABEL MOBILS ===\n\n";
$columns = Schema::getColumnListing('mobils');
foreach ($columns as $col) {
    echo "  - " . $col . "\n";
}

echo "\n=== SAMPLE DATA (1 ROW) ===\n\n";
$sample = DB::table('mobils')->first();
if ($sample) {
    foreach ((array)$sample as $key => $value) {
        echo "  " . $key . ": " . $value . "\n";
    }
}
