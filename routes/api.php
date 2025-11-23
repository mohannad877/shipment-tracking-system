<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\AdminDashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Routes العامة (بدون مصادقة)
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

// Routes تحت المصادقة
Route::middleware(['auth:sanctum'])->group(function () {
    // Authentication Routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);

    // Invoice Routes
    Route::prefix('invoices')->group(function () {
        Route::get('/', [InvoiceController::class, 'index']);
        Route::post('/', [InvoiceController::class, 'store']);
        Route::get('/{invoiceNumber}', [InvoiceController::class, 'show']);
        Route::post('/{invoiceNumber}/party2', [InvoiceController::class, 'addParty2Entry']);
    });

    // Report Routes (للمدير فقط)
    Route::middleware(['admin'])->prefix('reports')->group(function () {
        Route::get('/dashboard', [ReportController::class, 'dashboard']);
        Route::get('/mismatched', [ReportController::class, 'mismatchedInvoices']);
        Route::get('/pending', [ReportController::class, 'pendingInvoices']);
        Route::get('/audit-logs', [ReportController::class, 'auditLogs']);
        Route::get('/detailed', [ReportController::class, 'detailedReport']);
    });

    // Admin Routes (للمدير فقط)
    Route::middleware(['admin'])->prefix('admin')->group(function () {
        // إدارة المستخدمين
        Route::get('/users', [AdminController::class, 'users']);
        Route::get('/users/search', [AdminController::class, 'searchUsers']);
        Route::post('/users', [AdminController::class, 'createUser']);
        Route::put('/users/{userId}', [AdminController::class, 'updateUser']);
        Route::delete('/users/{userId}', [AdminController::class, 'deleteUser']);
        Route::post('/users/{userId}/reset-password', [AdminController::class, 'resetUserPassword']);
        Route::post('/users/{userId}/toggle-status', [AdminController::class, 'toggleUserStatus']);

        // إدارة الفواتير
        Route::delete('/invoices/{invoiceId}', [AdminController::class, 'deleteInvoice']);

        // New shipment notifications
        Route::get('/new-shipments-count', [AdminDashboardController::class, 'getNewShipmentsCount']);

        // صيانة النظام
        Route::post('/cleanup', [AdminController::class, 'cleanup']);
    });

    // التنبيهات (لجميع المستخدمين) - Version 1 API
    Route::prefix('v1')->group(function () {
        Route::prefix('alerts')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\AlertController::class, 'index']);
            Route::get('/unread-count', [\App\Http\Controllers\Api\AlertController::class, 'unreadCount']);
            Route::put('/{alertId}/read', [\App\Http\Controllers\Api\AlertController::class, 'markAsRead']);
            Route::put('/mark-all-read', [\App\Http\Controllers\Api\AlertController::class, 'markAllAsRead']);
        });
    });
});

// Route للتحقق من حالة الخادم
Route::get('/health', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'نظام تتبع الحمولة يعمل بشكل طبيعي',
        'timestamp' => now()->toDateTimeString(),
        'version' => '1.0.0'
    ]);
});
