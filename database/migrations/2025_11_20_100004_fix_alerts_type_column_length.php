<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Check if the column exists and modify its length
        if (Schema::hasTable('alerts')) {
            DB::statement('ALTER TABLE alerts MODIFY type VARCHAR(50)');
        }
    }

    public function down()
    {
        // Revert to default string length
        if (Schema::hasTable('alerts')) {
            DB::statement('ALTER TABLE alerts MODIFY type VARCHAR(255)');
        }
    }
};
