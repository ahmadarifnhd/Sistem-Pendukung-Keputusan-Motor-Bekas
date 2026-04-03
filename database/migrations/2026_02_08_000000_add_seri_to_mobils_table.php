<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tambahkan kolom "seri" sebelum kolom "pemilik"
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('mobils')) {
            return;
        }

        if (!Schema::hasColumn('mobils', 'seri')) {
            Schema::table('mobils', function (Blueprint $table) {
                $table->string('seri', 255)->nullable()->after('c20');
            });
        }

        // AFTER/MODIFY hanya berlaku di MySQL.
        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE mobils MODIFY COLUMN seri VARCHAR(255) AFTER c20');
            DB::statement('ALTER TABLE mobils MODIFY COLUMN pemilik VARCHAR(255) AFTER seri');
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('mobils') && Schema::hasColumn('mobils', 'seri')) {
            Schema::table('mobils', function (Blueprint $table) {
                $table->dropColumn('seri');
            });
        }
    }
};
