<x-app-layout title="تقرير الانحرافات - {{ $invoice->invoice_number }}">
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;margin-bottom:24px;">
            <h2 style="margin:0;">📊 تقرير الانحرافات: {{ $invoice->invoice_number }}</h2>
            <div style="display:flex;gap:8px;">
                <button onclick="window.print()" class="btn" style="background:#64748b;text-decoration:none;font-size:14px;padding:8px 16px;">طباعة التقرير</button>
                <a href="{{ route('dashboard.admin') }}" class="btn" style="background:#64748b;text-decoration:none;font-size:14px;padding:8px 16px;">&larr; العودة للوحة التحكم</a>
            </div>
        </div>

        <div class="grid two">
            <div>
                <h3 style="margin-top:0;color:#4338ca;">معلومات الفاتورة</h3>
                <table style="width:100%;border-collapse:collapse;">
                    <tr>
                        <td style="padding:8px 0;font-weight:600;">رقم الفاتورة:</td>
                        <td style="padding:8px 0;">{{ $invoice->invoice_number }}</td>
                    </tr>
                    <tr>
                        <td style="padding:8px 0;font-weight:600;">اسم المورد:</td>
                        <td style="padding:8px 0;">{{ $invoice->supplier_name }}</td>
                    </tr>
                    <tr>
                        <td style="padding:8px 0;font-weight:600;">الحالة:</td>
                        <td style="padding:8px 0;">
                            <span class="badge {{ $invoice->status }}">{{ $invoice->status }}</span>
                        </td>
                    </tr>
                </table>
            </div>

            <div>
                <h3 style="margin-top:0;color:#4338ca;">نتائج المقارنة</h3>
                <table style="width:100%;border-collapse:collapse;">
                    <tr>
                        <td style="padding:8px 0;font-weight:600;">الوزن متطابق:</td>
                        <td style="padding:8px 0;">
                            @if($invoice->comparison->weight_match)
                                <span style="color:#16a34a;">✓ نعم</span>
                            @else
                                <span style="color:#dc2626;">✗ لا</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:8px 0;font-weight:600;">الكمية متطابقة:</td>
                        <td style="padding:8px 0;">
                            @if($invoice->comparison->quantity_match)
                                <span style="color:#16a34a;">✓ نعم</span>
                            @else
                                <span style="color:#dc2626;">✗ لا</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:8px 0;font-weight:600;">الوحدة متطابقة:</td>
                        <td style="padding:8px 0;">
                            @if($invoice->comparison->unit_match)
                                <span style="color:#16a34a;">✓ نعم</span>
                            @else
                                <span style="color:#dc2626;">✗ لا</span>
                            @endif
                        </td>
                    </tr>
                    @if($invoice->comparison->detailed_differences)
                    <tr>
                        <td style="padding:8px 0;font-weight:600;">التفاصيل:</td>
                        <td style="padding:8px 0;color:#dc2626;">{{ $invoice->comparison->detailed_differences }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>

        <div class="card" style="margin-top:24px;">
            <h3 style="margin-top:0;color:#4338ca;">مقارنة التفاصيل</h3>
            <div style="overflow-x:auto;">
                <table style="width:100%;border-collapse:collapse;">
                    <thead>
                        <tr style="background:#f1f5f9;">
                            <th style="padding:12px 8px;text-align:right;border:1px solid #cbd5e1;">البند</th>
                            <th style="padding:12px 8px;text-align:center;border:1px solid #cbd5e1;">الطرف الأول</th>
                            <th style="padding:12px 8px;text-align:center;border:1px solid #cbd5e1;">الطرف الثاني</th>
                            <th style="padding:12px 8px;text-align:center;border:1px solid #cbd5e1;">الفرق</th>
                            <th style="padding:12px 8px;text-align:center;border:1px solid #cbd5e1;">الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="padding:8px;border:1px solid #cbd5e1;">وحدة القياس</td>
                            <td style="padding:8px;text-align:center;border:1px solid #cbd5e1;">{{ $invoice->party1Entry->quantity_unit_name }}</td>
                            <td style="padding:8px;text-align:center;border:1px solid #cbd5e1;">{{ $invoice->party2Entry->quantity_unit_name }}</td>
                            <td style="padding:8px;text-align:center;border:1px solid #cbd5e1;">
                                @if($invoice->comparison->unit_match)
                                    0
                                @else
                                    ≠
                                @endif
                            </td>
                            <td style="padding:8px;text-align:center;border:1px solid #cbd5e1;">
                                @if($invoice->comparison->unit_match)
                                    <span style="color:#16a34a;">متطابق</span>
                                @else
                                    <span style="color:#dc2626;">غير متطابق</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="padding:8px;border:1px solid #cbd5e1;">الكمية</td>
                            <td style="padding:8px;text-align:center;border:1px solid #cbd5e1;">{{ $invoice->party1Entry->quantity }}</td>
                            <td style="padding:8px;text-align:center;border:1px solid #cbd5e1;">{{ $invoice->party2Entry->quantity }}</td>
                            <td style="padding:8px;text-align:center;border:1px solid #cbd5e1;">
                                @if($invoice->comparison->quantity_match)
                                    0
                                @else
                                    {{ abs($invoice->party1Entry->quantity - $invoice->party2Entry->quantity) }}
                                @endif
                            </td>
                            <td style="padding:8px;text-align:center;border:1px solid #cbd5e1;">
                                @if($invoice->comparison->quantity_match)
                                    <span style="color:#16a34a;">متطابق</span>
                                @else
                                    <span style="color:#dc2626;">غير متطابق</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="padding:8px;border:1px solid #cbd5e1;">الوزن</td>
                            <td style="padding:8px;text-align:center;border:1px solid #cbd5e1;">{{ $invoice->party1Entry->total_weight }} كجم</td>
                            <td style="padding:8px;text-align:center;border:1px solid #cbd5e1;">{{ $invoice->party2Entry->total_weight }} كجم</td>
                            <td style="padding:8px;text-align:center;border:1px solid #cbd5e1;">
                                @if($invoice->comparison->weight_match)
                                    0
                                @else
                                    {{ abs($invoice->party1Entry->total_weight - $invoice->party2Entry->total_weight) }} كجم
                                @endif
                            </td>
                            <td style="padding:8px;text-align:center;border:1px solid #cbd5e1;">
                                @if($invoice->comparison->weight_match)
                                    <span style="color:#16a34a;">متطابق</span>
                                @else
                                    <span style="color:#dc2626;">غير متطابق</span>
                                @endif
                            </td>
                        </tr>
                        @if($invoice->party1Entry->weight_calculation_type === 'per_item' && $invoice->party2Entry->weight_calculation_type === 'per_item')
                        <tr>
                            <td style="padding:8px;border:1px solid #cbd5e1;">الوزن لكل صنف</td>
                            <td style="padding:8px;text-align:center;border:1px solid #cbd5e1;">{{ $invoice->party1Entry->weight_per_item }} كجم</td>
                            <td style="padding:8px;text-align:center;border:1px solid #cbd5e1;">{{ $invoice->party2Entry->weight_per_item }} كجم</td>
                            <td style="padding:8px;text-align:center;border:1px solid #cbd5e1;">
                                @if(isset($invoice->comparison->per_item_weight_difference))
                                    {{ $invoice->comparison->per_item_weight_difference }}
                                @else
                                    0
                                @endif
                            </td>
                            <td style="padding:8px;text-align:center;border:1px solid #cbd5e1;">
                                @if(isset($invoice->comparison->per_item_weight_difference) && $invoice->comparison->per_item_weight_difference === 'match')
                                    <span style="color:#16a34a;">متطابق</span>
                                @else
                                    <span style="color:#dc2626;">غير متطابق</span>
                                @endif
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Simple print functionality
        function printReport() {
            window.print();
        }
    </script>

    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            .card, .card * {
                visibility: visible;
            }
            .card {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
        }
    </style>
</x-app-layout>