<x-app-layout title="الملف الشخصي">
    <div class="card">
        <h2 style="margin-top:0;">⚙️ تعديل الملف الشخصي</h2>

        @if(session('success'))
            <div class="flash" style="background: #ecfdf5; border-color: #86efac; color: #047857;">
                <strong>✅</strong>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Profile Information Form -->
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            <h3 style="margin-top: 24px; margin-bottom: 16px; color: #475569;">المعلومات الشخصية</h3>

            <div class="grid two">
                <div>
                    <label for="name">الاسم</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required>
                    @error('name')
                        <span style="color: #dc2626; font-size: 13px;">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="email">البريد الإلكتروني</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <span style="color: #dc2626; font-size: 13px;">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div>
                <label>الدور الحالي</label>
                <input type="text" value="{{ $user->role }}" disabled style="background: #f1f5f9; cursor: not-allowed;">
                <p style="font-size: 13px; color: #64748b; margin-top: 4px;">لا يمكن تغيير الدور. اتصل بالمدير لتغيير
                    الدور.</p>
            </div>

            <button type="submit" class="btn">حفظ التغييرات</button>
        </form>
    </div>

    <!-- Password Change Form -->
    <div class="card">
        <h3 style="margin-top:0;">🔒 تغيير كلمة المرور</h3>

        <form method="POST" action="{{ route('profile.password.update') }}">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password">كلمة المرور الحالية</label>
                <input id="current_password" name="current_password" type="password" required>
                @error('current_password')
                    <span style="color: #dc2626; font-size: 13px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="grid two">
                <div>
                    <label for="password">كلمة المرور الجديدة</label>
                    <input id="password" name="password" type="password" required>
                    @error('password')
                        <span style="color: #dc2626; font-size: 13px;">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation">تأكيد كلمة المرور الجديدة</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required>
                </div>
            </div>

            <p style="font-size: 13px; color: #64748b; margin-bottom: 16px;">
                يجب أن تكون كلمة المرور 8 أحرف على الأقل.
            </p>

            <button type="submit" class="btn" style="background: linear-gradient(135deg, #dc2626, #991b1c);">تغيير كلمة
                المرور</button>
        </form>
    </div>
</x-app-layout>