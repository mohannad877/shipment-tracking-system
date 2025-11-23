<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ ar('قائمة الفواتير') }}</title>
</head>
<body style="font-family: 'Amiri', sans-serif; direction: rtl; text-align: right;">
    <h1 style="text-align: center; color: #0f172a; font-weight: normal;">{{ ar('قائمة الفواتير') }}</h1>
    <p>{{ ar('تاريخ التصدير') }}: {{ date('Y-m-d H:i') }}</p>

    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: right; background-color: #4338ca; color: white; font-weight: normal;">{{ ar('رقم الفاتورة') }}</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: right; background-color: #4338ca; color: white; font-weight: normal;">{{ ar('اسم المورد') }}</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: right; background-color: #4338ca; color: white; font-weight: normal;">{{ ar('الحالة') }}</th>
                <!-- <th style="border: 1px solid #ddd; padding: 8px; text-align: right; background-color: #4338ca; color: white; font-weight: normal;">{{ ar('أنشئت بواسطة') }}</th> -->
                <th style="border: 1px solid #ddd; padding: 8px; text-align: right; background-color: #4338ca; color: white; font-weight: normal;">{{ ar('تاريخ الإنشاء') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoices as $invoice)
                <tr>
                    <td style="border: 1px solid #ddd; padding: 8px; text-align: right;">{{ $invoice->invoice_number }}</td>
                    <td style="border: 1px solid #ddd; padding: 8px; text-align: right;">{{ ar($invoice->supplier_name) }}</td>
                    <td style="border: 1px solid #ddd; padding: 8px; text-align: right;">
                        @php
                            $bg = match($invoice->status) {
                                'pending' => '#fff7ed',
                                'completed' => '#ecfdf5',
                                'mismatched' => '#fee2e2',
                                default => '#ffffff'
                            };
                            $color = match($invoice->status) {
                                'pending' => '#c2410c',
                                'completed' => '#047857',
                                'mismatched' => '#b91c1c',
                                default => '#000000'
                            };
                        @endphp
                        <span style="padding: 4px 8px; border-radius: 4px; font-size: 12px; background-color: {{ $bg }}; color: {{ $color }};">{{ ar($invoice->status) }}</span>
                    </td>
                    <!-- <td style="border: 1px solid #ddd; padding: 8px; text-align: right;">{{ ar($invoice->creator?->name ?? 'غير محدد') }}</td> -->
                    <td style="border: 1px solid #ddd; padding: 8px; text-align: right;">{{ $invoice->created_at?->format('Y-m-d H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>