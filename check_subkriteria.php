<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

// Check current C5 and C6 sub kriteria
echo "=== CURRENT SUB KRITERIA ===\n\n";

echo "C5 - Kapasitas Penumpang:\n";
$c5 = \App\Models\Kriteria::where('kode','C5')->first();
if($c5) {
    $c5->subKriterias->each(function($sk){
        echo "  {$sk->sub_kriteria} = Skor {$sk->skor_sub_kriteria}\n";
    });
}

echo "\nC6 - Bahan Bakar:\n";
$c6 = \App\Models\Kriteria::where('kode','C6')->first();
if($c6) {
    $c6->subKriterias->each(function($sk){
        echo "  {$sk->sub_kriteria} = Skor {$sk->skor_sub_kriteria}\n";
    });
}

// Check all C5 and C6 values in database
echo "\n\n=== DATA YANG ADA DI DATABASE ===\n\n";
echo "C5 Values:\n";
$c5Values = \App\Models\Mobil::selectRaw('DISTINCT c5')->orderBy('c5')->get();
$c5Values->each(function($m){
    echo "  {$m->c5}\n";
});

echo "\nC6 Values:\n";
$c6Values = \App\Models\Mobil::selectRaw('DISTINCT c6')->orderBy('c6')->get();
$c6Values->each(function($m){
    echo "  {$m->c6}\n";
});
