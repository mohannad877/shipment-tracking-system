<x-app-layout title="تفاصيل الفاتورة - {{ $invoice->invoice_number }}">
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;margin-bottom:24px;">
            <h2 style="margin:0;">📄 تفاصيل الفاتورة: {{ $invoice->invoice_number }}</h2>
            <div style="display:flex;gap:10px;">
                @if($invoice->status === 'mismatched')
                    <a href="{{ route('reports.discrepancy', $invoice->invoice_number) }}" class="btn"
                        style="background:#dc2626;text-decoration:none;font-size:14px;padding:8px 16px;">طباعة تقرير
                        الفوارق</a>
                    <a href="{{ route('export.discrepancy.pdf', $invoice->invoice_number) }}" class="btn"
                        style="background:#7c2d12;text-decoration:none;font-size:14px;padding:8px 16px;">📄 تصدير PDF</a>
                @endif
                <a href="{{ route('dashboard.admin') }}" class="btn"
                    style="background:#64748b;text-decoration:none;font-size:14px;padding:8px 16px;">&larr; العودة للوحة
                    التحكم</a>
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
                    <tr>
                        <td style="padding:8px 0;font-weight:600;">أنشئت بواسطة:</td>
                        <td style="padding:8px 0;">{{ $invoice->creator?->name ?? 'غير محدد' }}</td>
                    </tr>
                    <tr>
                        <td style="padding:8px 0;font-weight:600;">تاريخ الإنشاء:</td>
                        <td style="padding:8px 0;">{{ optional($invoice->created_at)->translatedFormat('Y-m-d H:i') }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:8px 0;font-weight:600;">آخر تحديث:</td>
                        <td style="padding:8px 0;">{{ optional($invoice->updated_at)->translatedFormat('Y-m-d H:i') }}
                        </td>
                    </tr>
                </table>
            </div>

            @if($invoice->comparison)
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
                            <td style="padding:8px 0;font-weight:600;">عدد القطع متطابق:</td>
                            <td style="padding:8px 0;">
                                @if($invoice->comparison->pieces_match)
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
                        <tr>
                            <td style="padding:8px 0;font-weight:600;">التاريخ متطابق:</td>
                            <td style="padding:8px 0;">
                                @if($invoice->comparison->date_match)
                                    <span style="color:#16a34a;">✓ نعم</span>
                                @else
                                    <span style="color:#dc2626;">✗ لا</span>
                                @endif
                            </td>
                        </tr>
                        @if($invoice->comparison->discrepancies)
                            <tr>
                                <td style="padding:8px 0;font-weight:600;">الملاحظات:</td>
                                <td style="padding:8px 0;color:#dc2626;">{{ $invoice->comparison->discrepancies }}</td>
                            </tr>
                        @endif
                    </table>
                </div>
            @endif
        </div>

        @if($invoice->party1Entry)
            <div class="card" style="margin-top:24px;">
                <h3 style="margin-top:0;color:#4338ca;">بيانات الطرف الأول</h3>
                <table style="width:100%;border-collapse:collapse;">
                    <tr>
                        <td style="padding:8px 0;font-weight:600;">طريقة حساب الوزن:</td>
                        <td style="padding:8px 0;">
                            @if($invoice->party1Entry->weight_calculation_type === 'per_item')
                                وزن كل صنف
                            @else
                                وزن إجمالي
                            @endif
                        </td>
                        <td style="padding:8px 0;font-weight:600;">وحدة القياس:</td>
                        <td style="padding:8px 0;">{{ $invoice->party1Entry->quantity_unit_name }}</td>
                    </tr>
                    <tr>
                        <td style="padding:8px 0;font-weight:600;">
                            @if($invoice->party1Entry->weight_calculation_type === 'per_item')
                                وزن كل صنف:
                            @else
                                الوزن الإجمالي:
                            @endif
                        </td>
                        <td style="padding:8px 0;">{{ $invoice->party1Entry->total_weight }} كجم</td>
                        <td style="padding:8px 0;font-weight:600;">الكمية:</td>
                        <td style="padding:8px 0;">{{ $invoice->party1Entry->quantity }}</td>
                    </tr>
                    <tr>
                        <td style="padding:8px 0;font-weight:600;">عدد القطع:</td>
                        <td style="padding:8px 0;">{{ $invoice->party1Entry->pieces }}</td>
                        <td style="padding:8px 0;font-weight:600;">موقع التخزين:</td>
                        <td style="padding:8px 0;">{{ $invoice->party1Entry->warehouse_location ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td style="padding:8px 0;font-weight:600;">تاريخ الإنشاء:</td>
                        <td style="padding:8px 0;">
                            {{ optional($invoice->party1Entry->shipment_date)->translatedFormat('Y-m-d H:i') }}</td>
                        <td style="padding:8px 0;font-weight:600;">الموعد المتوقع:</td>
                        <td style="padding:8px 0;">
                            {{ optional($invoice->party1Entry->expected_arrival_date)->translatedFormat('Y-m-d H:i') }}</td>
                    </tr>
                    @if($invoice->party1Entry->notes)
                        <tr>
                            <td style="padding:8px 0;font-weight:600;">الملاحظات:</td>
                            <td colspan="3" style="padding:8px 0;">{{ $invoice->party1Entry->notes }}</td>
                        </tr>
                    @endif
                </table>
            </div>
        @endif

        @if($invoice->party2Entry)
            <div class="card" style="margin-top:24px;">
                <h3 style="margin-top:0;color:#4338ca;">بيانات الطرف الثاني</h3>
                <table style="width:100%;border-collapse:collapse;">
                    <tr>
                        <td style="padding:8px 0;font-weight:600;">طريقة حساب الوزن:</td>
                        <td style="padding:8px 0;">
                            @if($invoice->party2Entry->weight_calculation_type === 'per_item')
                                وزن كل صنف
                            @else
                                وزن إجمالي
                            @endif
                        </td>
                        <td style="padding:8px 0;font-weight:600;">وحدة القياس:</td>
                        <td style="padding:8px 0;">{{ $invoice->party2Entry->quantity_unit_name }}</td>
                    </tr>
                    <tr>
                        <td style="padding:8px 0;font-weight:600;">
                            @if($invoice->party2Entry->weight_calculation_type === 'per_item')
                                وزن كل صنف:
                            @else
                                الوزن الفعلي:
                            @endif
                        </td>
                        <td style="padding:8px 0;">{{ $invoice->party2Entry->total_weight }} كجم</td>
                        <td style="padding:8px 0;font-weight:600;">الكمية الفعلية:</td>
                        <td style="padding:8px 0;">{{ $invoice->party2Entry->quantity }}</td>
                    </tr>
                    <tr>
                        <td style="padding:8px 0;font-weight:600;">عدد القطع:</td>
                        <td style="padding:8px 0;">{{ $invoice->party2Entry->pieces }}</td>
                        <td style="padding:8px 0;font-weight:600;">اسم السائق:</td>
                        <td style="padding:8px 0;">{{ $invoice->party2Entry->driver_name ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td style="padding:8px 0;font-weight:600;">رقم المركبة:</td>
                        <td style="padding:8px 0;">{{ $invoice->party2Entry->vehicle_number ?? '—' }}</td>
                        <td style="padding:8px 0;font-weight:600;">اسم البوابة:</td>
                        <td style="padding:8px 0;">{{ $invoice->party2Entry->gate_name ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td style="padding:8px 0;font-weight:600;">تاريخ الوصول:</td>
                        <td style="padding:8px 0;">
                            {{ optional($invoice->party2Entry->arrival_date)->translatedFormat('Y-m-d H:i') }}</td>
                        <td style="padding:8px 0;"></td>
                        <td style="padding:8px 0;"></td>
                    </tr>
                    @if($invoice->party2Entry->notes)
                        <tr>
                            <td style="padding:8px 0;font-weight:600;">الملاحظات:</td>
                            <td colspan="3" style="padding:8px 0;">{{ $invoice->party2Entry->notes }}</td>
                        </tr>
                    @endif
                </table>
            </div>
        @endif

        @if(!$invoice->party2Entry)
            <div class="card" style="margin-top:24px;background:#fff7ed;border-color:#f97316;">
                <h3 style="margin-top:0;color:#c2410c;">⚠️ تنبيه</h3>
                <p>هذه الفاتورة لا تزال بانتظار إدخال بيانات الطرف الثاني.</p>
            </div>
        @endif

        <div class="card" style="margin-top:24px;">
            <h3 style="margin-top:0;color:#4338ca;">⚙️ تحديث حالة الفاتورة</h3>
            <form method="POST" action="{{ route('dashboard.admin.invoices.update-status', $invoice->invoice_number) }}"
                style="display:flex;flex-wrap:wrap;gap:16px;align-items:end;">
                @csrf
                @method('PUT')
                <div>
                    <label for="status">الحالة الجديدة</label>
                    <select id="status" name="status" required
                        style="padding:8px;border:1px solid #d1d5db;border-radius:4px;">
                        <option value="pending" {{ $invoice->status === 'pending' ? 'selected' : '' }}>قيد الانتظار
                        </option>
                        <option value="completed" {{ $invoice->status === 'completed' ? 'selected' : '' }}>مكتمل</option>
                        <option value="mismatched" {{ $invoice->status === 'mismatched' ? 'selected' : '' }}>غير متطابق
                        </option>
                    </select>
                </div>
                <button type="submit" class="btn" style="height:fit-content;">تحديث الحالة</button>
            </form>
        </div>
    </div>
</x-app-layout>