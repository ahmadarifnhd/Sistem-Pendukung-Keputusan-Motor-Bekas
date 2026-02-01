<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

echo "=== MEMPERBAIKI SUB KRITERIA ===\n\n";

// Fix 1: Add C5 sub kriteria for 7 penumpang
echo "1. Menambahkan sub kriteria C5 untuk 7 penumpang...\n";
$c5 = \App\Models\Kriteria::where('kode','C5')->first();
if($c5) {
    // Check if "7 Penumpang" or "> 6 Penumpang" already exists
    $exists = \App\Models\SubKriteria::where('kriteria_id', $c5->id)
        ->whereRaw("LOWER(sub_kriteria) LIKE '%7%' OR LOWER(sub_kriteria) LIKE '%> 6%'")
        ->first();
    
    if(!$exists) {
        // Tambah "7 Penumpang = 3" (karena benefit, semakin banyak semakin baik)
        \App\Models\SubKriteria::create([
            'kriteria_id' => $c5->id,
            'sub_kriteria' => '7 Penumpang',
            'skor_sub_kriteria' => 3,
            'atribut' => 'Numeric'
        ]);
        echo "   ✓ Ditambahkan: '7 Penumpang' = Skor 3\n";
    }
}

// Also add "> 6 Penumpang" for more flexible matching
$exists2 = \App\Models\SubKriteria::where('kriteria_id', $c5->id)
    ->where('sub_kriteria', '> 6 Penumpang')
    ->first();

if(!$exists2) {
    \App\Models\SubKriteria::create([
        'kriteria_id' => $c5->id,
        'sub_kriteria' => '> 6 Penumpang',
        'skor_sub_kriteria' => 3,
        'atribut' => 'Numeric'
    ]);
    echo "   ✓ Ditambahkan: '> 6 Penumpang' = Skor 3\n";
}

// Fix 2: Add C6 sub kriteria for "Solar"
echo "\n2. Menambahkan sub kriteria C6 untuk 'Solar'...\n";
$c6 = \App\Models\Kriteria::where('kode','C6')->first();
if($c6) {
    $exists = \App\Models\SubKriteria::where('kriteria_id', $c6->id)
        ->whereRaw("LOWER(sub_kriteria) = 'solar'")
        ->first();
    
    if(!$exists) {
        \App\Models\SubKriteria::create([
            'kriteria_id' => $c6->id,
            'sub_kriteria' => 'Solar',
            'skor_sub_kriteria' => 2,
            'atribut' => 'Text'
        ]);
        echo "   ✓ Ditambahkan: 'Solar' = Skor 2 (sama seperti Diesel)\n";
    }
}

echo "\n=== VERIFIKASI SUB KRITERIA SETELAH FIX ===\n\n";

echo "C5 - Kapasitas Penumpang:\n";
$c5->load('subKriterias');
$c5->subKriterias->each(function($sk){
    echo "  {$sk->sub_kriteria} = Skor {$sk->skor_sub_kriteria}\n";
});

echo "\nC6 - Bahan Bakar:\n";
$c6->load('subKriterias');
$c6->subKriterias->each(function($sk){
    echo "  {$sk->sub_kriteria} = Skor {$sk->skor_sub_kriteria}\n";
});

echo "\n✓ FIX SELESAI\n";
