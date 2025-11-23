<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('party2_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->onDelete('cascade');
            $table->decimal('weight', 10, 2);
            $table->integer('quantity');
            $table->integer('pieces');
            $table->string('driver_name')->nullable();
            $table->string('vehicle_number')->nullable();
            $table->string('attachment')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index('invoice_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('party2_entries');
    }
};