.section {
margin: 20px 0;
padding: 15px;
border: 1px solid #e2e8f0;
}

.section h3 {
margin-top: 0;
color: #4338ca;
}

table {
width: 100%;
border-collapse: collapse;
}

th,
td {
padding: 8px;
text-align: right;
border-bottom: 1px solid #e2e8f0;
}

th {
font-weight: bold;
color: #475569;
}

.alert {
background: #fee2e2;
border: 1px solid #fecaca;
padding: 12px;
border-radius: 8px;
color: #991b1b;
}
</style>
</head>

<body>
    <div class="header">
        <h1>تقرير الفوارق</h1>
        <p>رقم الفاتورة: <strong>{{ $invoice->invoice_number }}</strong></p>
        <p>المورد: <strong>{{ $invoice->supplier_name }}</strong></p>
        <p>تاريخ التقرير: {{ date('Y-m-d H:i') }}</p>
    </div>

    @if($invoice->comparison)
        <div class="alert">
            <strong>⚠️ تم اكتشاف فوارق:</strong><br>
            {{ $invoice->comparison->discrepancies }}
        </div>

.section {
margin: 20px 0;
padding: 15px;
border: 1px solid #e2e8f0;
}

.section h3 {
margin-top: 0;
color: #4338ca;
}

table {
width: 100%;
border-collapse: collapse;
}

th,
td {
padding: 8px;
text-align: right;
border-bottom: 1px solid #e2e8f0;
}

th {
font-weight: bold;
color: #475569;
}

.alert {
background: #fee2e2;
border: 1px solid #fecaca;
padding: 12px;
border-radius: 8px;
color: #991b1b;
}
@font-face {
            font-family: 'Amiri';
            src: url(data:font/truetype;charset=utf-8;base64,{{ base64_encode(file_get_contents(public_path('fonts/Amiri-Regular.ttf'))) }}) format('truetype');
.section {
margin: 20px 0;
padding: 15px;
border: 1px solid #e2e8f0;
}

.section h3 {
margin-top: 0;
color: #4338ca;
}

table {
width: 100%;
border-collapse: collapse;
}

th,
td {
padding: 8px;
text-align: right;
border-bottom: 1px solid #e2e8f0;
}

th {
font-weight: bold;
color: #475569;
}

.alert {
        <h1>{{ ar('تقرير الفوارق') }}</h1>
        <p>{{ ar('رقم الفاتورة') }}: <strong>{{ $invoice->invoice_number }}</strong></p>
        <p>{{ ar('المورد') }}: <strong>{{ ar($invoice->supplier_name) }}</strong></p>
        <p>{{ ar('تاريخ التقرير') }}: {{ date('Y-m-d H:i') }}</p>
    </div>

    @if($invoice->comparison)
        <div class="alert">
            <strong>⚠️ {{ ar('تم اكتشاف فوارق') }}:</strong><br>
            {{ ar($invoice->comparison->discrepancies) }}
        </div>

        <div class="section">
            <h3>{{ ar('بيانات الطرف الأول (المرسل)') }}</h3>
            <table>
                <tr>
                    <th>{{ ar('الوزن الإجمالي') }}</th>
                    <td>{{ $invoice->party1Entry?->total_weight }} {{ ar('كجم') }}</td>
                </tr>
                <tr>
                    <th>{{ ar('الكمية') }}</th>
                    <td>{{ $invoice->party1Entry?->quantity }}</td>
                </tr>
                <tr>
                    <th>{{ ar('عدد القطع') }}</th>
                    <td>{{ $invoice->party1Entry?->pieces }}</td>
                </tr>
                <tr>
                    <th>{{ ar('تاريخ الشحنة') }}</th>
                    <td>{{ $invoice->party1Entry?->shipment_date?->format('Y-m-d H:i') }}</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <h3>{{ ar('بيانات الطرف الثاني (المستلم)') }}</h3>
            <table>
                <tr>
                    <th>{{ ar('الوزن الفعلي') }}</th>
                    <td>{{ $invoice->party2Entry?->total_weight }} {{ ar('كجم') }}</td>
                </tr>
                <tr>
                    <th>{{ ar('الكمية الفعلية') }}</th>
                    <td>{{ $invoice->party2Entry?->quantity }}</td>
                </tr>
                <tr>
                    <th>{{ ar('عدد القطع الفعلي') }}</th>
                    <td>{{ $invoice->party2Entry?->pieces }}</td>
                </tr>
                <tr>
                    <th>{{ ar('تاريخ الوصول') }}</th>
                    <td>{{ $invoice->party2Entry?->arrival_date?->format('Y-m-d H:i') }}</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <h3>{{ ar('تفاصيل الفوارق') }}</h3>
            <table>
                <tr>
                    <th>{{ ar('فرق الوزن') }}</th>
                    <td>{{ $invoice->comparison->weight_difference }} {{ ar('كجم') }}</td>
                </tr>
                <tr>
                    <th>{{ ar('فرق الكمية') }}</th>
                    <td>{{ $invoice->comparison->quantity_difference }}</td>
                </tr>
                <tr>
                    <th>{{ ar('فرق القطع') }}</th>
                    <td>{{ $invoice->comparison->pieces_difference }}</td>
                </tr>
                <tr>
                    <th>{{ ar('الحالة النهائية') }}</th>
                    <td><strong>{{ ar($invoice->status) }}</strong></td>
                </tr>
            </table>
        </div>
    @else
        <p>{{ ar('لا توجد بيانات مقارنة متاحة لهذه الفاتورة.') }}</p>
    @endif
</body>

</html>