<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

$mobils = \App\Models\Mobil::orderBy('nama')->take(5)->get();
foreach($mobils as $m) {
    echo $m->nama . ": C1=" . $m->c1 . ", C2=" . $m->c2 . ", C3=" . $m->c3 . ", C4=" . $m->c4 . ", C5=" . $m->c5 . ", C6=" . $m->c6 . "\n";
}

echo "\n=== SUB KRITERIA ===\n";
$kriterias = \App\Models\Kriteria::with('subKriterias')->orderBy('kode')->get();
foreach($kriterias as $k) {
    echo "\n{$k->kode} - {$k->nama} ({$k->atribut}):\n";
    foreach($k->subKriterias as $sk) {
        echo "  {$sk->sub_kriteria} = Skor {$sk->skor_sub_kriteria}\n";
    }
}
