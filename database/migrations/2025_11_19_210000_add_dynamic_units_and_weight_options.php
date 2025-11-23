<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // تحديث party1_entries
        Schema::table('party1_entries', function (Blueprint $table) {
            $table->string('quantity_unit', 50)->default('piece')->after('quantity'); // حبة، كرتون، حاوية، علبة
            $table->enum('weight_calculation_type', ['per_item', 'total'])->default('total')->after('quantity_unit'); // وزن كل صنف أو وزن كلي
            $table->decimal('weight_per_item', 10, 2)->nullable()->after('weight_calculation_type'); // وزن كل صنف (إن كان محسوباً)
        });
        
        // إعادة تسمية عمود الوزن
        Schema::table('party1_entries', function (Blueprint $table) {
            $table->renameColumn('weight', 'total_weight');
        });

        // تحديث party2_entries
        Schema::table('party2_entries', function (Blueprint $table) {
            $table->string('quantity_unit', 50)->default('piece')->after('quantity');
            $table->enum('weight_calculation_type', ['per_item', 'total'])->default('total')->after('quantity_unit');
            $table->decimal('weight_per_item', 10, 2)->nullable()->after('weight_calculation_type');
            $table->renameColumn('weight', 'total_weight');
        });

        // تحديث users لإضافة is_active
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('role');
            $table->timestamp('last_login_at')->nullable()->after('is_active');
        });

        // إنشاء جدول التنبيهات
        Schema::create('alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('type', ['mismatch', 'warning', 'info', 'error'])->default('warning');
            $table->string('title');
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'is_read']);
            $table->index(['invoice_id', 'type']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('alerts');
        
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'last_login_at']);
        });

        Schema::table('party2_entries', function (Blueprint $table) {
            $table->renameColumn('total_weight', 'weight');
            $table->dropColumn(['quantity_unit', 'weight_calculation_type', 'weight_per_item']);
        });

        Schema::table('party1_entries', function (Blueprint $table) {
            $table->renameColumn('total_weight', 'weight');
            $table->dropColumn(['quantity_unit', 'weight_calculation_type', 'weight_per_item']);
        });
    }
};

