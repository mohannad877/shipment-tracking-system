<?php

namespace App\Services;

use App\Models\Party1Entry;
use App\Models\Party2Entry;
use App\Models\Alert;
use App\Models\Invoice;
use Carbon\Carbon;

class ComparisonService
{
    // نسب التحمل (يمكن تعديلها من الإعدادات مستقبلاً)
    private $weightTolerance = 0.05; // 5%
    private $quantityTolerance = 0.02; // 2%
    private $dateToleranceMinutes = 60 * 24; // 24 ساعة

    public function compare(Party1Entry $party1, Party2Entry $party2)
    {
        // حساب الوزن الإجمالي لكل طرف (مع مراعاة نوع الحساب)
        $party1Weight = $this->calculateTotalWeight($party1);
        $party2Weight = $this->calculateTotalWeight($party2);

        // التحقق من توافق وحدات القياس
        $unitMatch = $party1->quantity_unit === $party2->quantity_unit;

        // حساب الفروقات
        $weightDifference = $party2Weight - $party1Weight;
        $quantityDifference = $party2->quantity - $party1->quantity;
        $dateComparison = $this->compareDates($party1->expected_arrival_date, $party2->arrival_date);

        // التحقق من المطابقة مع نسب التحمل
        $weightMatch = $this->checkWeightMatch($party1Weight, $party2Weight);
        $quantityMatch = $this->checkQuantityMatch($party1->quantity, $party2->quantity) && $unitMatch;
        $piecesMatch = $party1->pieces === $party2->pieces;
        $dateMatch = $dateComparison['match'];

        // تحديد الحالة العامة
        $overallStatus = $this->determineOverallStatus($weightMatch, $quantityMatch, $piecesMatch, $dateMatch);

        // إنشاء ملاحظات الاختلاف
        $discrepancies = $this->generateDiscrepancies(
            $weightMatch,
            $quantityMatch,
            $piecesMatch,
            $dateMatch,
            $unitMatch,
            $weightDifference,
            $quantityDifference,
            $party1->pieces,
            $party2->pieces,
            $party1->quantity_unit,
            $party2->quantity_unit,
            $dateComparison['difference'],
            $party1,
            $party2
        );

        $dateDifference = $dateComparison['difference'];

        // إنشاء التنبيهات إذا كانت هناك عدم مطابقة
        if ($overallStatus === 'mismatched') {
            $this->createAlerts($party1->invoice, $weightMatch, $quantityMatch, $piecesMatch, $dateMatch, $unitMatch, $discrepancies);
        }

        return [
            'weight_match' => $weightMatch,
            'quantity_match' => $quantityMatch,
            'pieces_match' => $piecesMatch,
            'date_match' => $dateMatch,
            'unit_match' => $unitMatch,
            'weight_difference' => $weightDifference,
            'quantity_difference' => $quantityDifference,
            'date_difference' => $dateDifference ?? 0,
            'overall_status' => $overallStatus,
            'discrepancies' => $discrepancies,
        ];
    }

    /**
     * حساب الوزن الإجمالي حسب نوع الحساب
     */
    private function calculateTotalWeight($entry)
    {
        if ($entry->weight_calculation_type === 'per_item' && $entry->weight_per_item) {
            // الوزن = وزن كل صنف × الكمية
            return $entry->weight_per_item * $entry->quantity;
        }

        // الوزن الكلي مباشرة
        return $entry->total_weight ?? $entry->weight ?? 0;
    }

    /**
     * إنشاء التنبيهات للحراس والمدير
     */
    private function createAlerts(Invoice $invoice, $weightMatch, $quantityMatch, $piecesMatch, $dateMatch, $unitMatch, $discrepancies)
    {
        $alertMessages = [];

        if (!$weightMatch) {
            $alertMessages[] = 'اختلاف في الوزن بين البيانات المدخلة والواقعية';
        }

        if (!$quantityMatch) {
            $alertMessages[] = 'اختلاف في الكمية بين البيانات المدخلة والواقعية';
        }

        if (!$unitMatch) {
            $alertMessages[] = 'اختلاف في وحدة القياس';
        }

        if (!$piecesMatch) {
            $alertMessages[] = 'اختلاف في عدد القطع';
        }

        if (!$dateMatch) {
            $alertMessages[] = 'اختلاف في توقيت الوصول المتوقع';
        }

        if (empty($alertMessages)) {
            return;
        }

        $title = 'تنبيه: عدم تطابق في الفاتورة ' . $invoice->invoice_number;
        $message = implode(' - ', $alertMessages);

        // البحث عن الحارس الذي أدخل البيانات (party2)
        $guard = null;
        if ($invoice->party2Entry) {
            // البحث عن أي حارس نشط قام بإدخال البيانات مؤخراً أو أي حارس نشط
            $guard = \App\Models\User::where('role', 'party2')
                ->where('is_active', true)
                ->first();
        }

        if ($guard) {
            Alert::create([
                'invoice_id' => $invoice->id,
                'user_id' => $guard->id,
                'type' => 'warning',
                'title' => $title,
                'message' => $message . ' | التفاصيل: ' . $discrepancies,
            ]);
        }

        // إنشاء تقرير للمدير
        $admin = \App\Models\User::where('role', 'admin')
            ->where('is_active', true)
            ->first();

        if ($admin) {
            Alert::create([
                'invoice_id' => $invoice->id,
                'user_id' => $admin->id,
                'type' => 'mismatch',
                'title' => 'تقرير عدم تطابق: ' . $invoice->invoice_number,
                'message' => 'تم اكتشاف عدم تطابق في الفاتورة. ' . $message . ' | التفاصيل الكاملة: ' . $discrepancies,
            ]);

            // Send email notification to admin
            $admin->notify(new \App\Notifications\MismatchDetectedNotification($invoice));
        }
    }

    private function checkWeightMatch($party1Weight, $party2Weight)
    {
        if ($party1Weight == 0) {
            return false; // تجنب القسمة على صفر
        }

        $difference = abs($party2Weight - $party1Weight);
        $percentageDifference = $difference / $party1Weight;

        return $percentageDifference <= $this->weightTolerance;
    }

    private function checkQuantityMatch($party1Quantity, $party2Quantity)
    {
        if ($party1Quantity == 0) {
            return false; // تجنب القسمة على صفر
        }

        $difference = abs($party2Quantity - $party1Quantity);
        $percentageDifference = $difference / $party1Quantity;

        return $percentageDifference <= $this->quantityTolerance;
    }

    private function compareDates(?Carbon $expected, ?Carbon $actual): array
    {
        if (!$expected || !$actual) {
            return ['match' => true, 'difference' => null];
        }

        $difference = abs($expected->diffInMinutes($actual));

        return [
            'match' => $difference <= $this->dateToleranceMinutes,
            'difference' => $difference,
        ];
    }

    private function determineOverallStatus($weightMatch, $quantityMatch, $piecesMatch, $dateMatch)
    {
        if ($weightMatch && $quantityMatch && $piecesMatch && $dateMatch) {
            return 'matched';
        }

        if (!$weightMatch || !$quantityMatch || !$piecesMatch || !$dateMatch) {
            return 'mismatched';
        }

        return 'pending';
    }

    private function generateDiscrepancies(
        $weightMatch,
        $quantityMatch,
        $piecesMatch,
        $dateMatch,
        $unitMatch,
        $weightDiff,
        $quantityDiff,
        $party1Pieces,
        $party2Pieces,
        $party1Unit,
        $party2Unit,
        $dateDifferenceMinutes,
        $party1,
        $party2
    ) {
        $discrepancies = [];

        if (!$weightMatch) {
            $direction = $weightDiff > 0 ? 'زيادة' : 'نقص';
            $discrepancies[] = "{$direction} في الوزن بمقدار " . number_format(abs($weightDiff), 2) . " كجم";

            // إضافة تفاصيل حول كيفية حساب الوزن
            if ($party1->weight_calculation_type === 'per_item') {
                $discrepancies[] = "الطرف الأول: وزن كل صنف {$party1->weight_per_item} كجم × {$party1->quantity} = " . number_format($party1->weight_per_item * $party1->quantity, 2) . " كجم";
            } else {
                $discrepancies[] = "الطرف الأول: وزن إجمالي " . number_format($party1->total_weight, 2) . " كجم";
            }

            if ($party2->weight_calculation_type === 'per_item') {
                $discrepancies[] = "الطرف الثاني: وزن كل صنف {$party2->weight_per_item} كجم × {$party2->quantity} = " . number_format($party2->weight_per_item * $party2->quantity, 2) . " كجم";
            } else {
                $discrepancies[] = "الطرف الثاني: وزن إجمالي " . number_format($party2->total_weight, 2) . " كجم";
            }
        }

        if (!$unitMatch) {
            $unitNames = Party1Entry::QUANTITY_UNITS;
            $party1UnitName = $unitNames[$party1Unit] ?? $party1Unit;
            $party2UnitName = $unitNames[$party2Unit] ?? $party2Unit;
            $discrepancies[] = "اختلاف في وحدة القياس: {$party1UnitName} مقابل {$party2UnitName}";
        }

        if (!$quantityMatch) {
            $direction = $quantityDiff > 0 ? 'زيادة' : 'نقص';
            $unitNames = Party1Entry::QUANTITY_UNITS;
            $unitName = $unitNames[$party1Unit] ?? $party1Unit;
            $discrepancies[] = "{$direction} في الكمية بمقدار " . abs($quantityDiff) . " {$unitName}";
        }

        if (!$piecesMatch) {
            $discrepancies[] = "اختلاف في عدد القطع: {$party1Pieces} مقابل {$party2Pieces}";
        }

        if (!$dateMatch && $dateDifferenceMinutes !== null) {
            $hours = round($dateDifferenceMinutes / 60, 2);
            $discrepancies[] = "اختلاف في توقيت الوصول بمقدار {$hours} ساعة";
        }

        return empty($discrepancies) ? null : implode(' | ', $discrepancies);
    }

    // دوال للحصول على نسب التحمل (يمكن استخدامها في الواجهة)
    public function getToleranceSettings()
    {
        return [
            'weight_tolerance' => $this->weightTolerance * 100, // كنسبة مئوية
            'quantity_tolerance' => $this->quantityTolerance * 100,
            'date_tolerance_minutes' => $this->dateToleranceMinutes,
        ];
    }
}
