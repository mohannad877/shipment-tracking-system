<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    // تسجيل الدخول
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صحيحة',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة'
            ], 401);
        }

        // التحقق من حالة الحساب
        if (!$user->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'حسابك معطل. يرجى التواصل مع المدير'
            ], 403);
        }

        // تحديث تاريخ آخر تسجيل دخول
        $user->update([
            'last_login_at' => now()
        ]);

        // إنشاء التوكن
        $token = $user->createToken('shipment-token')->plainTextToken;

        // تسجيل العملية
        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'login',
            'description' => 'قام بتسجيل الدخول إلى النظام',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تسجيل الدخول بنجاح',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
                'token' => $token,
            ]
        ]);
    }

    // تسجيل الخروج
    public function logout(Request $request)
    {
        // تسجيل العملية
        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'logout',
            'description' => 'قام بتسجيل الخروج من النظام',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم تسجيل الخروج بنجاح'
        ]);
    }

    // الحصول على بيانات المستخدم الحالي
    public function user(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [
                'user' => [
                    'id' => $request->user()->id,
                    'name' => $request->user()->name,
                    'email' => $request->user()->email,
                    'role' => $request->user()->role,
                ]
            ]
        ]);
    }

    // تغيير كلمة المرور
    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صحيحة',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();

        // التحقق من كلمة المرور الحالية
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'كلمة المرور الحالية غير صحيحة'
            ], 422);
        }

        // تحديث كلمة المرور
        $user->password = Hash::make($request->new_password);
        $user->setRememberToken(Str::random(60));
        $user->save();

        // تسجيل العملية
        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'change_password',
            'description' => 'قام بتغيير كلمة المرور',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تغيير كلمة المرور بنجاح'
        ]);
    }

    // طلب إعادة تعيين كلمة المرور
    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'البريد الإلكتروني غير موجود في النظام',
            ], 422);
        }

        // إنشاء رمز إعادة تعيين كلمة المرور
        $token = Str::random(60);

        // حفظ الرمز في قاعدة البيانات
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'email' => $request->email,
                'token' => Hash::make($token),
                'created_at' => now(),
            ]
        );

        // في تطبيق حقيقي، يجب إرسال البريد الإلكتروني هنا
        // في بيئة التطوير المحلية فقط يمكن إعادة الرمز للمساعدة في الاختبار

        $response = [
            'success' => true,
            'message' => 'تم إرسال رابط إعادة تعيين كلمة المرور إلى بريدك الإلكتروني',
        ];

        if (app()->environment('local')) {
            $response['token'] = $token;
        }

        return response()->json($response);
    }

    // إعادة تعيين كلمة المرور
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'token' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صحيحة',
                'errors' => $validator->errors()
            ], 422);
        }

        // Rate limiting لعملية إعادة تعيين كلمة المرور
        $rateLimitKey = 'reset-password:' . $request->ip();
        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);
            return response()->json([
                'success' => false,
                'message' => 'تم تجاوز الحد المسموح لمحاولات إعادة تعيين كلمة المرور. حاول مرة أخرى بعد ' . $seconds . ' ثانية.',
            ], 429);
        }

        RateLimiter::hit($rateLimitKey, 60);

        // التحقق من الرمز
        $resetRecord = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$resetRecord || !Hash::check($request->token, $resetRecord->token)) {
            return response()->json([
                'success' => false,
                'message' => 'رمز إعادة تعيين كلمة المرور غير صحيح أو منتهي الصلاحية'
            ], 422);
        }

        // التحقق من تاريخ انتهاء الرمز (ساعة واحدة)
        if (now()->diffInHours($resetRecord->created_at) > 1) {
            return response()->json([
                'success' => false,
                'message' => 'رمز إعادة تعيين كلمة المرور منتهي الصلاحية'
            ], 422);
        }

        // تحديث كلمة المرور
        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->setRememberToken(Str::random(60));
        $user->save();

        // حذف رمز إعادة التعيين
        DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->delete();

        // تسجيل العملية
        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'reset_password',
            'description' => 'قام بإعادة تعيين كلمة المرور عبر البريد الإلكتروني',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إعادة تعيين كلمة المرور بنجاح'
        ]);
    }
}
