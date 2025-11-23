<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('comparisons', function (Blueprint $table) {
            if (!Schema::hasColumn('comparisons', 'unit_match')) {
                $table->boolean('unit_match')->default(true)->after('quantity_match');
            }
            if (!Schema::hasColumn('comparisons', 'date_match')) {
                $table->boolean('date_match')->default(true)->after('pieces_match');
            }
            if (!Schema::hasColumn('comparisons', 'date_difference')) {
                $table->integer('date_difference')->nullable()->after('quantity_difference');
            }
        });
    }

    public function down()
    {
        Schema::table('comparisons', function (Blueprint $table) {
            $table->dropColumn(['unit_match', 'date_match', 'date_difference']);
        });
    }
};

