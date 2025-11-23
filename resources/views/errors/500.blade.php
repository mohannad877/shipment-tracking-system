<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>حدث خطأ ما</title>
    <style>
        body {
            font-family: system-ui, -apple-system, sans-serif;
            text-align: center;
            padding: 50px;
            background: #f8fafc;
            color: #334155;
        }

        h1 {
            font-size: 2.5rem;
            color: #ef4444;
            margin-bottom: 1rem;
        }

        p {
            font-size: 1.25rem;
            margin-bottom: 2rem;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #3b82f6;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }

        .btn:hover {
            background: #2563eb;
        }

        .error-details {
            margin-top: 30px;
            padding: 15px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            text-align: left;
            direction: ltr;
            overflow: auto;
            max-height: 300px;
            font-family: monospace;
            font-size: 0.9rem;
        }
    </style>
</head>

<body>
    <h1>عذراً، حدث خطأ غير متوقع!</h1>
    <p>نعتذر عن هذا الخلل. تم تسجيل الخطأ وسنعمل على إصلاحه قريباً.</p>
    <a href="{{ route('login') }}" class="btn">العودة للصفحة الرئيسية</a>

    @if(config('app.debug'))
        <div class="error-details">
            <strong>Error:</strong> {{ $exception->getMessage() }}
        </div>
    @endif
</body>

</html>