<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>نظام تتبع الشحنات</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: light;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Cairo', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            margin: 0;
            min-height: 100vh;
            background: #f4f6fb;
            color: #0f172a;
            line-height: 1.8;
            display: flex;
            align-items: stretch;
        }

        .layout {
            display: grid;
            grid-template-columns: 320px 1fr;
            width: 100%;
        }

        aside {
            background: linear-gradient(180deg, #0f172a, #312e81);
            color: #f8fafc;
            padding: 40px 32px;
            display: flex;
            flex-direction: column;
            gap: 32px;
        }

        aside h1 {
            margin: 0;
            font-size: 28px;
        }

        aside p {
            margin: 0;
            color: #c7d2fe;
        }

        aside ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        aside li {
            display: flex;
            gap: 10px;
            align-items: center;
            color: #e0e7ff;
        }

        aside li span {
            font-weight: 700;
            color: #fbbf24;
        }

        main {
            padding: 48px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 32px;
        }

        .card {
            background: #fff;
            border-radius: 24px;
            padding: 32px;
            box-shadow: 0 15px 35px rgb(15 23 42 / 0.08);
        }

        .card h2 {
            margin-top: 0;
            margin-bottom: 12px;
            font-size: 24px;
        }

        .card p {
            margin: 0 0 16px;
            color: #475569;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
        }

        .stat {
            background: #f8fafc;
            border-radius: 18px;
            padding: 18px;
            border: 1px dashed #c7d2fe;
        }

        .stat h3 {
            margin: 0;
            font-size: 32px;
            color: #312e81;
        }

        .stat span {
            color: #475569;
            font-size: 15px;
        }

        ol {
            padding-right: 22px;
            margin: 0;
            color: #475569;
        }

        li + li {
            margin-top: 8px;
        }

        code {
            background: #0f172a;
            color: #f8fafc;
            padding: 3px 8px;
            border-radius: 8px;
            font-family: 'JetBrains Mono', 'Cairo', monospace;
            font-size: 14px;
        }

        footer {
            text-align: center;
            color: #94a3b8;
            font-size: 14px;
        }

        @media (max-width: 1024px) {
            .layout {
                grid-template-columns: 1fr;
            }

            aside {
                border-bottom-left-radius: 32px;
                border-bottom-right-radius: 32px;
            }
        }
    </style>
</head>
<body>
    <div class="layout">
        <aside>
            <div>
                <p>الإصدار 1.0.0</p>
                <h1>نظام تتبع الشحنات</h1>
                <p>المنصة الخلفية جاهزة بالكامل لاستقبال بيانات الفواتير ومقارنتها بين الأطراف المختلفة.</p>
            </div>

            <ul>
                <li><span>API</span> مصادقة Sanctum باستخدام التوكنات</li>
                <li><span>Security</span> صلاحيات دقيقة للأدوار (المدير، الطرف الأول، الطرف الثاني)</li>
                <li><span>Reports</span> تحليلات متقدمة للفواتير والسجلات</li>
                <li><span>Logging</span> سجل تدقيق لكل العمليات الحساسة</li>
            </ul>

            <div>
                <p>بيانات الدخول التجريبية</p>
                <ul>
                    <li>👑 admin@system.com / admin123</li>
                    <li>📦 party1@system.com / party1123</li>
                    <li>🚚 party2@system.com / party2123</li>
                </ul>
            </div>
        </aside>

        <main>
            <section class="card">
                <h2>جاهزية النظام</h2>
                <p>جميع واجهات الـ API تعمل ويمكن استكشافها عبر Postman أو أي عميل HTTP. قم بإنشاء توكن عن طريق تسجيل الدخول، ثم مرره في ترويسة <code>Authorization: Bearer TOKEN</code>.</p>

                <div class="grid">
                    <div class="stat">
                        <h3>5</h3>
                        <span>مستخدمين تجريبيين</span>
                    </div>
                    <div class="stat">
                        <h3>3</h3>
                        <span>فواتير توضيحية</span>
                    </div>
                    <div class="stat">
                        <h3>12</h3>
                        <span>نقطة نهاية جاهزة</span>
                    </div>
                    <div class="stat">
                        <h3>100%</h3>
                        <span>اختبارات النظام ناجحة</span>
                    </div>
                </div>
            </section>

            <section class="card">
                <h2>أهم المسارات</h2>
                <ol>
                    <li><strong>المصادقة:</strong> <code>POST /api/login</code> للحصول على توكن – <code>POST /api/logout</code> لإلغاءه.</li>
                    <li><strong>الفواتير:</strong> <code>GET /api/invoices</code> للعرض، <code>POST /api/invoices</code> للإنشاء، <code>POST /api/invoices/{invoice}/party2</code> للطرف الثاني.</li>
                    <li><strong>التقارير:</strong> مسارات تحت <code>/api/reports</code> تقدم لوحة القيادة، الفواتير غير المطابقة، والسجلات.</li>
                    <li><strong>الإدارة:</strong> مسارات CRUD للمستخدمين والفواتير تحت <code>/api/admin</code>.</li>
                </ol>
                <p>جميع هذه المسارات محمية بـ <code>auth:sanctum</code> وتتحقق تلقائياً من الدور المناسب باستخدام <code>CheckRole</code>.</p>
            </section>

            <section class="card">
                <h2>كيفية البدء</h2>
                <ol>
                    <li>ثبّت الحزم: <code>composer install && npm install</code>.</li>
                    <li>انسخ ملف البيئة وشغّل الهجرات: <code>cp .env.example .env</code> ثم <code>php artisan migrate --seed</code>.</li>
                    <li>شغّل الخادم: <code>php artisan serve</code> أو استخدم Apache/Nginx مع مجلد <code>public</code>.</li>
                    <li>ابدأ باستهلاك الواجهات من <code>http://localhost:8000/api</code>.</li>
                </ol>
            </section>

            <footer>
                تم إعداد هذه الصفحة لتوضيح حالة الخادم فقط، والواجهة الفعلية موجودة في <code>public/app.html</code>.
            </footer>
        </main>
    </div>
</body>
</html>