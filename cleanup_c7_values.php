<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Cleaning up C7 values...\n\n";

// Get all mobils with C7 value
$mobils = DB::table('mobils')
    ->whereNotNull('c7')
    ->get();

foreach ($mobils as $mobil) {
    $value = $mobil->c7;
    
    // If it's JSON string like "\"Murah\"", decode it
    if (is_string($value)) {
        $decoded = json_decode($value);
        
        if (json_last_error() === JSON_ERROR_NONE) {
            // Update with clean JSON string
            if (is_string($decoded)) {
                DB::table('mobils')
                    ->where('id', $mobil->id)
                    ->update(['c7' => json_encode($decoded)]);
                echo "ID {$mobil->id}: Updated from '{$value}' to '" . json_encode($decoded) . "'\n";
            }
        }
    }
}

echo "\nDone!\n";

echo "\n===== VERIFY =====\n";
$check = DB::table('mobils')->where('id', 69)->first();
echo "ID 69 C7 Value: {$check->c7}\n";
?>
