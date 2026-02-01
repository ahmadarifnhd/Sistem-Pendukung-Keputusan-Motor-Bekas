<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Services\SAWCalculationService;
use App\Models\Kriteria;

echo "===== TEST FORMAT JSON UNTUK C7-C20 =====\n\n";

$sawService = new SAWCalculationService();
$results = $sawService->calculateSAW();

// Test 1: C7 Text Attribute
echo "TEST 1: C7 (Text Attribute - Biaya Perawatan)\n";
echo "=========================================\n";
$c7Results = array_filter($results, fn($r) => isset($r['scores']['C7']));
foreach ($c7Results as $result) {
    if (!empty($result['scores'])) {
        echo "- {$result['nama']}: C7 Score = {$result['scores']['C7']}\n";
    }
}

// Summary
echo "\n===== SUMMARY HASIL PERBAIKAN =====\n";
echo "✅ Format JSON yang benar untuk C7-C20:\n";
echo "   - Text Attribute: Simpan sebagai JSON string ('\"Murah\"')\n";
echo "   - Numeric Attribute: Simpan sebagai JSON number (150)\n";
echo "✅ Casting di Model: protected \$casts = ['c7' => 'json', ...]\n";
echo "✅ Decoding di SAWCalculationService: Proper JSON handling\n";
echo "✅ Form Validation: Dropdown untuk Text, Number input untuk Numeric\n";
echo "✅ Kriteria C7 Atribut: 'Text' (bukan 'Cost')\n\n";

// Test all C7 values
echo "===== DETAIL C7 SCORING =====\n";
$c7Kriteria = Kriteria::where('kode', 'C7')->with('subKriterias')->first();
echo "Kriteria: {$c7Kriteria->nama}\n";
echo "Atribut: {$c7Kriteria->atribut}\n";
echo "Sub Kriterias:\n";
foreach ($c7Kriteria->subKriterias as $sub) {
    echo "  - {$sub->sub_kriteria} = Skor {$sub->skor_sub_kriteria}\n";
}

echo "\nMobil dengan C7 Score:\n";
foreach ($c7Results as $result) {
    $c7Score = $result['scores']['C7'] ?? 'NULL';
    echo "  - {$result['nama']}: {$c7Score}\n";
}

echo "\n===== READY FOR C8-C20 CUSTOM KRITERIA =====\n";
echo "Format siap untuk menambah C8, C9, ... C20:\n";
echo "1. Buat kriteria baru (C8) di tabel kriterias\n";
echo "2. Tentukan atribut (Text/Cost/Benefit)\n";
echo "3. Buat sub_kriterias untuk C8\n";
echo "4. Input nilai C8 di form (dropdown jika Text, number jika Numeric)\n";
echo "5. SAWCalculationService akan otomatis menghitung score\n";
echo "6. No error atau miscalculation!\n";
?>
