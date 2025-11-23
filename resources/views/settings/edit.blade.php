<x-app-layout title="إعدادات النظام">
    <div class="card">
        <h2 style="margin-top:0;">⚙️ إعدادات البريد الإلكتروني</h2>

        @if(session('success'))
            <div class="flash" style="background: #ecfdf5; border-color: #86efac; color: #047857;">
                <strong>✅</strong>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="errors">
                <strong>⚠️</strong>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('settings.update') }}">
            @csrf
            @method('PUT')

            <div class="mb-6" style="margin-bottom: 24px;">
                <label class="flex items-center gap-3 p-4 border rounded-lg bg-gray-50 cursor-pointer hover:bg-gray-100 transition-colors" style="display: flex; align-items: center; gap: 12px; padding: 16px; border: 1px solid #e2e8f0; border-radius: 12px; background: #f8fafc; cursor: pointer;">
                    <input type="checkbox" name="use_custom_smtp" value="1" 
                        {{ $settings['use_custom_smtp'] ? 'checked' : '' }}
                        style="width: 20px; height: 20px;">
                    <span style="font-weight: bold; color: #334155;">تفعيل خدمة البريد الإلكتروني (SMTP)</span>
                </label>
                <p style="font-size: 13px; color: #64748b; margin-top: 8px; margin-right: 36px;">
                    عند تفعيل هذا الخيار، سيتم استخدام إعدادات الخادم أدناه (مثل Gmail). عند التعطيل، سيتم استخدام إعدادات الخادم الافتراضية (أو إيقاف الإرسال إذا لم يكن مهيأ).
                </p>
            </div>

            <div id="smtp-settings" style="transition: opacity 0.2s; {{ $settings['use_custom_smtp'] ? '' : 'opacity: 0.5; pointer-events: none;' }}">
                <div class="grid two">
                    <div>
                        <label for="mail_host">خادم SMTP</label>
                        <input id="mail_host" name="mail_host" type="text"
                            value="{{ old('mail_host', $settings['mail_host']) }}" placeholder="smtp.gmail.com">
                        @error('mail_host')
                            <span style="color: #dc2626; font-size: 13px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="mail_port">المنفذ</label>
                        <input id="mail_port" name="mail_port" type="number"
                            value="{{ old('mail_port', $settings['mail_port']) }}">
                        @error('mail_port')
                            <span style="color: #dc2626; font-size: 13px;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="grid two">
                    <div>
                        <label for="mail_username">البريد الإلكتروني</label>
                        <input id="mail_username" name="mail_username" type="email"
                            value="{{ old('mail_username', $settings['mail_username']) }}">
                        @error('mail_username')
                            <span style="color: #dc2626; font-size: 13px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="mail_password">كلمة المرور</label>
                        <input id="mail_password" name="mail_password" type="password"
                            value="{{ old('mail_password', $settings['mail_password']) }}">
                        @error('mail_password')
                            <span style="color: #dc2626; font-size: 13px;">{{ $message }}</span>
                        @enderror
                        <p style="font-size: 13px; color: #64748b; margin-top: 4px;">
                            للـ Gmail، استخدم "App Password" بدلاً من كلمة المرور العادية
                        </p>
                    </div>
                </div>

                <div class="grid two">
                    <div>
                        <label for="mail_encryption">التشفير</label>
                        <select id="mail_encryption" name="mail_encryption">
                            <option value="tls" {{ old('mail_encryption', $settings['mail_encryption']) == 'tls' ? 'selected' : '' }}>TLS</option>
                            <option value="ssl" {{ old('mail_encryption', $settings['mail_encryption']) == 'ssl' ? 'selected' : '' }}>SSL</option>
                        </select>
                        @error('mail_encryption')
                            <span style="color: #dc2626; font-size: 13px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="mail_from_address">البريد المرسل منه</label>
                        <input id="mail_from_address" name="mail_from_address" type="email"
                            value="{{ old('mail_from_address', $settings['mail_from_address']) }}">
                        @error('mail_from_address')
                            <span style="color: #dc2626; font-size: 13px;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="mail_from_name">اسم المرسل</label>
                    <input id="mail_from_name" name="mail_from_name" type="text"
                        value="{{ old('mail_from_name', $settings['mail_from_name']) }}">
                    @error('mail_from_name')
                        <span style="color: #dc2626; font-size: 13px;">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <button type="submit" class="btn" style="margin-top: 24px;">حفظ الإعدادات</button>
        </form>
    </div>

    <!-- Test Email Section -->
    <div class="card">
        <h3 style="margin-top:0;">📧 اختبار إعدادات البريد</h3>
        <p style="color: #64748b; margin-bottom: 16px;">أرسل بريد تجريبي للتأكد من صحة الإعدادات</p>

        <form method="POST" action="{{ route('settings.test-email') }}">
            @csrf
            <div style="display: flex; gap: 10px; align-items: end;">
                <div style="flex: 1;">
                    <label for="test_email">البريد الإلكتروني للاختبار</label>
                    <input id="test_email" name="test_email" type="email" required placeholder="test@example.com">
                </div>
                <button type="submit" class="btn" style="background: #16a34a;">إرسال بريد تجريبي</button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checkbox = document.querySelector('input[name="use_custom_smtp"]');
            const settingsDiv = document.getElementById('smtp-settings');
            
            if (checkbox && settingsDiv) {
                checkbox.addEventListener('change', function() {
                    if (this.checked) {
                        settingsDiv.style.opacity = '1';
                        settingsDiv.style.pointerEvents = 'auto';
                    } else {
                        settingsDiv.style.opacity = '0.5';
                        settingsDiv.style.pointerEvents = 'none';
                    }
                });
            }
        });
    </script>
</x-app-layout>
