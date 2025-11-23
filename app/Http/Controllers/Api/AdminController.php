<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Invoice;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{

    // إنشاء مستخدم جديد
    public function createUser(Request $request)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بإنشاء مستخدمين'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,party1,party2',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صحيحة',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'is_active' => $request->input('is_active', true),
        ]);

        // تسجيل العملية
        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'create_user',
            'description' => "قام بإنشاء مستخدم جديد: {$request->email}",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إنشاء المستخدم بنجاح',
            'data' => [
                'user' => $user
            ]
        ], 201);
    }

    // تحديث مستخدم
    public function updateUser(Request $request, $userId)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بتحديث المستخدمين'
            ], 403);
        }

        $user = User::find($userId);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'المستخدم غير موجود'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $userId,
            'role' => 'sometimes|in:admin,party1,party2',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صحيحة',
                'errors' => $validator->errors()
            ], 422);
        }

        $user->update($validator->validated());

        // تسجيل العملية
        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'update_user',
            'description' => "قام بتحديث بيانات المستخدم: {$user->email}",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث المستخدم بنجاح',
            'data' => [
                'user' => $user
            ]
        ]);
    }

    // حذف مستخدم
    public function deleteUser(Request $request, $userId)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بحذف المستخدمين'
            ], 403);
        }

        $user = User::find($userId);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'المستخدم غير موجود'
            ], 404);
        }

        // منع حذف المستخدم الحالي
        if ($user->id === $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن حذف حسابك الشخصي'
            ], 422);
        }

        $userEmail = $user->email;
        $user->delete();

        // تسجيل العملية
        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'delete_user',
            'description' => "قام بحذف المستخدم: {$userEmail}",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم حذف المستخدم بنجاح'
        ]);
    }

    // إعادة تعيين كلمة مرور مستخدم
    public function resetUserPassword(Request $request, $userId)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بإعادة تعيين كلمات المرور'
            ], 403);
        }

        $user = User::find($userId);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'المستخدم غير موجود'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'new_password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صحيحة',
                'errors' => $validator->errors()
            ], 422);
        }

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        // تسجيل العملية
        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'reset_password',
            'description' => "قام بإعادة تعيين كلمة مرور المستخدم: {$user->email}",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إعادة تعيين كلمة المرور بنجاح'
        ]);
    }

    // حذف فاتورة
    public function deleteInvoice(Request $request, $invoiceId)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بحذف الفواتير'
            ], 403);
        }

        $invoice = Invoice::find($invoiceId);
        if (!$invoice) {
            return response()->json([
                'success' => false,
                'message' => 'الفاتورة غير موجودة'
            ], 404);
        }

        $invoiceNumber = $invoice->invoice_number;
        $invoice->delete();

        // تسجيل العملية
        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'delete_invoice',
            'description' => "قام بحذف الفاتورة: {$invoiceNumber}",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الفاتورة بنجاح'
        ]);
    }

    // تنظيف البيانات القديمة
    public function cleanup(Request $request)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بتنظيف البيانات'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'days' => 'required|integer|min:1|max:365',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صحيحة',
                'errors' => $validator->errors()
            ], 422);
        }

        $days = $request->days;
        $cutoffDate = now()->subDays($days);

        // حذف السجلات القديمة
        $deletedLogs = AuditLog::where('created_at', '<', $cutoffDate)->delete();

        // تسجيل العملية
        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'cleanup',
            'description' => "قام بتنظيف البيانات الأقدم من {$days} يوم، تم حذف {$deletedLogs} سجل",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => "تم تنظيف البيانات بنجاح، تم حذف {$deletedLogs} سجل"
        ]);
    }

    // تعطيل أو تفعيل حساب مستخدم
    public function toggleUserStatus(Request $request, $userId)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بتعطيل/تفعيل الحسابات'
            ], 403);
        }

        $user = User::find($userId);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'المستخدم غير موجود'
            ], 404);
        }

        // منع تعطيل المستخدم الحالي
        if ($user->id === $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكنك تعطيل حسابك الشخصي'
            ], 422);
        }

        $user->update([
            'is_active' => !$user->is_active
        ]);

        $status = $user->is_active ? 'تم تفعيل' : 'تم تعطيل';

        // تسجيل العملية
        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => $user->is_active ? 'activate_user' : 'deactivate_user',
            'description' => "{$status} حساب المستخدم: {$user->email}",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => "{$status} الحساب بنجاح",
            'data' => [
                'user' => $user
            ]
        ]);
    }

    // الحصول على قائمة المستخدمين مع التصفية
    public function users(Request $request)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بالوصول إلى إدارة المستخدمين'
            ], 403);
        }

        $query = User::select('id', 'name', 'email', 'role', 'is_active', 'last_login_at', 'created_at')
            ->orderBy('created_at', 'desc');

        // تصفية حسب الدور
        if ($request->has('role') && $request->role !== 'all') {
            $query->where('role', $request->role);
        }

        // تصفية حسب الحالة
        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $users = $query->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }

    // البحث عن مستخدمين
    public function searchUsers(Request $request)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بالوصول إلى إدارة المستخدمين'
            ], 403);
        }

        $query = User::select('id', 'name', 'email', 'role', 'is_active', 'last_login_at', 'created_at')
            ->orderBy('created_at', 'desc');

        // البحث بالاسم أو البريد الإلكتروني
        if ($request->has('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                    ->orWhere('email', 'like', "%{$searchTerm}%");
            });
        }

        // تصفية حسب الدور
        if ($request->has('role') && $request->role !== 'all') {
            $query->where('role', $request->role);
        }

        // تصفية حسب الحالة
        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $users = $query->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }
}
