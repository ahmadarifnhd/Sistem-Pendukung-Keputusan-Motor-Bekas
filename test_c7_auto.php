<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "\n=== TEST: Add C7 & Verify Auto Display ===\n\n";

// Step 1: Add Kriteria C7
echo "Step 1: Adding Kriteria C7...\n";
$c7_id = DB::table('kriterias')->insertGetId([
    'kode' => 'C7',
    'nama' => 'Efisiensi Bahan Bakar',
    'bobot' => 0.08,
    'atribut' => 'Benefit',
    'created_at' => now(),
    'updated_at' => now(),
]);
echo "✓ Kriteria C7 added (ID: $c7_id)\n\n";

// Step 2: Add Sub Kriterias for C7
echo "Step 2: Adding Sub Kriterias for C7...\n";
$subKriterias = [
    ['sub_kriteria' => '> 16 km/l', 'skor_sub_kriteria' => '5', 'by_kriteria' => 'Efisiensi Bahan Bakar', 'atribut' => 'Numeric'],
    ['sub_kriteria' => '12 - 16 km/l', 'skor_sub_kriteria' => '4', 'by_kriteria' => 'Efisiensi Bahan Bakar', 'atribut' => 'Numeric'],
    ['sub_kriteria' => '8 - 12 km/l', 'skor_sub_kriteria' => '3', 'by_kriteria' => 'Efisiensi Bahan Bakar', 'atribut' => 'Numeric'],
    ['sub_kriteria' => '< 8 km/l', 'skor_sub_kriteria' => '1', 'by_kriteria' => 'Efisiensi Bahan Bakar', 'atribut' => 'Numeric'],
];

foreach ($subKriterias as $sk) {
    DB::table('sub_kriterias')->insert(array_merge($sk, [
        'created_at' => now(),
        'updated_at' => now(),
    ]));
    echo "  ✓ Added: {$sk['sub_kriteria']} = {$sk['skor_sub_kriteria']}\n";
}

echo "\n=== VERIFICATION ===\n\n";

// Verify
$allKriteria = DB::table('kriterias')->orderBy('kode')->get();
echo "Total Kriteria di Database: " . count($allKriteria) . "\n";
foreach ($allKriteria as $k) {
    $subCount = DB::table('sub_kriterias')->where('by_kriteria', $k->nama)->count();
    echo "  - {$k->kode}: {$k->nama} ({$subCount} sub kriteria)\n";
}

echo "\n✓ C7 successfully added to database!\n";
echo "✓ Sekarang refresh halaman /admin/kriteria\n";
echo "✓ Panduan akan OTOMATIS menampilkan C7 tanpa edit kode! 🎉\n\n";
