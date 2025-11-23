<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // إضافة حالة under_review إلى ENUM في جدول الفواتير
        // نفترض استخدام MySQL مع عمود status من نوع ENUM
        DB::statement("
            ALTER TABLE invoices
            MODIFY status ENUM('pending','under_review','completed','mismatched','duplicate') DEFAULT 'pending'
        ");
    }

    public function down(): void
    {
        // إعادة العمود كما كان بدون under_review
        DB::statement("
            ALTER TABLE invoices
            MODIFY status ENUM('pending','completed','mismatched','duplicate') DEFAULT 'pending'
        ");
    }
};


