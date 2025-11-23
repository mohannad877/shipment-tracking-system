<x-app-layout title="أحدث العمليات">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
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
    </style>

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="margin: 0;">🗂 أحدث العمليات</h2>
            <a href="{{ route('dashboard.admin') }}" class="btn" style="background: #6b7280; text-decoration: none;">
                ← العودة للوحة التحكم
            </a>
        </div>

        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>المستخدم</th>
                        <th>العملية</th>
                        <th>الوصف</th>
                        <th>عنوان IP</th>
                        <th>التاريخ والوقت</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($auditLogs as $log)
                        <tr>
                            <td>{{ $log->user?->name ?? 'مستخدم غير معروف' }}</td>
                            <td>
                                @if($log->action === 'login')
                                    <span class="badge" style="background: #dbeafe; color: #1e40af;">تسجيل دخول</span>
                                @elseif($log->action === 'logout')
                                    <span class="badge" style="background: #fef3c7; color: #92400e;">تسجيل خروج</span>
                                @elseif($log->action === 'status_change')
                                    <span class="badge" style="background: #d1fae5; color: #065f46;">تغيير حالة</span>
                                @else
                                    <span class="badge" style="background: #e5e7eb; color: #374151;">{{ $log->action }}</span>
                                @endif
                            </td>
                            <td>{{ $log->description }}</td>
                            <td style="font-size: 13px; color: #6b7280;">{{ $log->ip_address }}</td>
                            <td style="font-size: 13px;">{{ optional($log->created_at)->translatedFormat('Y-m-d H:i:s') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #6b7280;">لم يتم تسجيل أي نشاط بعد.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($auditLogs->hasPages())
            <div style="margin-top: 20px;">
                {{ $auditLogs->links() }}
            </div>
        @endif
    </div>
</x-app-layout>