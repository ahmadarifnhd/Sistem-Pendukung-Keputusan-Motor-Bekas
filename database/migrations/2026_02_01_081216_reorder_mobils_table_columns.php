<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Reorder columns to desired order:
     * id, nopol, nama, slug, gambar, c1-c20, pemilik, alamat_pemilik, deskripsi, ketersediaan, created_at, updated_at
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('mobils')) {
            return;
        }

        // PostgreSQL tidak mendukung re-order kolom via AFTER/MODIFY.
        // Urutan kolom tidak memengaruhi perilaku aplikasi, jadi cukup skip.
        if (DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::statement('ALTER TABLE mobils MODIFY COLUMN nopol VARCHAR(10) AFTER id');
        DB::statement('ALTER TABLE mobils MODIFY COLUMN nama VARCHAR(255) AFTER nopol');
        DB::statement('ALTER TABLE mobils MODIFY COLUMN slug VARCHAR(255) AFTER nama');
        DB::statement('ALTER TABLE mobils MODIFY COLUMN gambar LONGTEXT AFTER slug');
        DB::statement('ALTER TABLE mobils MODIFY COLUMN c1 INT AFTER gambar');
        DB::statement('ALTER TABLE mobils MODIFY COLUMN c2 INT AFTER c1');
        DB::statement('ALTER TABLE mobils MODIFY COLUMN c3 YEAR AFTER c2');
        DB::statement('ALTER TABLE mobils MODIFY COLUMN c4 INT AFTER c3');
        DB::statement('ALTER TABLE mobils MODIFY COLUMN c5 INT AFTER c4');
        DB::statement('ALTER TABLE mobils MODIFY COLUMN c6 VARCHAR(255) AFTER c5');
        DB::statement('ALTER TABLE mobils MODIFY COLUMN c7 JSON AFTER c6');
        DB::statement('ALTER TABLE mobils MODIFY COLUMN c8 JSON AFTER c7');
        DB::statement('ALTER TABLE mobils MODIFY COLUMN c9 JSON AFTER c8');
        DB::statement('ALTER TABLE mobils MODIFY COLUMN c10 JSON AFTER c9');
        DB::statement('ALTER TABLE mobils MODIFY COLUMN c11 JSON AFTER c10');
        DB::statement('ALTER TABLE mobils MODIFY COLUMN c12 JSON AFTER c11');
        DB::statement('ALTER TABLE mobils MODIFY COLUMN c13 JSON AFTER c12');
        DB::statement('ALTER TABLE mobils MODIFY COLUMN c14 JSON AFTER c13');
        DB::statement('ALTER TABLE mobils MODIFY COLUMN c15 JSON AFTER c14');
        DB::statement('ALTER TABLE mobils MODIFY COLUMN c16 JSON AFTER c15');
        DB::statement('ALTER TABLE mobils MODIFY COLUMN c17 JSON AFTER c16');
        DB::statement('ALTER TABLE mobils MODIFY COLUMN c18 JSON AFTER c17');
        DB::statement('ALTER TABLE mobils MODIFY COLUMN c19 JSON AFTER c18');
        DB::statement('ALTER TABLE mobils MODIFY COLUMN c20 JSON AFTER c19');
        DB::statement('ALTER TABLE mobils MODIFY COLUMN pemilik VARCHAR(255) AFTER c20');
        DB::statement('ALTER TABLE mobils MODIFY COLUMN alamat_pemilik VARCHAR(255) AFTER pemilik');
        DB::statement('ALTER TABLE mobils MODIFY COLUMN deskripsi LONGTEXT AFTER alamat_pemilik');
        DB::statement('ALTER TABLE mobils MODIFY COLUMN ketersediaan VARCHAR(20) AFTER deskripsi');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // No need to revert column order - it's just cosmetic
    }
};
