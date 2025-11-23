<x-app-layout title="لوحة التحكم الرئيسية">
    <div class="card">
        <h2 style="margin-top:0;">مرحباً بك في نظام تتبع الشحنات</h2>
        <p style="color:#6b7280;margin-bottom:24px;">اختر الخدمة التي تريد الوصول إليها من القائمة أدناه.</p>

        <div class="grid two">
            @if(auth()->user()->isAdmin())
                <div style="border:1px solid #e2e8f0;border-radius:16px;padding:20px;transition:all 0.2s;cursor:pointer;"
                    onclick="window.location='{{ route('dashboard.admin') }}'"
                    onmouseover="this.style.borderColor='#4338ca';this.style.background='#f5f3ff'"
                    onmouseout="this.style.borderColor='#e2e8f0';this.style.background='transparent'">
                    <h3 style="margin:0 0 8px;color:#4338ca;">👑 لوحة المدير العام</h3>
                    <p style="margin:0;font-size:14px;color:#6b7280;">إدارة الفواتير، المستخدمين، والتقارير الشاملة.</p>
                </div>
            @endif

            @if(auth()->user()->isParty1() || auth()->user()->isAdmin())
                <div style="border:1px solid #e2e8f0;border-radius:16px;padding:20px;transition:all 0.2s;cursor:pointer;"
                    onclick="window.location='{{ route('dashboard.party1') }}'"
                    onmouseover="this.style.borderColor='#4338ca';this.style.background='#f5f3ff'"
                    onmouseout="this.style.borderColor='#e2e8f0';this.style.background='transparent'">
                    <h3 style="margin:0 0 8px;color:#4338ca;">📝 لوحة الطرف الأول</h3>
                    <p style="margin:0;font-size:14px;color:#6b7280;">إنشاء فواتير جديدة ومتابعة الشحنات المرسلة.</p>
                </div>
            @endif

            @if(auth()->user()->isParty2() || auth()->user()->isAdmin())
                <div style="border:1px solid #e2e8f0;border-radius:16px;padding:20px;transition:all 0.2s;cursor:pointer;"
                    onclick="window.location='{{ route('dashboard.party2') }}'"
                    onmouseover="this.style.borderColor='#4338ca';this.style.background='#f5f3ff'"
                    onmouseout="this.style.borderColor='#e2e8f0';this.style.background='transparent'">
                    <h3 style="margin:0 0 8px;color:#4338ca;">🚚 لوحة الطرف الثاني</h3>
                    <p style="margin:0;font-size:14px;color:#6b7280;">تسجيل بيانات الوصول ومطابقة الشحنات.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>