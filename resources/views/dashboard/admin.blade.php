<x-app-layout title="لوحة المدير">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            border: 1px solid #e2e8f0;
            text-align: right;
        }
        th {
            background: #f8fafc;
            font-weight: 600;
            color: #64748b;
        }
        .badge {
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        .badge.pending { background: #fef3c7; color: #92400e; }
        .badge.under_review { background: #dbeafe; color: #1e40af; }
        .badge.completed { background: #d1fae5; color: #065f46; }
        .badge.mismatched { background: #fecaca; color: #991b1b; }
        .badge.duplicate { background: #e9d5ff; color: #6b21a8; }
    </style>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 24px; margin-bottom: 24px;">
        @foreach ([
            ['label' => 'إجمالي الفواتير', 'value' => $stats['total_invoices'], 'color' => '#4338ca'],
            ['label' => 'فواتير مكتملة', 'value' => $stats['completed_invoices'], 'color' => '#16a34a'],
            ['label' => 'فواتير معلقة', 'value' => $stats['pending_invoices'], 'color' => '#f97316'],
            ['label' => 'غير متطابقة', 'value' => $stats['mismatched_invoices'], 'color' => '#dc2626'],
        ] as $card)
            <div class="card" style="border-top:6px solid {{ $card['color'] }}; margin-bottom: 0;">
                <div style="color:#6b7280;font-size:14px;">{{ $card['label'] }}</div>
                <div style="font-size:34px;font-weight:700;margin-top:6px;">{{ $card['value'] }}</div>
            </div>
        @endforeach
    </div>



    <!-- Charts Section -->
    <div class="grid two" style="margin-bottom:24px;">
        <div class="card" style="padding:18px;">
            <h3 style="margin-top:0;margin-bottom:14px;font-size:17px;">📊 توزيع حالات الفواتير</h3>
            <div style="height:280px;position:relative;">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
        <div class="card" style="padding:18px;">
            <h3 style="margin-top:0;margin-bottom:14px;font-size:17px;">📈 حجم الشحنات الأسبوعي</h3>
            <div style="height:280px;position:relative;">
                <canvas id="volumeChart"></canvas>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Status Chart
            const statusCtx = document.getElementById('statusChart').getContext('2d');
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode(array_keys($invoiceStatusDistribution)) !!},
                    datasets: [{
                        data: {!! json_encode(array_values($invoiceStatusDistribution)) !!},
                        backgroundColor: ['#f97316', '#16a34a', '#dc2626', '#4338ca', '#6b7280'],
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { font: { size: 12 } } }
                    }
                }
            });

            // Volume Chart
            const volumeCtx = document.getElementById('volumeChart').getContext('2d');
            new Chart(volumeCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode(array_keys($weeklyShipmentVolume)) !!},
                    datasets: [{
                        label: 'عدد الشحنات',
                        data: {!! json_encode(array_values($weeklyShipmentVolume)) !!},
                        backgroundColor: '#4338ca',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 12 } } },
                        x: { ticks: { font: { size: 12 } } }
                    }
                }
            });
        });
    </script>

    <div class="card">
        <h2 style="margin-top:0;">🔍 أحدث الفواتير</h2>

        <!-- Search Form -->
        <form method="GET" action="{{ route('dashboard.admin') }}" style="margin-bottom: 20px; display: flex; gap: 10px; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 200px;">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="بحث برقم الفاتورة أو اسم المورد..." style="width: 100%;">
            </div>
            <div style="width: 150px;">
                <select name="status" style="width: 100%;">
                    <option value="all">كل الحالات</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>معلق</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>مكتمل</option>
                    <option value="mismatched" {{ request('status') == 'mismatched' ? 'selected' : '' }}>غير متطابق</option>
                </select>
            </div>
            <button type="submit" class="btn" style="width: auto;">بحث</button>
            @if(request()->has('search') || request()->has('status'))
                <a href="{{ route('dashboard.admin') }}" class="btn" style="background: #6b7280; width: auto; text-decoration: none; text-align: center; line-height: 40px;">إلغاء</a>
            @endif
        </form>

        <!-- Export Buttons -->
        <div style="margin-bottom: 20px; display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
            <a href="{{ route('export.invoices.pdf') }}" class="btn" style="background: #dc2626; text-decoration: none; justify-content: center;">📄 تصدير PDF</a>
            <a href="{{ route('export.invoices.excel') }}" class="btn" style="background: #16a34a; text-decoration: none; justify-content: center;">📊 تصدير Excel</a>
        </div>

        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>رقم الفاتورة</th>
                        <th>المورد</th>
                        <th>الحالة</th>
                        <th>أنشئت بواسطة</th>
                        <th>آخر تحديث</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentInvoices as $invoice)
                        <tr>
                            <td>
                                <a href="{{ route('dashboard.admin.invoices.show', $invoice->invoice_number) }}" style="color:#4338ca;text-decoration:none;">
                                    {{ $invoice->invoice_number }}
                                </a>
                            </td>
                            <td>{{ $invoice->supplier_name }}</td>
                            <td>
                                <span class="badge {{ $invoice->getRawOriginal('status') }}">{{ $invoice->status }}</span>
                            </td>
                            <td>{{ $invoice->creator?->name ?? 'غير محدد' }}</td>
                            <td>{{ optional($invoice->updated_at)->translatedFormat('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">لا توجد بيانات لعرضها حالياً</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h3 style="margin-top:0;">❗️ فواتير تحتاج متابعة</h3>
        @forelse ($mismatchedInvoices as $invoice)
            <div style="padding:12px 0;border-bottom:1px solid #e5e7eb;">
                <div style="font-weight:600;">{{ $invoice->invoice_number }}</div>
                <div style="font-size:14px;color:#6b7280;">
                    {{ $invoice->supplier_name }} • {{ $invoice->comparison?->discrepancies ?? 'غياب بيانات المقارنة' }}
                </div>
            </div>
        @empty
            <p style="color:#6b7280;">لا توجد فواتير غير متطابقة حالياً.</p>
        @endforelse
    </div>

    <div class="card" style="margin-top:24px;">
        <h3 style="margin-top:0;margin-bottom:16px;font-size:18px;">⚙️ إعدادات النظام</h3>
        <div style="display:grid;grid-template-columns:repeat(4, 1fr);gap:12px;">
            <div style="padding:12px;border:1px solid #e5e7eb;border-radius:8px;text-align:center;transition:all 0.2s;cursor:pointer;" onmouseover="this.style.borderColor='#4338ca';this.style.boxShadow='0 2px 8px rgba(67,56,202,0.1)'" onmouseout="this.style.borderColor='#e5e7eb';this.style.boxShadow='none'" onclick="window.location.href='{{ route('settings.edit') }}'">
                <div style="font-size:24px;margin-bottom:8px;">📧</div>
                <h4 style="margin:0 0 4px;font-size:14px;">البريد الإلكتروني</h4>
                <p style="font-size:11px;color:#6b7280;margin:0;">إعدادات SMTP</p>
            </div>
            <div style="padding:12px;border:1px solid #e5e7eb;border-radius:8px;text-align:center;transition:all 0.2s;cursor:pointer;" onmouseover="this.style.borderColor='#4338ca';this.style.boxShadow='0 2px 8px rgba(67,56,202,0.1)'" onmouseout="this.style.borderColor='#e5e7eb';this.style.boxShadow='none'" onclick="window.location.href='{{ route('users.index') }}'">
                <div style="font-size:24px;margin-bottom:8px;">👥</div>
                <h4 style="margin:0 0 4px;font-size:14px;">إدارة المستخدمين</h4>
                <p style="font-size:11px;color:#6b7280;margin:0;">الصلاحيات والحسابات</p>
            </div>
            <div style="padding:12px;border:1px solid #e5e7eb;border-radius:8px;text-align:center;transition:all 0.2s;cursor:pointer;" onmouseover="this.style.borderColor='#4338ca';this.style.boxShadow='0 2px 8px rgba(67,56,202,0.1)'" onmouseout="this.style.borderColor='#e5e7eb';this.style.boxShadow='none'" onclick="window.scrollTo(0, 0)">
                <div style="font-size:24px;margin-bottom:8px;">📊</div>
                <h4 style="margin:0 0 4px;font-size:14px;">تصدير البيانات</h4>
                <p style="font-size:11px;color:#6b7280;margin:0;">PDF & Excel</p>
            </div>
            <div style="padding:12px;border:1px solid #e5e7eb;border-radius:8px;text-align:center;transition:all 0.2s;cursor:pointer;" onmouseover="this.style.borderColor='#4338ca';this.style.boxShadow='0 2px 8px rgba(67,56,202,0.1)'" onmouseout="this.style.borderColor='#e5e7eb';this.style.boxShadow='none'" onclick="window.location.href='{{ route('audit-logs.index') }}'">
                <div style="font-size:24px;margin-bottom:8px;">🗂</div>
                <h4 style="margin:0 0 4px;font-size:14px;">أحدث العمليات</h4>
                <p style="font-size:11px;color:#6b7280;margin:0;">سجل النشاطات</p>
            </div>
        </div>
    </div>

</x-app-layout>

