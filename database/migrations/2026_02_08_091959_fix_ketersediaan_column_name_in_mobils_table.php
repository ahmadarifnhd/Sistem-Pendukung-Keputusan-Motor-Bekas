<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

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
        // Use raw SQL to rename column (case-sensitive rename)
        DB::statement('ALTER TABLE mobils CHANGE `Ketersediaan` `ketersediaan` VARCHAR(20)');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Revert back to capital K
        DB::statement('ALTER TABLE mobils CHANGE `ketersediaan` `Ketersediaan` VARCHAR(20)');
    }
};
