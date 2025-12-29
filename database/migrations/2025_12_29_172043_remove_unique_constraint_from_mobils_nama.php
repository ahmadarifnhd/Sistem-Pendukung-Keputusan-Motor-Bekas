<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Drop unique constraint dari kolom nama menggunakan raw SQL
        // Ini menghindari error jika constraint tidak ada
        try {
            DB::statement('ALTER TABLE mobils DROP INDEX mobils_nama_unique');
        } catch (\Exception $e) {
            // Constraint sudah tidak ada atau nama berbeda
            // Cek nama constraint yang sebenarnya
            $constraints = DB::select("
                SELECT CONSTRAINT_NAME 
                FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
                WHERE TABLE_NAME = 'mobils' 
                AND COLUMN_NAME = 'nama' 
                AND CONSTRAINT_NAME != 'PRIMARY'
            ");

            if (!empty($constraints)) {
                foreach ($constraints as $constraint) {
                    DB::statement('ALTER TABLE mobils DROP INDEX ' . $constraint->CONSTRAINT_NAME);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('mobils', function (Blueprint $table) {
            $table->unique(['nama']);
        });
    }
};
