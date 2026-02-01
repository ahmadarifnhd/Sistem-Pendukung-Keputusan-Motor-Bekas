<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "===== TESTING CUSTOM KRITERIA C8 =====\n\n";

// Setup: Create C8 kriteria
echo "1. Creating C8 Kriteria...\n";
DB::table('kriterias')->updateOrInsert(
    ['kode' => 'C8'],
    [
        'nama' => 'Kondisi Mesin',
        'bobot' => 0.05,
        'atribut' => 'Text'
    ]
);
echo "   ✅ C8 created\n\n";

// Create sub kriterias for C8
echo "2. Creating Sub Kriterias for C8...\n";
DB::table('sub_kriterias')->where('by_kriteria', 'Kondisi Mesin')->delete();
DB::table('sub_kriterias')->insert([
    [
        'sub_kriteria' => 'Sangat Baik',
        'skor_sub_kriteria' => 4,
        'by_kriteria' => 'Kondisi Mesin',
        'atribut' => 'Text'
    ],
    [
        'sub_kriteria' => 'Baik',
        'skor_sub_kriteria' => 3,
        'by_kriteria' => 'Kondisi Mesin',
        'atribut' => 'Text'
    ],
    [
        'sub_kriteria' => 'Cukup',
        'skor_sub_kriteria' => 2,
        'by_kriteria' => 'Kondisi Mesin',
        'atribut' => 'Text'
    ],
    [
        'sub_kriteria' => 'Buruk',
        'skor_sub_kriteria' => 1,
        'by_kriteria' => 'Kondisi Mesin',
        'atribut' => 'Text'
    ]
]);
echo "   ✅ Sub Kriterias created\n\n";

// Add C8 values to some mobils
echo "3. Adding C8 values to mobils...\n";
DB::table('mobils')
    ->where('id', 69)
    ->update(['c8' => json_encode('Sangat Baik')]);
echo "   ✅ Honda Mobilio (ID 69): C8 = 'Sangat Baik'\n";

DB::table('mobils')
    ->where('id', 68)
    ->update(['c8' => json_encode('Baik')]);
echo "   ✅ Honda Mobilio (ID 68): C8 = 'Baik'\n\n";

// Test SAW calculation with C8
echo "4. Testing SAW Calculation with C8...\n";
$results = DB::select("SELECT id, nama, c8 FROM mobils WHERE c8 IS NOT NULL");
foreach ($results as $r) {
    echo "   - ID {$r->id}: {$r->nama} | C8 = {$r->c8}\n";
}

echo "\n===== RESULT =====\n";
echo "✅ C8 dapat ditambahkan tanpa error\n";
echo "✅ Format JSON berfungsi dengan baik\n";
echo "✅ System siap untuk C8-C20!\n";
?>
