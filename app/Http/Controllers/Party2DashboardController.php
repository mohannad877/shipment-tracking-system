<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Comparison;
use App\Models\Invoice;
use App\Models\Party2Entry;
use App\Services\ComparisonService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class Party2DashboardController extends Controller
{
    public function __construct(private readonly ComparisonService $comparisonService)
    {
    }

    public function index(Request $request): View
    {
        $pendingInvoices = Invoice::with('party1Entry')
            ->whereDoesntHave('party2Entry')
            ->latest()
            ->take(8)
            ->get();

        $query = Invoice::with(['party2Entry', 'comparison'])
            ->whereHas('party2Entry'); // Only show invoices where Party 2 has entered data

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('supplier_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $recentSubmissions = $query->orderByDesc('updated_at')
            ->paginate(10); // Changed to paginate for better search experience

        return view('dashboard.party2', compact('pendingInvoices', 'recentSubmissions'));
    }

    public function store(Request $request): RedirectResponse
    {
        if (!$request->user()->isParty2() && !$request->user()->isAdmin()) {
            abort(403, 'غير مصرح لك باستخدام هذه الميزة');
        }

        // التحقق من البيانات حسب طريقة حساب الوزن
        if ($request->weight_calculation_type === 'per_item') {
            $validated = $request->validate([
                'invoice_number' => 'required|string|exists:invoices,invoice_number',
                'quantity_unit' => 'required|string|in:piece,carton,container,box,package,bundle,pallet,roll',
                'weight_calculation_type' => 'required|string|in:total,per_item',
                'items' => 'required|array|min:1',
                'items.*.name' => 'required|string|max:255',
                'items.*.price' => 'required|numeric|min:0',
                'items.*.quantity' => 'required|integer|min:1',
                'items.*.weight' => 'required|numeric|min:0',
                'items.*.total_weight' => 'required|numeric|min:0',
                'pieces' => 'required|integer|min:1',
                'arrival_date' => 'required|date',
                'driver_name' => 'nullable|string|max:255',
                'vehicle_number' => 'nullable|string|max:255',
                'gate_name' => 'nullable|string|max:255',
                'notes' => 'nullable|string|max:2000',
            ], [
                'invoice_number.exists' => 'رقم الفاتورة غير موجود',
            ]);
        } else {
            $validated = $request->validate([
                'invoice_number' => 'required|string|exists:invoices,invoice_number',
                'total_weight' => 'required_if:weight_calculation_type,total|numeric|min:0',
                'weight_per_item' => 'required_if:weight_calculation_type,per_item|nullable|numeric|min:0',
                'quantity' => 'required|integer|min:1',
                'quantity_unit' => 'required|string|in:piece,carton,container,box,package,bundle,pallet,roll',
                'weight_calculation_type' => 'required|string|in:total,per_item',
                'pieces' => 'nullable|integer|min:1', // Make pieces optional
                'arrival_date' => 'required|date',
                'driver_name' => 'nullable|string|max:255',
                'vehicle_number' => 'nullable|string|max:255',
                'gate_name' => 'nullable|string|max:255',
                'notes' => 'nullable|string|max:2000',
            ], [
                'invoice_number.exists' => 'رقم الفاتورة غير موجود',
            ]);
        }

        DB::transaction(function () use ($validated, $request) {
            $invoice = Invoice::where('invoice_number', $validated['invoice_number'])->firstOrFail();

            if ($invoice->party2Entry) {
                throw ValidationException::withMessages([
                    'invoice_number' => 'تم إدخال بيانات الطرف الثاني مسبقاً لهذه الفاتورة',
                ]);
            }

            if ($request->weight_calculation_type === 'per_item') {
                // حساب الوزن والكمية الإجمالية من تفاصيل الأصناف
                $totalWeight = 0;
                $totalQuantity = 0;
                foreach ($validated['items'] as $item) {
                    $totalWeight += $item['total_weight'];
                    $totalQuantity += $item['quantity'];
                }

                $firstItem = $validated['items'][0];

                $party2Entry = Party2Entry::create([
                    'invoice_id' => $invoice->id,
                    'total_weight' => $totalWeight,
                    'weight_per_item' => $firstItem['weight'] ?? null,
                    'quantity' => $totalQuantity,
                    'quantity_unit' => $validated['quantity_unit'],
                    'weight_calculation_type' => $validated['weight_calculation_type'],
                    'pieces' => $validated['pieces'],
                    'driver_name' => $validated['driver_name'],
                    'vehicle_number' => $validated['vehicle_number'],
                    'gate_name' => $validated['gate_name'],
                    'arrival_date' => $validated['arrival_date'],
                    'notes' => $validated['notes'],
                ]);
            } else {
                $party2Entry = Party2Entry::create([
                    'invoice_id' => $invoice->id,
                    'total_weight' => $validated['total_weight'] ?? null,
                    'weight_per_item' => $validated['weight_per_item'] ?? null,
                    'quantity' => $validated['quantity'],
                    'quantity_unit' => $validated['quantity_unit'],
                    'weight_calculation_type' => $validated['weight_calculation_type'],
                    'pieces' => $validated['pieces'] ?? 0, // Provide default value of 0
                    'driver_name' => $validated['driver_name'],
                    'vehicle_number' => $validated['vehicle_number'],
                    'gate_name' => $validated['gate_name'],
                    'arrival_date' => $validated['arrival_date'],
                    'notes' => $validated['notes'],
                ]);
            }

            if ($invoice->party1Entry) {
                $result = $this->comparisonService->compare($invoice->party1Entry, $party2Entry);

                $invoice->update([
                    'status' => $result['overall_status'] === 'matched' ? 'completed' : 'mismatched',
                    'notes' => $result['discrepancies'],
                ]);

                Comparison::updateOrCreate(
                    ['invoice_id' => $invoice->id],
                    $result
                );
            } else {
                $invoice->update(['status' => 'pending']);
            }

            AuditLog::create([
                'user_id' => $request->user()->id,
                'action' => 'add_party2_entry',
                'description' => "إدخال بيانات الطرف الثاني للفاتورة: {$invoice->invoice_number}",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        });

        return redirect()
            ->route('dashboard.party2')
            ->with('status', 'تم تسجيل بيانات الطرف الثاني بنجاح');
    }
}
