<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('alternatifs', function (Blueprint $table) {
            if (! Schema::hasColumn('alternatifs', 'values')) {
                $table->json('values')->nullable()->after('C5');
            }
        });
    }

    public function down()
    {
        Schema::table('alternatifs', function (Blueprint $table) {
            if (Schema::hasColumn('alternatifs', 'values')) {
                $table->dropColumn('values');
            }
        });
    }
};
