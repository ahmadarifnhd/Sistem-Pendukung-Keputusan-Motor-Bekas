<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Fill missing/null values in tipe_mobil, transmisi, warna with defaults
     *
     * @return void
     */
    public function up()
    {
        // Fill null tipe_mobil with 'SUV' - only if column exists
        if (Schema::hasColumn('mobils', 'tipe_mobil')) {
            \DB::table('mobils')
                ->whereNull('tipe_mobil')
                ->orWhere('tipe_mobil', '')
                ->update(['tipe_mobil' => 'SUV']);
        }

        // Fill null transmisi with 'Automatic' - only if column exists
        if (Schema::hasColumn('mobils', 'transmisi')) {
            \DB::table('mobils')
                ->whereNull('transmisi')
                ->orWhere('transmisi', '')
                ->update(['transmisi' => 'Automatic']);
        }

        // Fill null warna with 'Hitam' - only if column exists
        if (Schema::hasColumn('mobils', 'warna')) {
            \DB::table('mobils')
                ->whereNull('warna')
                ->orWhere('warna', '')
                ->update(['warna' => 'Hitam']);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // No need to revert defaults
    }
};
