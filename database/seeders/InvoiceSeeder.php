<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\Party1Entry;
use App\Models\Party2Entry;
use App\Models\Comparison;
use App\Models\User;
use Illuminate\Database\Seeder;

class InvoiceSeeder extends Seeder
{
    public function run()
    {
        // جلب المستخدمين
        $party1User = User::where('email', 'party1@system.com')->first();
        $party2User = User::where('email', 'party2@system.com')->first();

        // فاتورة متطابقة تماماً
        $invoice1 = Invoice::create([
            'invoice_number' => 'INV-2024-001',
            'supplier_name' => 'شركة الأمل للمواد',
            'status' => 'completed',
            'created_by' => $party1User->id,
            'notes' => 'فاتورة تجريبية - متطابقة',
        ]);

        Party1Entry::create([
            'invoice_id' => $invoice1->id,
            'total_weight' => 150.50, // غير من weight إلى total_weight
            'quantity' => 100,
            'quantity_unit' => 'carton',
            'weight_calculation_type' => 'total',
            'pieces' => 50,
            'notes' => 'البيانات المدخلة من قسم المشتريات',
        ]);

        Party2Entry::create([
            'invoice_id' => $invoice1->id,
            'total_weight' => 150.50, // غير من weight إلى total_weight
            'quantity' => 100,
            'quantity_unit' => 'carton', 
            'weight_calculation_type' => 'total',
            'pieces' => 50,
            'driver_name' => 'سعيد أحمد',
            'vehicle_number' => 'ABC-123',
            'notes' => 'تم الاستلام بدون مشاكل',
        ]);

        Comparison::create([
            'invoice_id' => $invoice1->id,
            'weight_match' => true,
            'quantity_match' => true,
            'pieces_match' => true,
            'weight_difference' => 0,
            'quantity_difference' => 0,
            'overall_status' => 'matched',
            'discrepancies' => null,
        ]);

        // فاتورة غير متطابقة
        $invoice2 = Invoice::create([
            'invoice_number' => 'INV-2024-002',
            'supplier_name' => 'مؤسسة النور للتجارة',
            'status' => 'mismatched',
            'created_by' => $party1User->id,
            'notes' => 'فاتورة تجريبية - غير متطابقة',
        ]);

        Party1Entry::create([
            'invoice_id' => $invoice2->id,
            'total_weight' => 200.00, // غير من weight إلى total_weight
            'quantity' => 150,
            'quantity_unit' => 'carton',
            'weight_calculation_type' => 'total',
            'pieces' => 75,
            'notes' => 'بيانات الطرف الأول',
        ]);

        Party2Entry::create([
            'invoice_id' => $invoice2->id,
            'total_weight' => 195.50, // غير من weight إلى total_weight
            'quantity' => 148,
            'quantity_unit' => 'carton',
            'weight_calculation_type' => 'total',
            'pieces' => 75,
            'driver_name' => 'خالد محمد',
            'vehicle_number' => 'XYZ-789',
            'notes' => 'نقص في الوزن والكمية',
        ]);

        Comparison::create([
            'invoice_id' => $invoice2->id,
            'weight_match' => false,
            'quantity_match' => false,
            'pieces_match' => true,
            'weight_difference' => -4.50,
            'quantity_difference' => -2,
            'overall_status' => 'mismatched',
            'discrepancies' => 'نقص في الوزن 4.5 كجم ونقص في الكمية 2 وحدة',
        ]);

        // فاتورة معلقة (بيانات طرف أول فقط)
        $invoice3 = Invoice::create([
            'invoice_number' => 'INV-2024-003',
            'supplier_name' => 'شركة المستقبل للمواد',
            'status' => 'pending',
            'created_by' => $party1User->id,
            'notes' => 'فاتورة معلقة - في انتظار الطرف الثاني',
        ]);

        Party1Entry::create([
            'invoice_id' => $invoice3->id,
            'total_weight' => 300.25, // غير من weight إلى total_weight
            'quantity' => 200,
            'quantity_unit' => 'carton',
            'weight_calculation_type' => 'total',
            'pieces' => 100,
            'notes' => 'في انتظار استلام البضاعة',
        ]);

        $this->command->info('✅ تم إنشاء 3 فواتير تجريبية');
        $this->command->info('📦 INV-2024-001 - متطابقة تماماً');
        $this->command->info('📦 INV-2024-002 - غير متطابقة');
        $this->command->info('📦 INV-2024-003 - معلقة');
    }
}