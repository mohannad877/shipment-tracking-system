<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('party1_entries', function (Blueprint $table) {
            $table->dateTime('shipment_date')->nullable()->after('notes');
            $table->dateTime('expected_arrival_date')->nullable()->after('shipment_date');
            $table->string('warehouse_location')->nullable()->after('expected_arrival_date');
        });

        Schema::table('party2_entries', function (Blueprint $table) {
            $table->dateTime('arrival_date')->nullable()->after('notes');
            $table->string('gate_name')->nullable()->after('arrival_date');
        });

        Schema::table('comparisons', function (Blueprint $table) {
            $table->boolean('date_match')->default(false)->after('pieces_match');
            $table->integer('date_difference')->default(0)->after('date_match');
        });
    }

    public function down(): void
    {
        Schema::table('party1_entries', function (Blueprint $table) {
            $table->dropColumn(['shipment_date', 'expected_arrival_date', 'warehouse_location']);
        });

        Schema::table('party2_entries', function (Blueprint $table) {
            $table->dropColumn(['arrival_date', 'gate_name']);
        });

        Schema::table('comparisons', function (Blueprint $table) {
            $table->dropColumn(['date_match', 'date_difference']);
        });
    }
};

