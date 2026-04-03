<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Fix column name from 'Ketersediaan' (capital K) to 'ketersediaan' (lowercase)
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('mobils')) {
            return;
        }

        $driver = DB::connection()->getDriverName();

        try {
            if ($driver === 'pgsql') {
                DB::statement('ALTER TABLE mobils RENAME COLUMN "Ketersediaan" TO ketersediaan');
            } elseif ($driver === 'mysql') {
                DB::statement('ALTER TABLE mobils CHANGE `Ketersediaan` `ketersediaan` VARCHAR(20)');
            }
        } catch (\Throwable $e) {
            // Abaikan jika kolom sumber tidak ada atau rename sudah pernah dilakukan.
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (!Schema::hasTable('mobils')) {
            return;
        }

        $driver = DB::connection()->getDriverName();

        try {
            if ($driver === 'pgsql') {
                DB::statement('ALTER TABLE mobils RENAME COLUMN ketersediaan TO "Ketersediaan"');
            } elseif ($driver === 'mysql') {
                DB::statement('ALTER TABLE mobils CHANGE `ketersediaan` `Ketersediaan` VARCHAR(20)');
            }
        } catch (\Throwable $e) {
            // Abaikan jika kolom sumber tidak ada.
        }
    }
};
