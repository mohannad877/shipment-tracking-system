<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'تسجيل الدخول - نظام تتبع الحمولة' }}</title>
    <style>
        body {
            font-family: 'Cairo', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(135deg, #4338ca, #0f172a);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            color: #0f172a;
        }

        .card {
            width: min(420px, 100%);
            background: #fff;
            border-radius: 24px;
            padding: 32px;
            box-shadow: 0 35px 70px rgb(15 23 42 / 0.3);
        }

        h1 {
            margin: 0 0 10px;
            font-size: 28px;
            color: #111827;
        }

        p.subtitle {
            margin: 0 0 24px;
            color: #6b7280;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #111827;
        }

        input {
            width: 100%;
            border-radius: 14px;
            border: 1px solid #e5e7eb;
            padding: 12px 14px;
            font-size: 15px;
            margin-bottom: 18px;
            transition: border-color 0.2s ease;
        }

        input:focus {
            border-color: #4338ca;
            outline: none;
            box-shadow: 0 0 0 3px rgb(67 56 202 / 0.15);
        }

        .btn {
            width: 100%;
            border: none;
            border-radius: 14px;
            padding: 12px 16px;
            font-size: 16px;
            font-weight: 700;
            background: linear-gradient(135deg, #4338ca, #312e81);
            color: #fff;
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 20px rgb(67 56 202 / 0.3);
        }

        .status {
            background: #ecfeff;
            border: 1px solid #67e8f9;
            border-radius: 12px;
            padding: 10px 14px;
            margin-bottom: 16px;
            color: #0f172a;
            font-size: 14px;
        }

        .errors {
            background: #fee2e2;
            border: 1px solid #fecaca;
            border-radius: 12px;
            padding: 12px 14px;
            margin-bottom: 16px;
            color: #991b1b;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #4b5563;
            margin-bottom: 24px;
        }

        .remember input {
            width: auto;
            margin: 0;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="card">
        {{ $slot }}
    </div>
</body>
</html>

