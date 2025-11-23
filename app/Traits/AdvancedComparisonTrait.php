<?php

namespace App\Traits;

trait AdvancedComparisonTrait
{
    public function compareAdvanced($party1Entry, $party2Entry)
    {
        $result = [
            'weight_match' => $party1Entry->total_weight == $party2Entry->total_weight,
            'quantity_match' => $party1Entry->quantity == $party2Entry->quantity,
            'pieces_match' => $party1Entry->pieces == $party2Entry->pieces,
            'unit_match' => $party1Entry->quantity_unit == $party2Entry->quantity_unit,
            'date_match' => $party1Entry->expected_arrival_date == $party2Entry->arrival_date,
            'discrepancies' => '',
            'detailed_differences' => '',
            'quantity_difference' => null,
            'unit_difference' => null,
            'weight_difference' => null,
            'per_item_weight_difference' => null,
            'overall_status' => 'matched'
        ];

        $differences = [];

        // Compare quantities
        if (!$result['quantity_match']) {
            $diff = abs($party1Entry->quantity - $party2Entry->quantity);
            $differences[] = "اختلاف في الكمية: {$party1Entry->quantity} مقابل {$party2Entry->quantity} (الفرق: {$diff})";
            $result['quantity_difference'] = $diff;
        }

        // Compare units
        if (!$result['unit_match']) {
            $unit1 = $this->getUnitName($party1Entry->quantity_unit);
            $unit2 = $this->getUnitName($party2Entry->quantity_unit);
            $differences[] = "اختلاف في الوحدة: {$unit1} مقابل {$unit2}";
            $result['unit_difference'] = "{$party1Entry->quantity_unit} vs {$party2Entry->quantity_unit}";
        }

        // Compare weights
        if (!$result['weight_match']) {
            $diff = abs($party1Entry->total_weight - $party2Entry->total_weight);
            $differences[] = "اختلاف في الوزن: {$party1Entry->total_weight} كجم مقابل {$party2Entry->total_weight} كجم (الفرق: {$diff} كجم)";
            $result['weight_difference'] = $diff;
        }

        // Compare per-item weights if both used per-item calculation
        if (
            $party1Entry->weight_calculation_type === 'per_item' &&
            $party2Entry->weight_calculation_type === 'per_item' &&
            $party1Entry->weight_per_item != $party2Entry->weight_per_item
        ) {
            $diff = abs($party1Entry->weight_per_item - $party2Entry->weight_per_item);
            $differences[] = "اختلاف في وزن الصنف: {$party1Entry->weight_per_item} كجم مقابل {$party2Entry->weight_per_item} كجم (الفرق: {$diff} كجم)";
            $result['per_item_weight_difference'] = $diff;
        }

        if (!empty($differences)) {
            $result['detailed_differences'] = implode(', ', $differences);
            $result['discrepancies'] = '發現差異: ' . implode(', ', $differences);
            $result['overall_status'] = 'mismatched';
        }

        return $result;
    }

    private function getUnitName($unitKey)
    {
        $units = config('units.quantity_units');
        return $units[$unitKey]['ar'] ?? $unitKey;
    }
}
