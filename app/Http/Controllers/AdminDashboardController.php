<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_invoices' => Invoice::count(),
            'pending_invoices' => Invoice::where('status', 'pending')->count(),
            'completed_invoices' => Invoice::where('status', 'completed')->count(),
            'mismatched_invoices' => Invoice::where('status', 'mismatched')->count(),
            'total_users' => User::count(),
        ];

        // Chart Data: Invoice Status Distribution
        $invoiceStatusDistribution = Invoice::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Chart Data: Weekly Shipment Volume (Last 7 Days)
        $weeklyShipmentVolume = Invoice::selectRaw('DATE(created_at) as date, count(*) as count')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();

        // Fill missing days with 0
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $chartData[$date] = $weeklyShipmentVolume[$date] ?? 0;
        }
        $weeklyShipmentVolume = $chartData;

        $query = Invoice::with(['creator', 'comparison']);

        if (request()->filled('search')) {
            $search = request()->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('supplier_name', 'like', "%{$search}%");
            });
        }

        if (request()->filled('status') && request()->status !== 'all') {
            $query->where('status', request()->status);
        }

        $recentInvoices = $query->latest()->paginate(10);

        $recentAuditLogs = AuditLog::with('user')
            ->latest()
            ->take(6)
            ->get();

        $mismatchedInvoices = Invoice::with(['party1Entry', 'party2Entry', 'comparison'])
            ->where('status', 'mismatched')
            ->latest()
            ->take(5)
            ->get();

        $users = User::latest()->get();

        return view('dashboard.admin', compact(
            'stats',
            'recentInvoices',
            'recentAuditLogs',
            'mismatchedInvoices',
            'invoiceStatusDistribution',
            'weeklyShipmentVolume',
            'users'
        ));
    }

    public function showInvoice($invoiceNumber): View
    {
        $invoice = Invoice::with(['creator', 'party1Entry', 'party2Entry', 'comparison'])
            ->where('invoice_number', $invoiceNumber)
            ->firstOrFail();

        return view('dashboard.admin.invoice', compact('invoice'));
    }

    public function updateInvoiceStatus(Request $request, $invoiceNumber)
    {
        $request->validate([
            'status' => 'required|string|in:pending,under_review,completed,mismatched,duplicate',
        ]);

        $invoice = Invoice::where('invoice_number', $invoiceNumber)->firstOrFail();

        // نستخدم القيمة الخام من قاعدة البيانات ثم نحولها للعربية
        $oldStatusRaw = $invoice->getRawOriginal('status');
        $newStatusRaw = $request->status;

        $oldStatusLabel = Invoice::statusLabel($oldStatusRaw);
        $newStatusLabel = Invoice::statusLabel($newStatusRaw);

        $invoice->update(['status' => $newStatusRaw]);

        // Log the status change
        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'status_change',
            'description' => "تغيير حالة الفاتورة {$invoiceNumber} من {$oldStatusLabel} إلى {$newStatusLabel}",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'old_value' => $oldStatusRaw,
            'new_value' => $newStatusRaw
        ]);

        return redirect()
            ->route('dashboard.admin.invoices.show', $invoiceNumber)
            ->with('status', 'تم تحديث حالة الفاتورة بنجاح');
    }

    public function auditLogs(): View
    {
        $auditLogs = AuditLog::with('user')
            ->latest()
            ->paginate(20);

        return view('dashboard.admin.audit-logs', compact('auditLogs'));
    }

    // New method for checking new shipments count
    public function getNewShipmentsCount()
    {
        // Count invoices with status 'pending' (new shipments that need attention)
        $newShipmentsCount = Invoice::where('status', 'pending')->count();

        return response()->json(['count' => $newShipmentsCount]);
    }
}
