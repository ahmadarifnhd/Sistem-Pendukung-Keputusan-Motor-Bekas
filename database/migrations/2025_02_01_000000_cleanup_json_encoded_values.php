<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Clean up C7-C20 values: remove extra JSON encoding
        if (Schema::hasTable('mobils')) {
            $mobils = \Illuminate\Support\Facades\DB::table('mobils')->get();
            foreach ($mobils as $mobil) {
                $updates = [];
                
                // For each column C7-C20
                for ($i = 7; $i <= 20; $i++) {
                    $colName = 'c' . $i;
                    if (isset($mobil->$colName)) {
                        $value = $mobil->$colName;
                        
                        // If it's a double-encoded JSON string like "\"Murah\"", decode it
                        if (is_string($value)) {
                            // First decode
                            $decoded1 = json_decode($value);
                            if (json_last_error() === JSON_ERROR_NONE && $decoded1 !== null) {
                                // If result is still a string with quotes, it's double-encoded
                                if (is_string($decoded1)) {
                                    // Store as JSON string for JSON column
                                    $updates[$colName] = json_encode($decoded1);
                                } else {
                                    // Already valid, encode as JSON
                                    $updates[$colName] = json_encode($decoded1);
                                }
                            }
                        }
                    }
                }
                
                // Update the record if there are any changes
                if (!empty($updates)) {
                    \Illuminate\Support\Facades\DB::table('mobils')
                        ->where('id', $mobil->id)
                        ->update($updates);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No need to reverse
    }
};
