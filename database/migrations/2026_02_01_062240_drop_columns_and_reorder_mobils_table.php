<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Drop tipe_mobil, transmisi, warna, merek columns if they exist
     *
     * @return void
     */
    public function up()
    {
        Schema::table('mobils', function (Blueprint $table) {
            // Drop the unwanted columns only if they exist
            if (Schema::hasColumn('mobils', 'tipe_mobil')) {
                $table->dropColumn('tipe_mobil');
            }
            if (Schema::hasColumn('mobils', 'transmisi')) {
                $table->dropColumn('transmisi');
            }
            if (Schema::hasColumn('mobils', 'warna')) {
                $table->dropColumn('warna');
            }
            if (Schema::hasColumn('mobils', 'merek')) {
                $table->dropColumn('merek');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('mobils', function (Blueprint $table) {
            // Add back dropped columns
            if (!Schema::hasColumn('mobils', 'tipe_mobil')) {
                $table->varchar('tipe_mobil', 255)->nullable();
            }
            if (!Schema::hasColumn('mobils', 'transmisi')) {
                $table->varchar('transmisi', 255)->nullable();
            }
            if (!Schema::hasColumn('mobils', 'warna')) {
                $table->varchar('warna', 255)->nullable();
            }
            if (!Schema::hasColumn('mobils', 'merek')) {
                $table->varchar('merek', 255)->nullable();
            }
        });
    }
};
