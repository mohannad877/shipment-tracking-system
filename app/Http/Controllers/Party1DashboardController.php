<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Models\AuditLog;
use App\Models\Invoice;
use App\Models\Party1Entry;
use App\Models\User;
use App\Traits\Auditable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class Party1DashboardController extends Controller
{
    use Auditable;

    public function index(Request $request): View
    {
        $query = Invoice::where('created_by', $request->user()->id)
            ->with(['party2Entry', 'comparison']);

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

        $invoices = $query->latest()->paginate(10);

        return view('dashboard.party1', compact('invoices'));
    }

    public function store(Request $request)
    {
        // Validate based on weight calculation type
        if ($request->weight_calculation_type === 'per_item') {
            $validated = $request->validate([
                'invoice_number' => 'required|string|max:255|unique:invoices,invoice_number',
                'supplier_name' => 'required|string|max:255',
                'quantity_unit' => 'required|string|in:piece,carton,container,box,package,bundle,pallet,roll',
                'weight_calculation_type' => 'required|string|in:total,per_item',
                'items' => 'required|array|min:1',
                'items.*.name' => 'required|string|max:255',
                'items.*.price' => 'required|numeric|min:0',
                'items.*.quantity' => 'required|integer|min:1',
                'items.*.weight' => 'required|numeric|min:0',
                'items.*.total_weight' => 'required|numeric|min:0',
                'pieces' => 'required|integer|min:1',
                'shipment_date' => 'required|date',
                'expected_arrival_date' => 'required|date|after_or_equal:shipment_date',
                'warehouse_location' => 'nullable|string|max:255',
                'notes' => 'nullable|string|max:2000',
            ]);
        } else {
            $validated = $request->validate([
                'invoice_number' => 'required|string|max:255|unique:invoices,invoice_number',
                'supplier_name' => 'required|string|max:255',
                'total_weight' => 'required_if:weight_calculation_type,total|numeric|min:0',
                'weight_per_item' => 'required_if:weight_calculation_type,per_item|nullable|numeric|min:0',
                'quantity' => 'required|integer|min:1',
                'quantity_unit' => 'required|string|in:piece,carton,container,box,package,bundle,pallet,roll',
                'weight_calculation_type' => 'required|string|in:total,per_item',
                'pieces' => 'nullable|integer|min:1', // Make pieces optional for total weight
                'shipment_date' => 'required|date',
                'expected_arrival_date' => 'required|date|after_or_equal:shipment_date',
                'warehouse_location' => 'nullable|string|max:255',
                'notes' => 'nullable|string|max:2000',
            ]);
        }

        DB::transaction(function () use ($validated, $request) {
            $invoice = Invoice::create([
                'invoice_number' => $validated['invoice_number'],
                'supplier_name' => $validated['supplier_name'],
                'status' => 'pending',
                'created_by' => $request->user()->id,
                'notes' => $validated['notes'] ?? null,
            ]);

            if ($request->weight_calculation_type === 'per_item') {
                // Calculate total weight from items
                $totalWeight = 0;
                foreach ($validated['items'] as $item) {
                    $totalWeight += $item['total_weight'];
                }

                // For per item calculation, we'll use the first item's data for the main entry
                // and store detailed items in notes or a separate table (for simplicity, storing in notes)
                $firstItem = $validated['items'][0];

                Party1Entry::create([
                    'invoice_id' => $invoice->id,
                    'total_weight' => $totalWeight,
                    'weight_per_item' => $firstItem['weight'] ?? null,
                    'quantity' => array_sum(array_column($validated['items'], 'quantity')),
                    'quantity_unit' => $validated['quantity_unit'],
                    'weight_calculation_type' => $validated['weight_calculation_type'],
                    'pieces' => $validated['pieces'],
                    'notes' => $validated['notes'] ?? null,
                    'shipment_date' => $validated['shipment_date'],
                    'expected_arrival_date' => $validated['expected_arrival_date'],
                    'warehouse_location' => $validated['warehouse_location'],
                ]);
            } else {
                Party1Entry::create([
                    'invoice_id' => $invoice->id,
                    'total_weight' => $validated['total_weight'] ?? null,
                    'weight_per_item' => $validated['weight_per_item'] ?? null,
                    'quantity' => $validated['quantity'],
                    'quantity_unit' => $validated['quantity_unit'],
                    'weight_calculation_type' => $validated['weight_calculation_type'],
                    'pieces' => $validated['pieces'] ?? 0,
                    'notes' => $validated['notes'] ?? null,
                    'shipment_date' => $validated['shipment_date'],
                    'expected_arrival_date' => $validated['expected_arrival_date'],
                    'warehouse_location' => $validated['warehouse_location'],
                ]);
            }

            // Log the action
            AuditLog::create([
                'user_id' => $request->user()->id,
                'action' => 'create_invoice',
                'description' => "إنشاء فاتورة عبر الواجهة: {$invoice->invoice_number}",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            // Notify Party 2 users with email
            $party2Users = User::where('role', 'party2')->where('is_active', true)->get();
            foreach ($party2Users as $user) {
                Alert::create([
                    'invoice_id' => $invoice->id,
                    'user_id' => $user->id,
                    'type' => 'warning',
                    'title' => 'فاتورة جديدة',
                    'message' => "فاتورة جديدة رقم: {$invoice->invoice_number} من المورد: {$invoice->supplier_name}",
                ]);

                // Send email notification
                $user->notify(new \App\Notifications\InvoiceCreatedNotification($invoice));
            }
        });

        return redirect()
            ->route('dashboard.party1')
            ->with('status', 'تم حفظ الفاتورة وإرسالها للطرف الثاني');
    }
}
