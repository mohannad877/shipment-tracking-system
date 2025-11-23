<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comparison;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * الحصول على تقرير المقارنات
     */
    public function index(Request $request)
    {
        // التحقق من أن المستخدم مسؤول
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بالوصول إلى التقارير'
            ], 403);
        }

        $query = Comparison::with(['invoice'])
            ->orderBy('created_at', 'desc');

        // تصفية حسب الحالة
        if ($request->has('status')) {
            $query->where('overall_status', $request->status);
        }

        // تصفية حسب التاريخ
        if ($request->has('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->has('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $comparisons = $query->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $comparisons
        ]);
    }

    /**
     * الحصول على تفاصيل مقارنة محددة
     */
    public function show(Request $request, $comparisonId)
    {
        // التحقق من أن المستخدم مسؤول
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بالوصول إلى التقارير'
            ], 403);
        }

        $comparison = Comparison::with(['invoice.party1Entry', 'invoice.party2Entry'])
            ->find($comparisonId);

        if (!$comparison) {
            return response()->json([
                'success' => false,
                'message' => 'المقارنة غير موجودة'
            ], 404);
        }

        // إضافة معلومات إضافية للتقرير
        $party1 = $comparison->invoice->party1Entry;
        $party2 = $comparison->invoice->party2Entry;

        $reportData = [
            'comparison' => $comparison,
            'party1_details' => [
                'quantity' => $party1->quantity,
                'quantity_unit' => $party1->quantity_unit_name,
                'total_weight' => $party1->total_weight,
                'weight_per_item' => $party1->weight_per_item,
                'weight_calculation_type' => $party1->weight_calculation_type,
                'calculated_weight' => $party1->weight_calculation_type === 'per_item' ?
                    $party1->weight_per_item * $party1->quantity : $party1->total_weight,
                'pieces' => $party1->pieces,
                'expected_arrival_date' => $party1->expected_arrival_date,
            ],
            'party2_details' => [
                'quantity' => $party2->quantity,
                'quantity_unit' => $party2->quantity_unit_name,
                'total_weight' => $party2->total_weight,
                'weight_per_item' => $party2->weight_per_item,
                'weight_calculation_type' => $party2->weight_calculation_type,
                'calculated_weight' => $party2->weight_calculation_type === 'per_item' ?
                    $party2->weight_per_item * $party2->quantity : $party2->total_weight,
                'pieces' => $party2->pieces,
                'arrival_date' => $party2->arrival_date,
            ],
            'differences' => [
                'weight_difference' => $comparison->weight_difference,
                'quantity_difference' => $comparison->quantity_difference,
                'date_difference_minutes' => $comparison->date_difference,
            ]
        ];

        return response()->json([
            'success' => true,
            'data' => $reportData
        ]);
    }

    /**
     * إحصائيات المقارنات
     */
    public function statistics(Request $request)
    {
        // التحقق من أن المستخدم مسؤول
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بالوصول إلى التقارير'
            ], 403);
        }

        $total = Comparison::count();
        $matched = Comparison::where('overall_status', 'matched')->count();
        $mismatched = Comparison::where('overall_status', 'mismatched')->count();
        $pending = Comparison::where('overall_status', 'pending')->count();

        $matchRate = $total > 0 ? round(($matched / $total) * 100, 2) : 0;

        return response()->json([
            'success' => true,
            'data' => [
                'total_comparisons' => $total,
                'matched' => $matched,
                'mismatched' => $mismatched,
                'pending' => $pending,
                'match_rate' => $matchRate,
            ]
        ]);
    }

    /**
     * لوحة تحكم المدير
     */
    public function dashboard(Request $request)
    {
        // التحقق من أن المستخدم مسؤول
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بالوصول إلى لوحة التحكم'
            ], 403);
        }

        // إحصائيات عامة
        $totalInvoices = Invoice::count();
        $totalUsers = User::count();
        $activeUsers = User::where('is_active', true)->count();

        // إحصائيات المقارنات
        $totalComparisons = Comparison::count();
        $matched = Comparison::where('overall_status', 'matched')->count();
        $mismatched = Comparison::where('overall_status', 'mismatched')->count();

        // تنبيهات غير مقروءة
        $unreadAlerts = \App\Models\Alert::where('is_read', false)->count();

        // الفواتير الأخيرة
        $recentInvoices = Invoice::with(['party1Entry', 'party2Entry', 'comparison'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'statistics' => [
                    'total_invoices' => $totalInvoices,
                    'total_users' => $totalUsers,
                    'active_users' => $activeUsers,
                    'total_comparisons' => $totalComparisons,
                    'matched_comparisons' => $matched,
                    'mismatched_comparisons' => $mismatched,
                    'unread_alerts' => $unreadAlerts,
                ],
                'recent_invoices' => $recentInvoices
            ]
        ]);
    }
}
