<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

// Get SAW Service
$sawService = new \App\Services\SAWCalculationService();
$results = $sawService->calculateSAW();

echo "=== IDENTIFIKASI ANOMALI SKOR ===\n\n";

$anomalies = [];
foreach($results as $result) {
    $mobil = \App\Models\Mobil::find($result['id']);
    if(!$mobil) continue;
    
    // Check C6 (Bahan Bakar)
    $c6Value = strtolower($mobil->c6);
    $c6Score = $result['scores']['C6'] ?? null;
    
    // Expected score based on rule
    $expectedC6 = 1; // default Bensin
    if(strpos($c6Value, 'diesel') !== false || strpos($c6Value, 'solar') !== false || strpos($c6Value, 'disel') !== false) {
        $expectedC6 = 2;
    }
    
    if($c6Score !== $expectedC6) {
        $anomalies[] = [
            'nama' => $result['nama'],
            'c6_value' => $mobil->c6,
            'c6_score' => $c6Score,
            'c6_expected' => $expectedC6,
            'issue' => "C6 Score: Expected {$expectedC6} but got {$c6Score}"
        ];
    }
    
    // Check C5 (Kapasitas Penumpang) - check if value is outside defined ranges
    $c5Value = $mobil->c5;
    $c5Score = $result['scores']['C5'] ?? null;
    
    // Ranges: 5-6 = 3, 3-4 = 2, 1-2 = 1
    $expectedC5 = null;
    if($c5Value >= 5 && $c5Value <= 6) {
        $expectedC5 = 3;
    } elseif($c5Value >= 3 && $c5Value <= 4) {
        $expectedC5 = 2;
    } elseif($c5Value >= 1 && $c5Value <= 2) {
        $expectedC5 = 1;
    } else {
        // Value outside defined ranges - potential issue
        $anomalies[] = [
            'nama' => $result['nama'],
            'c5_value' => $c5Value,
            'c5_score' => $c5Score,
            'c5_expected' => '?',
            'issue' => "C5 Value {$c5Value} is outside defined ranges (1-2, 3-4, 5-6)"
        ];
    }
}

if(empty($anomalies)) {
    echo "✓ Semua skor BENAR! Tidak ada anomali yang ditemukan.\n";
} else {
    echo count($anomalies) . " ANOMALI DITEMUKAN:\n\n";
    foreach($anomalies as $anom) {
        echo "- {$anom['nama']}\n";
        echo "  Issue: {$anom['issue']}\n";
        if(isset($anom['c6_value'])) {
            echo "  Detail: C6={$anom['c6_value']}, Score={$anom['c6_score']}, Expected={$anom['c6_expected']}\n";
        } elseif(isset($anom['c5_value'])) {
            echo "  Detail: C5={$anom['c5_value']}, Score={$anom['c5_score']}\n";
        }
        echo "\n";
    }
}
