<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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
        Schema::table('mobils', function (Blueprint $table) {
            // Tambahkan kolom seri setelah c20
            $table->string('seri', 255)->nullable()->after('c20');
        });
        
        // Reorder kolom seri agar berada sebelum pemilik
        \DB::statement('ALTER TABLE mobils MODIFY COLUMN seri VARCHAR(255) AFTER c20');
        \DB::statement('ALTER TABLE mobils MODIFY COLUMN pemilik VARCHAR(255) AFTER seri');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('mobils', function (Blueprint $table) {
            $table->dropColumn('seri');
        });
    }
};
