<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Party1Entry;
use App\Models\Party2Entry;
use App\Models\Comparison;
use App\Models\AuditLog;
use App\Services\ComparisonService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class InvoiceController extends Controller
{
    protected $comparisonService;

    public function __construct(ComparisonService $comparisonService)
    {
        $this->comparisonService = $comparisonService;
    }

    // إنشاء فاتورة جديدة (الطرف الأول)
    public function store(Request $request)
    {
        // التحقق من الصلاحية - فقط الطرف الأول والمدير
        if (!$request->user()->isParty1() && !$request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بإنشاء فواتير'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'invoice_number' => 'required|unique:invoices',
            'supplier_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'quantity_unit' => 'required|string|in:piece,carton,container,box,package,bundle,pallet,roll',
            'weight_calculation_type' => 'required|in:per_item,total',
            'total_weight' => 'required_if:weight_calculation_type,total|numeric|min:0',
            'weight_per_item' => 'required_if:weight_calculation_type,per_item|numeric|min:0',
            'pieces' => 'required|integer|min:1',
            'shipment_date' => 'required|date',
            'expected_arrival_date' => 'required|date|after_or_equal:shipment_date',
            'warehouse_location' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صحيحة',
                'errors' => $validator->errors()
            ], 422);
        }

        // إنشاء الفاتورة
        $invoice = Invoice::create([
            'invoice_number' => $request->invoice_number,
            'supplier_name' => $request->supplier_name,
            'status' => 'pending',
            'created_by' => $request->user()->id,
            'notes' => $request->notes,
        ]);

        // حساب الوزن الإجمالي
        $totalWeight = $request->weight_calculation_type === 'per_item'
            ? ($request->weight_per_item * $request->quantity)
            : $request->total_weight;

        // إنشاء بيانات الطرف الأول
        Party1Entry::create([
            'invoice_id' => $invoice->id,
            'total_weight' => $totalWeight,
            'weight' => $totalWeight, // للتوافق مع الكود القديم
            'quantity' => $request->quantity,
            'quantity_unit' => $request->quantity_unit,
            'weight_calculation_type' => $request->weight_calculation_type,
            'weight_per_item' => $request->weight_per_item ?? null,
            'pieces' => $request->pieces,
            'notes' => $request->notes,
            'shipment_date' => $request->shipment_date,
            'expected_arrival_date' => $request->expected_arrival_date,
            'warehouse_location' => $request->warehouse_location,
        ]);

        // تسجيل العملية
        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'create_invoice',
            'description' => "قام بإنشاء فاتورة جديدة برقم: {$request->invoice_number}",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إنشاء الفاتورة بنجاح',
            'data' => [
                'invoice' => $invoice->load('party1Entry')
            ]
        ], 201);
    }

    // إدخال بيانات الطرف الثاني
    public function addParty2Entry(Request $request, $invoiceNumber)
    {
        // التحقق من الصلاحية - فقط الطرف الثاني والمدير
        if (!$request->user()->isParty2() && !$request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بإدخال بيانات الطرف الثاني'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'quantity' => 'required|integer|min:1',
            'quantity_unit' => 'required|string|in:piece,carton,container,box,package,bundle,pallet,roll',
            'weight_calculation_type' => 'required|in:per_item,total',
            'total_weight' => 'required_if:weight_calculation_type,total|numeric|min:0',
            'weight_per_item' => 'required_if:weight_calculation_type,per_item|numeric|min:0',
            'pieces' => 'required|integer|min:1',
            'arrival_date' => 'required|date',
            'driver_name' => 'nullable|string|max:255',
            'vehicle_number' => 'nullable|string|max:255',
            'gate_name' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صحيحة',
                'errors' => $validator->errors()
            ], 422);
        }

        // البحث عن الفاتورة
        $invoice = Invoice::where('invoice_number', $invoiceNumber)->first();

        if (!$invoice) {
            return response()->json([
                'success' => false,
                'message' => 'الفاتورة غير موجودة'
            ], 404);
        }

        // التحقق إذا بيانات الطرف الثاني موجودة مسبقاً
        if ($invoice->party2Entry) {
            return response()->json([
                'success' => false,
                'message' => 'تم إدخال بيانات الطرف الثاني مسبقاً لهذه الفاتورة'
            ], 422);
        }

        // حساب الوزن الإجمالي
        $totalWeight = $request->weight_calculation_type === 'per_item'
            ? ($request->weight_per_item * $request->quantity)
            : $request->total_weight;

        // إنشاء بيانات الطرف الثاني
        $party2Entry = Party2Entry::create([
            'invoice_id' => $invoice->id,
            'total_weight' => $totalWeight,
            'weight' => $totalWeight, // للتوافق مع الكود القديم
            'quantity' => $request->quantity,
            'quantity_unit' => $request->quantity_unit,
            'weight_calculation_type' => $request->weight_calculation_type,
            'weight_per_item' => $request->weight_per_item ?? null,
            'pieces' => $request->pieces,
            'driver_name' => $request->driver_name,
            'vehicle_number' => $request->vehicle_number,
            'gate_name' => $request->gate_name,
            'arrival_date' => $request->arrival_date,
            'notes' => $request->notes,
        ]);

        // إذا بيانات الطرف الأول موجودة، نقوم بالمقارنة
        if ($invoice->party1Entry) {
            $comparisonResult = $this->comparisonService->compare(
                $invoice->party1Entry,
                $party2Entry
            );

            // تحديث حالة الفاتورة
            $invoice->update([
                'status' => $comparisonResult['overall_status'] === 'matched' ? 'completed' : 'mismatched'
            ]);

            // حفظ نتيجة المقارنة بسجل واحد لكل فاتورة (نفس منطق الواجهة)
            Comparison::updateOrCreate(
                ['invoice_id' => $invoice->id],
                $comparisonResult
            );
        }

        // تسجيل العملية
        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'add_party2_entry',
            'description' => "قام بإدخال بيانات الطرف الثاني للفاتورة: {$invoiceNumber}",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إدخال بيانات الطرف الثاني بنجاح',
            'data' => [
                'invoice' => $invoice->fresh(['party1Entry', 'party2Entry', 'comparison'])
            ]
        ]);
    }

    // الحصول على قائمة الفواتير
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Invoice::with(['party1Entry', 'party2Entry', 'comparison']);

        // تصفية حسب دور المستخدم
        if ($user->isParty1()) {
            $query->where('created_by', $user->id);
        } elseif ($user->isParty2()) {
            $query->whereHas('party2Entry');
        }

        // تصفية حسب الحالة
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // بحث برقم الفاتورة
        if ($request->has('search')) {
            $query->where('invoice_number', 'like', "%{$request->search}%");
        }

        $invoices = $query->orderBy('created_at', 'desc')->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $invoices
        ]);
    }

    // الحصول على تفاصيل فاتورة
    public function show(Request $request, $invoiceNumber)
    {
        $invoice = Invoice::with(['party1Entry', 'party2Entry', 'comparison', 'creator'])
            ->where('invoice_number', $invoiceNumber)
            ->first();

        if (!$invoice) {
            return response()->json([
                'success' => false,
                'message' => 'الفاتورة غير موجودة'
            ], 404);
        }

        // التحقق من الصلاحية
        $user = $request->user();
        if ($user->isParty1() && $invoice->created_by !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بالوصول إلى هذه الفاتورة'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'invoice' => $invoice
            ]
        ]);
    }
}
