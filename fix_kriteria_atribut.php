<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Memperbaiki Atribut Kriteria...\n\n";

// Fix C7: Text → Cost
DB::table('kriterias')
    ->where('kode', 'C7')
    ->update(['atribut' => 'Cost']);
echo "✅ C7 (Biaya Perawatan): Text → Cost\n";

// Fix C8: Text → Benefit  
DB::table('kriterias')
    ->where('kode', 'C8')
    ->update(['atribut' => 'Benefit']);
echo "✅ C8 (Kondisi Mesin): Text → Benefit\n\n";

// Verifikasi
$kriterias = DB::table('kriterias')
    ->whereIn('kode', ['C7', 'C8'])
    ->get();
    
echo "Verifikasi:\n";
foreach ($kriterias as $k) {
    echo "- {$k->kode} ({$k->nama}): Atribut = {$k->atribut}\n";
}
?>
