<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== VALIDASI DETAIL SKOR PER KRITERIA ===\n\n";

// Data dari gambar "Skor Per Kriteria"
$gambarData = [
    'Mitsubishi Pajero' => ['C1'=>1, 'C2'=>5, 'C3'=>4, 'C4'=>4, 'C5'=>4, 'C6'=>2],
    'Toyota Innova' => ['C1'=>2, 'C2'=>4, 'C3'=>4, 'C4'=>4, 'C5'=>4, 'C6'=>2],
    'Hondaa HRV' => ['C1'=>1, 'C2'=>5, 'C3'=>5, 'C4'=>2, 'C5'=>3, 'C6'=>1],
    'Mitsubishi Xpander' => ['C1'=>2, 'C2'=>5, 'C3'=>5, 'C4'=>2, 'C5'=>4, 'C6'=>1],
    'Suzuki Ertigaa' => ['C1'=>3, 'C2'=>5, 'C3'=>5, 'C4'=>2, 'C5'=>4, 'C6'=>1],
    'Honda Jazz' => ['C1'=>2, 'C2'=>5, 'C3'=>4, 'C4'=>2, 'C5'=>3, 'C6'=>1],
    'Daihatsu Terios' => ['C1'=>4, 'C2'=>4, 'C3'=>4, 'C4'=>2, 'C5'=>4, 'C6'=>1],
    'Honda Mobilio' => ['C1'=>4, 'C2'=>5, 'C3'=>4, 'C4'=>2, 'C5'=>4, 'C6'=>1],
    'Suzuki Ertiga' => ['C1'=>5, 'C2'=>4, 'C3'=>3, 'C4'=>2, 'C5'=>4, 'C6'=>1],
    'Toyota Yaris' => ['C1'=>5, 'C2'=>4, 'C3'=>3, 'C4'=>2, 'C5'=>3, 'C6'=>1],
    'Honda HRV' => ['C1'=>3, 'C2'=>5, 'C3'=>3, 'C4'=>2, 'C5'=>3, 'C6'=>1],
    'Daihatsu Ayla' => ['C1'=>5, 'C2'=>5, 'C3'=>5, 'C4'=>1, 'C5'=>3, 'C6'=>1],
    'Honda Brio' => ['C1'=>4, 'C2'=>5, 'C3'=>4, 'C4'=>1, 'C5'=>3, 'C6'=>1],
    'Toyota Agya' => ['C1'=>4, 'C2'=>5, 'C3'=>4, 'C4'=>1, 'C5'=>3, 'C6'=>1],
];

// Ambil data mobil dari database
$mobils = DB::table('mobils')->orderBy('nama')->get();

echo "VALIDASI SKOR BERDASARKAN DATA AKTUAL:\n";
echo "=====================================\n\n";

$allCorrect = true;

foreach ($mobils as $mobil) {
    $nama = $mobil->nama;
    
    // Skip jika tidak ada di gambar
    if (!isset($gambarData[$nama])) {
        continue;
    }
    
    $gambarScores = $gambarData[$nama];
    
    // Hitung skor sesuai panduan
    $c1 = $mobil->c1;
    $c2 = $mobil->c2;
    $c3 = intval($mobil->c3);
    $c4 = $mobil->c4;
    $c5 = $mobil->c5;
    $c6 = strtolower(trim($mobil->c6));
    
    // C1 Scoring
    if ($c1 < 120) {
        $skorC1 = 5;
    } elseif ($c1 <= 160) {
        $skorC1 = 4;
    } elseif ($c1 <= 220) {
        $skorC1 = 3;
    } elseif ($c1 <= 310) {
        $skorC1 = 2;
    } else {
        $skorC1 = 1;
    }
    
    // C2 Scoring
    if ($c2 < 100000) {
        $skorC2 = 5;
    } elseif ($c2 <= 180000) {
        $skorC2 = 4;
    } elseif ($c2 <= 250000) {
        $skorC2 = 3;
    } elseif ($c2 <= 320000) {
        $skorC2 = 2;
    } else {
        $skorC2 = 1;
    }
    
    // C3 Scoring
    if ($c3 >= 2021) {
        $skorC3 = 5;
    } elseif ($c3 >= 2016) {
        $skorC3 = 4;
    } elseif ($c3 >= 2011) {
        $skorC3 = 3;
    } elseif ($c3 >= 2006) {
        $skorC3 = 2;
    } else {
        $skorC3 = 1;
    }
    
    // C4 Scoring
    if ($c4 > 2500) {
        $skorC4 = 5;
    } elseif ($c4 >= 2000) {
        $skorC4 = 4;
    } elseif ($c4 >= 1800) {
        $skorC4 = 3;
    } elseif ($c4 >= 1500) {
        $skorC4 = 2;
    } else {
        $skorC4 = 1;
    }
    
    // C5 Scoring - UPDATED dengan > 6 Penumpang = 4
    if ($c5 > 6) {
        $skorC5 = 4;
    } elseif ($c5 >= 5) {
        $skorC5 = 3;
    } elseif ($c5 >= 3) {
        $skorC5 = 2;
    } else {
        $skorC5 = 1;
    }
    
    // C6 Scoring
    if (strpos($c6, 'solar') !== false || strpos($c6, 'diesel') !== false) {
        $skorC6 = 2;
    } else {
        $skorC6 = 1;
    }
    
    $calculated = [
        'C1' => $skorC1,
        'C2' => $skorC2,
        'C3' => $skorC3,
        'C4' => $skorC4,
        'C5' => $skorC5,
        'C6' => $skorC6
    ];
    
    echo "$nama:\n";
    echo "  Data: H=$c1, KM=$c2, TH=$c3, CC=$c4, P=$c5, BB=" . ucfirst($mobil->c6) . "\n";
    echo "  Expected (dari gambar): C1={$gambarScores['C1']}, C2={$gambarScores['C2']}, C3={$gambarScores['C3']}, C4={$gambarScores['C4']}, C5={$gambarScores['C5']}, C6={$gambarScores['C6']}\n";
    echo "  Calculated (dari panduan): C1={$calculated['C1']}, C2={$calculated['C2']}, C3={$calculated['C3']}, C4={$calculated['C4']}, C5={$calculated['C5']}, C6={$calculated['C6']}\n";
    
    // Check mismatch
    $mismatch = false;
    foreach (['C1', 'C2', 'C3', 'C4', 'C5', 'C6'] as $c) {
        if ($calculated[$c] != $gambarScores[$c]) {
            echo "  ❌ MISMATCH di $c: Expected {$gambarScores[$c]} tapi calculated {$calculated[$c]}\n";
            $mismatch = true;
            $allCorrect = false;
        }
    }
    
    if (!$mismatch) {
        echo "  ✓ SEMUA SKOR BENAR\n";
    }
    echo "\n";
}

if ($allCorrect) {
    echo "\n✅ SEMUA SKOR PER KRITERIA SUDAH BENAR!\n";
} else {
    echo "\n❌ ADA SKOR YANG SALAH - PERLU DIPERBAIKI\n";
}
?>

// Scoring rules untuk referensi
$rules = [
    'C1' => [
        '< 120 Juta' => 5,
        '120 - 160 Juta' => 4,
        '160 - 220 Juta' => 3,
        '220 - 310 Juta' => 2,
        '> 310 Juta' => 1
    ],
    'C2' => [
        '< 100000 km' => 5,
        '100000 - 180000 km' => 4,
        '180001 - 250000 km' => 3,
        '250001 - 320000 km' => 2,
        '> 320000 km' => 1
    ],
    'C3' => [
        '2025 - 2021' => 5,
        '2020 - 2016' => 4,
        '2015 - 2011' => 3,
        '2010 - 2006' => 2,
        '2005 - 2001' => 1
    ],
    'C4' => [
        '> 2500 CC' => 5,
        '>= 2000 CC' => 4,
        '>= 1800 CC' => 3,
        '1500 - 1799 CC' => 2,
        '< 1500 CC' => 1
    ],
    'C5' => [
        '5 - 6 Penumpang' => 3,
        '3 - 4 Penumpang' => 2,
        '1 - 2 Penumpang' => 1
    ],
    'C6' => [
        'Diesel' => 2,
        'Bensin' => 1
    ]
];

// Verify each result
$issues = [];
foreach($results as $idx => $result) {
    $mobil = \App\Models\Mobil::find($result['id']);
    if(!$mobil) continue;
    
    echo ($idx+1) . ". {$result['nama']}:\n";
    echo "   Raw Values: C1={$mobil->c1}, C2={$mobil->c2}, C3={$mobil->c3}, C4={$mobil->c4}, C5={$mobil->c5}, C6={$mobil->c6}\n";
    echo "   Scores: " . json_encode($result['scores']) . "\n";
    
    // Verify each score
    foreach(['C1','C2','C3','C4','C5','C6'] as $code) {
        $actualScore = $result['scores'][$code] ?? null;
        $value = $mobil->{strtolower($code)} ?? null;
        
        if($actualScore !== null && $value !== null) {
            echo "   ✓ {$code}={$value} → Skor {$actualScore}";
            
            // Show rule applied
            if($code === 'C1') {
                if($value < 120) echo " (< 120 Juta)";
                elseif($value >= 120 && $value <= 160) echo " (120 - 160 Juta)";
                elseif($value >= 160 && $value <= 220) echo " (160 - 220 Juta)";
                elseif($value >= 220 && $value <= 310) echo " (220 - 310 Juta)";
                else echo " (> 310 Juta)";
            } elseif($code === 'C2') {
                if($value < 100000) echo " (< 100000 km)";
                elseif($value >= 100000 && $value <= 180000) echo " (100000 - 180000 km)";
                elseif($value >= 180001 && $value <= 250000) echo " (180001 - 250000 km)";
                elseif($value >= 250001 && $value <= 320000) echo " (250001 - 320000 km)";
                else echo " (> 320000 km)";
            } elseif($code === 'C3') {
                if($value >= 2021 && $value <= 2025) echo " (2025 - 2021)";
                elseif($value >= 2016 && $value <= 2020) echo " (2020 - 2016)";
                elseif($value >= 2011 && $value <= 2015) echo " (2015 - 2011)";
                elseif($value >= 2006 && $value <= 2010) echo " (2010 - 2006)";
                else echo " (2005 - 2001)";
            } elseif($code === 'C4') {
                if($value > 2500) echo " (> 2500 CC)";
                elseif($value >= 2000) echo " (>= 2000 CC)";
                elseif($value >= 1800) echo " (>= 1800 CC)";
                elseif($value >= 1500 && $value <= 1799) echo " (1500 - 1799 CC)";
                else echo " (< 1500 CC)";
            } elseif($code === 'C5') {
                if($value >= 5 && $value <= 6) echo " (5 - 6 Penumpang)";
                elseif($value >= 3 && $value <= 4) echo " (3 - 4 Penumpang)";
                else echo " (1 - 2 Penumpang)";
            } elseif($code === 'C6') {
                if(strtolower($value) === 'diesel') echo " (Diesel)";
                else echo " (Bensin)";
            }
            echo "\n";
        }
    }
    echo "\n";
    
    if($idx >= 10) break; // Show first 11 only
}
