<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('party1_entries', function (Blueprint $table) {
            $table->integer('pieces')->nullable()->change();
        });

        Schema::table('party2_entries', function (Blueprint $table) {
            $table->integer('pieces')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('party1_entries', function (Blueprint $table) {
            $table->integer('pieces')->change();
        });

        Schema::table('party2_entries', function (Blueprint $table) {
            $table->integer('pieces')->change();
        });
    }
};
