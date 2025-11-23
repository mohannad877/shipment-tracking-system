<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Party1Entry extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'total_weight',
        'quantity',
        'quantity_unit',
        'pieces',
        'weight_calculation_type',
        'weight_per_item',
        'attachment',
        'notes',
        'shipment_date',
        'expected_arrival_date',
        'warehouse_location',
    ];

    protected $casts = [
        'total_weight' => 'decimal:2',
        'weight_per_item' => 'decimal:2',
        'quantity' => 'integer',
        'pieces' => 'integer',
        'shipment_date' => 'datetime',
        'expected_arrival_date' => 'datetime',
    ];

    // Define available quantity units
    public const QUANTITY_UNITS = [
        'piece' => 'حبة',
        'carton' => 'كرتون',
        'container' => 'حاوية',
        'box' => 'علبة',
        'package' => 'طرد',
        'bundle' => 'حزمة',
        'pallet' => 'منصة',
        'roll' => 'لفة',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    // Get the display name for the quantity unit
    public function getQuantityUnitNameAttribute()
    {
        return self::QUANTITY_UNITS[$this->quantity_unit] ?? $this->quantity_unit;
    }
}
