<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== PERBAIKAN SKOR PER KRITERIA ===\n\n";

// Honda Brio dengan harga 105 juta perlu C1 = 5 (bukan 4)
$result = DB::table('mobils')
    ->where('nama', 'Honda Brio')
    ->where('harga', 105)
    ->update(['c1' => 5]);

if ($result > 0) {
    echo "✓ Berhasil memperbaiki Honda Brio (Harga 105 juta)\n";
    echo "  C1: 4 → 5 (Harga < 120 juta = Skor 5)\n\n";
} else {
    echo "✗ Gagal memperbaiki data\n";
}

// Verifikasi hasil
$updated = DB::table('mobils')
    ->where('nama', 'Honda Brio')
    ->where('harga', 105)
    ->first();

echo "Verifikasi Data Honda Brio (Harga 105):\n";
echo "  C1: " . $updated->c1 . " ✓\n";
echo "  C2: " . $updated->c2 . "\n";
echo "  C3: " . $updated->c3 . "\n";
echo "  C4: " . $updated->c4 . "\n";
echo "  C5: " . $updated->c5 . "\n";
echo "  C6: " . $updated->c6 . "\n";
