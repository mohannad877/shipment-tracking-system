<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comparison extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'weight_match',
        'quantity_match',
        'unit_match',
        'pieces_match',
        'date_match',
        'weight_difference',
        'quantity_difference',
        'date_difference',
        'overall_status',
        'discrepancies',
    ];

    protected $casts = [
        'weight_match' => 'boolean',
        'quantity_match' => 'boolean',
        'unit_match' => 'boolean',
        'pieces_match' => 'boolean',
        'date_match' => 'boolean',
        'weight_difference' => 'decimal:2',
        'quantity_difference' => 'integer',
        'date_difference' => 'integer',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    // دوال المساعدة
    public function isFullyMatched()
    {
        return $this->weight_match && $this->quantity_match && $this->pieces_match;
    }

    public function getMatchPercentage()
    {
        $matches = 0;
        $total = 3; // وزن، كمية، قطع

        if ($this->weight_match) $matches++;
        if ($this->quantity_match) $matches++;
        if ($this->pieces_match) $matches++;

        return ($matches / $total) * 100;
    }
}