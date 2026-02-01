<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== SUB KRITERIA DI DATABASE ===\n\n";

$criteria = DB::table('kriterias')->orderBy('id')->get();

foreach ($criteria as $c) {
    echo "C{$c->id} - {$c->nama} ({$c->atribut}):\n";
    $subKriteria = DB::table('sub_kriterias')
        ->where('kriteria_id', $c->id)
        ->orderBy('skor', 'desc')
        ->get();
    
    foreach ($subKriteria as $sk) {
        echo "  - {$sk->deskripsi} = Skor {$sk->skor}\n";
    }
    echo "\n";
}

echo "\n=== VERIFIKASI SKOR MOBIL (5 MOBIL PERTAMA) ===\n\n";

$mobils = DB::table('alternatiefs')->limit(5)->get();
$mobils_data = [];

foreach ($mobils as $mobil) {
    $data = [
        'id' => $mobil->id,
        'nama' => $mobil->nama,
        'harga' => $mobil->harga,
        'kilometer' => $mobil->kilometer,
        'tahun' => $mobil->tahun,
        'kapasitas_mesin' => $mobil->kapasitas_mesin,
        'kapasitas_penumpang' => $mobil->kapasitas_penumpang,
        'bahan_bakar' => $mobil->bahan_bakar,
        'skor' => []
    ];
    
    // C1 - Harga
    $harga = $mobil->harga;
    if ($harga < 120000000) {
        $data['skor']['C1'] = 5;
    } elseif ($harga <= 160000000) {
        $data['skor']['C1'] = 4;
    } elseif ($harga <= 220000000) {
        $data['skor']['C1'] = 3;
    } elseif ($harga <= 310000000) {
        $data['skor']['C1'] = 2;
    } else {
        $data['skor']['C1'] = 1;
    }
    
    // C2 - Kilometer
    $km = $mobil->kilometer;
    if ($km < 100000) {
        $data['skor']['C2'] = 5;
    } elseif ($km <= 180000) {
        $data['skor']['C2'] = 4;
    } elseif ($km <= 250000) {
        $data['skor']['C2'] = 3;
    } elseif ($km <= 320000) {
        $data['skor']['C2'] = 2;
    } else {
        $data['skor']['C2'] = 1;
    }
    
    // C3 - Tahun
    $tahun = $mobil->tahun;
    if ($tahun >= 2021) {
        $data['skor']['C3'] = 5;
    } elseif ($tahun >= 2016) {
        $data['skor']['C3'] = 4;
    } elseif ($tahun >= 2011) {
        $data['skor']['C3'] = 3;
    } elseif ($tahun >= 2006) {
        $data['skor']['C3'] = 2;
    } else {
        $data['skor']['C3'] = 1;
    }
    
    // C4 - Kapasitas Mesin
    $cc = $mobil->kapasitas_mesin;
    if ($cc > 2500) {
        $data['skor']['C4'] = 5;
    } elseif ($cc >= 2000) {
        $data['skor']['C4'] = 4;
    } elseif ($cc >= 1800) {
        $data['skor']['C4'] = 3;
    } elseif ($cc >= 1500) {
        $data['skor']['C4'] = 2;
    } else {
        $data['skor']['C4'] = 1;
    }
    
    // C5 - Kapasitas Penumpang (Updated: > 5 = 3)
    $penumpang = $mobil->kapasitas_penumpang;
    if ($penumpang > 5) {
        $data['skor']['C5'] = 3;
    } elseif ($penumpang >= 3) {
        $data['skor']['C5'] = 2;
    } else {
        $data['skor']['C5'] = 1;
    }
    
    // C6 - Bahan Bakar (Updated: Solar = 2, Bensin = 1)
    $bb = strtolower($mobil->bahan_bakar);
    if (strpos($bb, 'solar') !== false || strpos($bb, 'diesel') !== false) {
        $data['skor']['C6'] = 2;
    } else {
        $data['skor']['C6'] = 1;
    }
    
    $mobils_data[] = $data;
}

foreach ($mobils_data as $m) {
    echo "{$m['nama']}: H={$m['harga']}, KM={$m['kilometer']}, TH={$m['tahun']}, CC={$m['kapasitas_mesin']}, P={$m['kapasitas_penumpang']}, BB={$m['bahan_bakar']}\n";
    echo "  Skor: C1={$m['skor']['C1']}, C2={$m['skor']['C2']}, C3={$m['skor']['C3']}, C4={$m['skor']['C4']}, C5={$m['skor']['C5']}, C6={$m['skor']['C6']}\n\n";
}
?>
