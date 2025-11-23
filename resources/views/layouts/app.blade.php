<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'نظام تتبع الحمولة' }}</title>
    <style>
        :root {
            color-scheme: light;
            --primary: #4338ca;
            --primary-dark: #312e81;
            --secondary: #64748b;
            --bg: #f8fafc;
            --text: #0f172a;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Cairo', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--bg);
            gap: 20px;
        }

        /* Header Styles */
        header {
            background: linear-gradient(135deg, #1e1b4b, #312e81);
            color: #fff;
            padding: 0 20px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            font-size: 18px;
            font-weight: 800;
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .nav-link {
            color: #e0e7ff;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: color 0.2s;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #fff;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-info {
            text-align: left;
            line-height: 1.2;
        }

        .user-name {
            font-weight: 700;
            font-size: 14px;
            display: block;
        }

        .user-role {
            font-size: 11px;
            color: #94a3b8;
            display: block;
        }

        /* Notification Bell */
        .notification-wrapper {
            position: relative;
            cursor: pointer;
            padding: 8px;
        }

        .notification-bell {
            width: 24px;
            height: 24px;
            fill: none;
            stroke: #e0e7ff;
            stroke-width: 2;
            transition: stroke 0.2s;
        }

        .notification-wrapper:hover .notification-bell {
            stroke: #fff;
        }

        .notification-badge {
            position: absolute;
            top: 4px;
            right: 4px;
            background: #ef4444;
            color: white;
            font-size: 10px;
            font-weight: bold;
            min-width: 16px;
            height: 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #1e1b4b;
        }

        .notification-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            width: 300px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            display: none;
            overflow: hidden;
            color: #334155;
            z-index: 1001;
            border: 1px solid #e2e8f0;
        }

        .notification-header {
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f8fafc;
        }

        .notification-list {
            max-height: 300px;
            overflow-y: auto;
            padding: 0;
        }

        .notification-item {
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.2s;
        }

        .notification-item:hover {
            background: #f8fafc;
        }

        .notification-item:last-child {
            border-bottom: none;
        }

        /* Main Content */
        main {
            flex: 1;
            padding: 32px;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
        }

        /* Cards */
        .card {
            background: #fff;
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05);
            border: 1px solid #e2e8f0;
        }

        /* Forms */
        form label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #334155;
        }

        form input,
        form textarea,
        form select {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            font-size: 14px;
            transition: all 0.2s;
            background: #fff;
        }

        form input:focus,
        form textarea:focus,
        form select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 56, 202, 0.1);
        }

        .grid {
            display: grid;
            gap: 20px;
        }

        .grid.two {
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: none;
            border-radius: 10px;
            padding: 12px 24px;
            font-weight: 600;
            background: var(--primary);
            color: #fff;
            cursor: pointer;
            transition: background 0.2s;
            font-size: 14px;
        }

        .btn:hover {
            background: var(--primary-dark);
        }

        /* Tables */
        table {
            border-radius: 12px;
            margin-bottom: 24px;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 24px;
            color: #64748b;
            font-size: 13px;
            margin-top: auto;
            border-top: 1px solid #e2e8f0;
            background: #fff;
        }

        @media (max-width: 768px) {
            header {
                padding: 15px;
                height: auto;
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                width: 100%;
                justify-content: center;
                font-size: 13px;
            }

            .user-menu {
                width: 100%;
                justify-content: space-between;
                border-top: 1px solid rgba(255, 255, 255, 0.1);
                padding-top: 15px;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <header>
        <a href="/" class="logo">
            📦 نظام تتبع الحمولة
        </a>

        <nav class="nav-links">
            <a href="{{ route('dashboard') }}"
                class="nav-link {{ request()->routeIs('dashboard*') ? 'active' : '' }}">الرئيسية</a>
            <a href="{{ route('profile.edit') }}"
                class="nav-link {{ request()->routeIs('profile*') ? 'active' : '' }}">الملف الشخصي</a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('settings.edit') }}"
                    class="nav-link {{ request()->routeIs('settings*') ? 'active' : '' }}">الإعدادات</a>
            @endif
        </nav>

        <div class="user-menu">
            @if(auth()->user()->isAdmin())
                <div class="notification-wrapper" id="notification-bell">
                    <svg class="notification-bell" viewBox="0 0 24 24">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                    </svg>
                    <div class="notification-badge" id="notification-count" style="display: none;">0</div>

                    <div class="notification-dropdown" id="notification-dropdown">
                        <div class="notification-header">
                            <span style="font-weight:bold;font-size:13px;">التنبيهات</span>
                            <button id="mark-all-alerts-read"
                                style="background:none;border:none;color:#4338ca;font-size:11px;cursor:pointer;padding:0;">تحديد
                                الكل كمقروء</button>
                        </div>
                        <div class="notification-list" id="notification-list">
                            <!-- Alerts loaded via JS -->
                        </div>
                    </div>
                </div>
            @endif

            <div class="user-info">
                <span class="user-name">{{ auth()->user()->name }}</span>
                <span class="user-role">
                    @if(auth()->user()->isAdmin()) مدير النظام
                    @elseif(auth()->user()->isParty1()) الطرف الأول
                    @elseif(auth()->user()->isParty2()) الطرف الثاني
                    @endif
                </span>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn"
                    style="padding: 8px 16px; font-size: 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2);">
                    خروج
                </button>
            </form>
        </div>
    </header>

    <main>
        @if(session('status'))
            <div class="flash">
                <strong>✅</strong>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="errors">
                <strong>⚠️ يرجى التحقق من المدخلات:</strong>
                <ul style="margin:10px 0 0 0;padding-right:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{ $slot }}
    </main>

    <footer>
        © {{ date('Y') }} نظام تتبع الحمولة. جميع الحقوق محفوظة.
    </footer>

    <!-- CSRF Token Refresh Script -->
    <script>
        // Function to refresh CSRF token
        function refreshCSRFToken() {
            fetch('/sanctum/csrf-cookie')
                .then(response => response.json())
                .catch(() => {
                    return true;
                });
        }

        setInterval(refreshCSRFToken, 10 * 60 * 1000);

        document.addEventListener('visibilitychange', function () {
            if (!document.hidden) {
                refreshCSRFToken();
            }
        });

        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (form.method.toUpperCase() === 'POST' || form.method.toUpperCase() === 'PUT' || form.method.toUpperCase() === 'PATCH' || form.method.toUpperCase() === 'DELETE') {
                const timestamp = document.createElement('input');
                timestamp.type = 'hidden';
                timestamp.name = '_timestamp';
                timestamp.value = Date.now();
                form.appendChild(timestamp);
            }
        });

        // Admin Notification & Alerts System
        @if(auth()->user()->isAdmin())
            document.addEventListener('DOMContentLoaded', function () {
                const notificationBell = document.getElementById('notification-bell');
                const notificationCount = document.getElementById('notification-count');
                const notificationDropdown = document.getElementById('notification-dropdown');
                const notificationList = document.getElementById('notification-list');
                const markAllAlertsRead = document.getElementById('mark-all-alerts-read');

                function adjustDropdownPosition() {
                    if (!notificationDropdown) return;
                    const rect = notificationDropdown.getBoundingClientRect();
                    const viewportWidth = window.innerWidth;

                    if (rect.left < 0) {
                        notificationDropdown.style.left = '0';
                        notificationDropdown.style.right = 'auto';
                    }
                    if (rect.right > viewportWidth) {
                        notificationDropdown.style.left = 'auto';
                        notificationDropdown.style.right = '0';
                    }
                    if (rect.width > viewportWidth * 0.9) {
                        notificationDropdown.style.width = viewportWidth * 0.9 + 'px';
                    }
                }

                function refreshAlertsCount() {
                    fetch('/api/v1/alerts/unread-count', {
                        credentials: 'include',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            const count = data.count ?? 0;
                            if (count > 0) {
                                notificationCount.textContent = count;
                                notificationCount.style.display = 'flex';
                            } else {
                                notificationCount.style.display = 'none';
                            }
                        })
                        .catch(error => console.log('Error checking alerts count:', error));
                }

                function loadAlerts() {
                    if (!notificationList) return;
                    notificationList.innerHTML = '<div style="padding:12px;text-align:center;color:#94a3b8;">جاري التحميل...</div>';

                    fetch('/api/v1/alerts', {
                        credentials: 'include',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        }
                    })
                        .then(response => response.json())
                        .then(alerts => {
                            if (!alerts || alerts.length === 0) {
                                notificationList.innerHTML = '<div style="padding:12px;text-align:center;color:#94a3b8;">لا توجد تنبيهات جديدة.</div>';
                                return;
                            }

                            notificationList.innerHTML = '';
                            alerts.forEach(alert => {
                                const item = document.createElement('div');
                                item.className = 'notification-item';
                                item.style.cursor = 'pointer';
                                item.dataset.alertId = alert.id;
                                item.dataset.invoiceId = alert.invoice_id;
                                item.innerHTML = `
                                                    <div style="font-weight:600;font-size:13px;margin-bottom:4px;color:#1e293b;">${alert.title ?? 'تنبيه'}</div>
                                                    <div style="font-size:12px;color:#64748b;">${alert.message}</div>
                                                `;

                                // إضافة event listener للنقر على الإشعار
                                item.addEventListener('click', function () {
                                    const alertId = this.dataset.alertId;
                                    const invoiceId = this.dataset.invoiceId;

                                    // تحديد الإشعار كمقروء
                                    fetch(`/api/v1/alerts/${alertId}/read`, {
                                        method: 'PUT',
                                        credentials: 'include',
                                        headers: {
                                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                            'Accept': 'application/json'
                                        }
                                    })
                                        .then(() => {
                                            // التوجيه إلى صفحة المراجعة
                                            window.location.href = '/dashboard/admin/invoices';
                                        })
                                        .catch(error => console.log('Error marking alert as read:', error));
                                });

                                notificationList.appendChild(item);
                            });
                            refreshAlertsCount();
                        })
                        .catch(error => {
                            console.log('Error loading alerts:', error);
                            notificationList.innerHTML = '<div style="padding:12px;text-align:center;color:#ef4444;">حدث خطأ في التحميل.</div>';
                        });
                }

                if (markAllAlertsRead) {
                    markAllAlertsRead.addEventListener('click', function (e) {
                        e.stopPropagation();
                        fetch('/api/v1/alerts/mark-all-read', {
                            method: 'PUT',
                            credentials: 'include',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            }
                        })
                            .then(response => response.json())
                            .then(() => {
                                // إعادة تحميل القائمة لإظهار عدم وجود إشعارات
                                loadAlerts();
                                refreshAlertsCount();
                            })
                            .catch(error => console.log('Error marking alerts as read:', error));
                    });
                }

                if (notificationBell) {
                    notificationBell.addEventListener('click', function (e) {
                        e.stopPropagation();
                        if (!notificationDropdown) return;
                        const isVisible = notificationDropdown.style.display === 'block';

                        // Close all other dropdowns if any
                        document.querySelectorAll('.notification-dropdown').forEach(d => d.style.display = 'none');

                        notificationDropdown.style.display = isVisible ? 'none' : 'block';
                        if (!isVisible) {
                            loadAlerts();
                            setTimeout(adjustDropdownPosition, 10);
                        }
                    });

                    refreshAlertsCount();
                    setInterval(refreshAlertsCount, 30000);
                }

                // Close dropdown when clicking outside
                document.addEventListener('click', function (e) {
                    if (notificationDropdown && notificationDropdown.style.display === 'block') {
                        if (!notificationBell.contains(e.target)) {
                            notificationDropdown.style.display = 'none';
                        }
                    }
                });

                window.addEventListener('resize', function () {
                    if (notificationDropdown && notificationDropdown.style.display === 'block') {
                        adjustDropdownPosition();
                    }
                });
            });
        @endif
    </script>

    @stack('scripts')
</body>

</html>