<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('comparisons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->onDelete('cascade');
            $table->boolean('weight_match')->default(false);
            $table->boolean('quantity_match')->default(false);
            $table->boolean('pieces_match')->default(false);
            $table->decimal('weight_difference', 10, 2)->default(0);
            $table->integer('quantity_difference')->default(0);
            $table->enum('overall_status', ['matched', 'mismatched', 'pending'])->default('pending');
            $table->text('discrepancies')->nullable();
            $table->timestamps();
            
            $table->unique('invoice_id');
            $table->index('overall_status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('comparisons');
    }
};