<x-app-layout title="إدارة المستخدمين">
    <div class="card" style="margin-bottom: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h3 style="margin: 0;">👥 إدارة المستخدمين</h3>
            <button onclick="document.getElementById('addUserModal').style.display='flex'" class="btn"
                style="background: #16a34a;">
                <span style="font-size: 18px;">+</span> إضافة مستخدم
            </button>
        </div>

        @if(session('success'))
            <div class="flash"
                style="background: #ecfdf5; border-color: #86efac; color: #047857; margin-bottom: 16px; padding: 12px; border-radius: 8px; border: 1px solid;">
                <strong>✅</strong>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="flash"
                style="background: #fef2f2; border-color: #fca5a5; color: #991b1b; margin-bottom: 16px; padding: 12px; border-radius: 8px; border: 1px solid;">
                <strong>⚠️</strong>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8fafc; text-align: right;">
                        <th style="padding: 12px; border-bottom: 2px solid #e2e8f0;">الاسم</th>
                        <th style="padding: 12px; border-bottom: 2px solid #e2e8f0;">البريد الإلكتروني</th>
                        <th style="padding: 12px; border-bottom: 2px solid #e2e8f0;">الدور</th>
                        <th style="padding: 12px; border-bottom: 2px solid #e2e8f0;">تاريخ التسجيل</th>
                        <th style="padding: 12px; border-bottom: 2px solid #e2e8f0;">إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 12px;">{{ $user->name }}</td>
                            <td style="padding: 12px;">{{ $user->email }}</td>
                            <td style="padding: 12px;">
                                <span
                                    style="padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; 
                                    background: {{ $user->role === 'admin' ? '#e0e7ff' : ($user->role === 'party1' ? '#dcfce7' : '#ffedd5') }};
                                    color: {{ $user->role === 'admin' ? '#3730a3' : ($user->role === 'party1' ? '#166534' : '#9a3412') }};">
                                    {{ $user->role === 'admin' ? 'مدير' : ($user->role === 'party1' ? 'الطرف الأول' : 'الطرف الثاني') }}
                                </span>
                            </td>
                            <td style="padding: 12px;">{{ $user->created_at->format('Y-m-d') }}</td>
                            <td style="padding: 12px;">
                                @if($user->id !== auth()->id() && $user->id !== 1)
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                        onsubmit="return confirm('هل أنت متأكد من حذف هذا المستخدم؟');"
                                        style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            style="background: none; border: none; cursor: pointer; color: #dc2626;"
                                            title="حذف">
                                            🗑️
                                        </button>
                                    </form>
                                @else
                                    <span style="color: #94a3b8; font-size: 12px;">محمي</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add User Modal -->
    <div id="addUserModal"
        style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 2000; justify-content: center; align-items: center;">
        <div class="card" style="width: 100%; max-width: 500px; margin: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="margin: 0;">إضافة مستخدم جديد</h3>
                <button onclick="document.getElementById('addUserModal').style.display='none'"
                    style="background: none; border: none; font-size: 24px; cursor: pointer;">&times;</button>
            </div>

            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <div style="margin-bottom: 16px;">
                    <label for="name">الاسم</label>
                    <input type="text" name="name" id="name" required>
                </div>
                <div style="margin-bottom: 16px;">
                    <label for="email">البريد الإلكتروني</label>
                    <input type="email" name="email" id="email" required>
                </div>
                <div style="margin-bottom: 16px;">
                    <label for="password">كلمة المرور</label>
                    <input type="password" name="password" id="password" required minlength="6">
                </div>
                <div style="margin-bottom: 24px;">
                    <label for="role">الدور</label>
                    <select name="role" id="role" required
                        style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #cbd5e1;">
                        <option value="party1">الطرف الأول (Party 1)</option>
                        <option value="party2">الطرف الثاني (Party 2)</option>
                        <option value="admin">مدير (Admin)</option>
                    </select>
                </div>
                <div style="display: flex; gap: 12px; justify-content: flex-end;">
                    <button type="button" onclick="document.getElementById('addUserModal').style.display='none'"
                        class="btn" style="background: #64748b;">إلغاء</button>
                    <button type="submit" class="btn">حفظ</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>