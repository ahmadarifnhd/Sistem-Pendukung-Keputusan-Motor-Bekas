<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Services\SAWCalculationService;

$sawService = new SAWCalculationService();
$results = $sawService->calculateSAW();

echo "===== SAW CALCULATION RESULTS =====\n\n";

foreach ($results as $result) {
    echo "ID: {$result['id']}\n";
    echo "Nama: {$result['nama']}\n";
    echo "Scores: " . json_encode($result['scores']) . "\n";
    echo "Final Score: {$result['final_score']}\n";
    echo "Rank: {$result['rank']}\n";
    echo "---\n";
}

// Specifically check Honda Mobilio (ID 69)
echo "\n===== DETAIL HONDA MOBILIO (ID 69) =====\n";
$hondaMobilio = array_filter($results, fn($r) => $r['id'] == 69);
if (!empty($hondaMobilio)) {
    $data = array_values($hondaMobilio)[0];
    echo "Nama: {$data['nama']}\n";
    echo "Raw Values: " . json_encode($data['raw_values']) . "\n";
    echo "Scores (C1-C7): " . json_encode($data['scores']) . "\n";
    echo "C7 Score: {$data['scores']['C7']} (Should be 3 for 'Murah')\n";
}
?>
