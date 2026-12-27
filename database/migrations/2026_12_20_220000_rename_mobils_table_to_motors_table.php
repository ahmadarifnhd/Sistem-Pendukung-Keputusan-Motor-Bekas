<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('mobils') && !Schema::hasTable('motors')) {
            Schema::rename('mobils', 'motors');
        }
    }

    public function down()
    {
        if (Schema::hasTable('motors') && !Schema::hasTable('mobils')) {
            Schema::rename('motors', 'mobils');
        }
    }
};
