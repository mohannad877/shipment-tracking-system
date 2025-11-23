@php($title = 'تسجيل الدخول')
<x-guest-layout :title="$title">
    <h1>تسجيل الدخول</h1>
    <p class="subtitle">يرجى إدخال بيانات الحساب المصرح له بالدخول</p>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="errors">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <label for="email">البريد الإلكتروني</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

        <label for="password">كلمة المرور</label>
        <input id="password" type="password" name="password" required>

        <label class="remember">
            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
            تذكرني على هذا الجهاز
        </label>

        <button type="submit" class="btn">تسجيل الدخول</button>
    </form>
</x-guest-layout>

