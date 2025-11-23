<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('comparisons', function (Blueprint $table) {
            if (!Schema::hasColumn('comparisons', 'detailed_differences')) {
                $table->text('detailed_differences')->nullable()->after('discrepancies');
            }
            if (!Schema::hasColumn('comparisons', 'quantity_difference')) {
                $table->string('quantity_difference')->nullable()->after('detailed_differences');
            }
            if (!Schema::hasColumn('comparisons', 'unit_difference')) {
                $table->string('unit_difference')->nullable()->after('quantity_difference');
            }
            if (!Schema::hasColumn('comparisons', 'weight_difference')) {
                $table->string('weight_difference')->nullable()->after('unit_difference');
            }
            if (!Schema::hasColumn('comparisons', 'per_item_weight_difference')) {
                $table->string('per_item_weight_difference')->nullable()->after('weight_difference');
            }
        });
    }

    public function down()
    {
        Schema::table('comparisons', function (Blueprint $table) {
            if (Schema::hasColumn('comparisons', 'detailed_differences')) {
                $table->dropColumn('detailed_differences');
            }
            if (Schema::hasColumn('comparisons', 'quantity_difference')) {
                $table->dropColumn('quantity_difference');
            }
            if (Schema::hasColumn('comparisons', 'unit_difference')) {
                $table->dropColumn('unit_difference');
            }
            if (Schema::hasColumn('comparisons', 'weight_difference')) {
                $table->dropColumn('weight_difference');
            }
            if (Schema::hasColumn('comparisons', 'per_item_weight_difference')) {
                $table->dropColumn('per_item_weight_difference');
            }
        });
    }
};
