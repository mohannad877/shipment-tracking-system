<?php

namespace App\Exports;

use App\Models\Invoice;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class InvoicesExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Invoice::with(['creator', 'party1Entry', 'party2Entry', 'comparison'])
            ->latest()
            ->get();
    }

    public function headings(): array
    {
        return [
            'رقم الفاتورة',
            'اسم المورد',
            'الحالة',
            'أنشئت بواسطة',
            'تاريخ الإنشاء',
            'تاريخ آخر تحديث',
            'ملاحظات الفوارق'
        ];
    }

    public function map($invoice): array
    {
        return [
            $invoice->invoice_number,
            $invoice->supplier_name,
            $invoice->status,
            $invoice->creator?->name ?? 'غير محدد',
            $invoice->created_at?->format('Y-m-d H:i'),
            $invoice->updated_at?->format('Y-m-d H:i'),
            $invoice->comparison?->discrepancies ?? '—'
        ];
    }
}
