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
        if (!Schema::hasTable('mobils')) {
            return;
        }

        $driver = DB::connection()->getDriverName();

        try {
            if ($driver === 'pgsql') {
                DB::statement('ALTER TABLE mobils DROP CONSTRAINT IF EXISTS mobils_nama_unique');
            } else {
                Schema::table('mobils', function (Blueprint $table) {
                    $table->dropUnique('mobils_nama_unique');
                });
            }
        } catch (\Throwable $e) {
            // Abaikan jika unique index/constraint sudah tidak ada.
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

        try {
            Schema::table('mobils', function (Blueprint $table) {
                $table->unique(['nama']);
            });
        } catch (\Throwable $e) {
            // Abaikan jika unique sudah ada.
        }
    }
};
