<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Rename existing columns to C1-C6 and add C7-C20 columns
     *
     * @return void
     */
    public function up()
    {
        Schema::table('mobils', function (Blueprint $table) {
            // Rename existing columns to C1-C6
            $table->renameColumn('harga', 'c1');
            $table->renameColumn('kilometer', 'c2');
            $table->renameColumn('tahun', 'c3');
            $table->renameColumn('kapasitas_mesin', 'c4');
            $table->renameColumn('jml_kursi', 'c5');
            $table->renameColumn('bahan_bakar', 'c6');
        });

        Schema::table('mobils', function (Blueprint $table) {
            // Add C7-C20 columns as JSON to support any data type
            for ($i = 7; $i <= 20; $i++) {
                $table->json("c{$i}")->nullable();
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
            // Remove C7-C20 columns
            for ($i = 7; $i <= 20; $i++) {
                $table->dropColumn("c{$i}");
            }
        });

        Schema::table('mobils', function (Blueprint $table) {
            // Revert C1-C6 column names back
            $table->renameColumn('c1', 'harga');
            $table->renameColumn('c2', 'kilometer');
            $table->renameColumn('c3', 'tahun');
            $table->renameColumn('c4', 'kapasitas_mesin');
            $table->renameColumn('c5', 'jml_kursi');
            $table->renameColumn('c6', 'bahan_bakar');
        });
    }
};
