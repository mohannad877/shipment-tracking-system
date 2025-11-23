<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Auth\WebAuthController;
use App\Http\Controllers\Party1DashboardController;
use App\Http\Controllers\Party2DashboardController;
use App\Http\Controllers\ReportsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [WebAuthController::class, 'create'])->name('login');
    Route::post('/login', [WebAuthController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
});



Route::middleware('auth')->group(function () {
    Route::post('/logout', [WebAuthController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user->isAdmin()) {
            return redirect()->route('dashboard.admin');
        } elseif ($user->isParty1()) {
            return redirect()->route('dashboard.party1');
        } elseif ($user->isParty2()) {
            return redirect()->route('dashboard.party2');
        }
        return view('dashboard'); // Fallback
    })->name('dashboard');


    Route::middleware('role:admin')->group(function () {
        Route::get('/dashboard/admin', [AdminDashboardController::class, 'index'])->name('dashboard.admin');
        Route::get('/dashboard/admin/invoices/{invoiceNumber}', [AdminDashboardController::class, 'showInvoice'])->name('dashboard.admin.invoices.show');
        Route::put('/dashboard/admin/invoices/{invoiceNumber}/status', [AdminDashboardController::class, 'updateInvoiceStatus'])->name('dashboard.admin.invoices.update-status');
        Route::get('/audit-logs', [AdminDashboardController::class, 'auditLogs'])->name('audit-logs.index');
    });


    Route::middleware('role:party1,admin')->group(function () {
        Route::get('/dashboard/party1', [Party1DashboardController::class, 'index'])->name('dashboard.party1');
        Route::post('/dashboard/party1/invoices', [Party1DashboardController::class, 'store'])->name('dashboard.party1.invoices.store');
    });

    Route::middleware('role:party2,admin')->group(function () {
        Route::get('/dashboard/party2', [Party2DashboardController::class, 'index'])->name('dashboard.party2');
        Route::post('/dashboard/party2/entries', [Party2DashboardController::class, 'store'])->name('dashboard.party2.entries.store');
    });

    // Profile Management
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password.update');

    // Export Routes (Admin only)
    Route::middleware('role:admin')->group(function () {
        Route::get('/export/invoices/pdf', [App\Http\Controllers\ExportController::class, 'exportInvoicesPDF'])->name('export.invoices.pdf');
        Route::get('/export/invoices/excel', [App\Http\Controllers\ExportController::class, 'exportInvoicesExcel'])->name('export.invoices.excel');
        Route::get('/export/discrepancy/{invoiceNumber}/pdf', [App\Http\Controllers\ExportController::class, 'exportDiscrepancyReportPDF'])->name('export.discrepancy.pdf');
    });

    // Settings Routes (Admin only)
    Route::middleware('role:admin')->group(function () {
        Route::get('/settings', [App\Http\Controllers\SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [App\Http\Controllers\SettingsController::class, 'update'])->name('settings.update');
        Route::post('/settings/test-email', [App\Http\Controllers\SettingsController::class, 'testEmail'])->name('settings.test-email');

        // User Management
        Route::get('/users', [App\Http\Controllers\AdminController::class, 'index'])->name('users.index');
        Route::post('/users', [App\Http\Controllers\AdminController::class, 'store'])->name('users.store');
        Route::delete('/users/{user}', [App\Http\Controllers\AdminController::class, 'destroy'])->name('users.destroy');
    });

    // Reports
    Route::get('/reports/discrepancy/{invoiceNumber}', [ReportsController::class, 'discrepancyReport'])->name('reports.discrepancy');
});
