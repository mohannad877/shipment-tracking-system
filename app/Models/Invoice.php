<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_UNDER_REVIEW = 'under_review';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_MISMATCHED = 'mismatched';
    public const STATUS_DUPLICATE = 'duplicate';

    public const STATUS_LABELS = [
        self::STATUS_PENDING => 'قيد الانتظار',
        self::STATUS_UNDER_REVIEW => 'قيد المراجعة',
        self::STATUS_COMPLETED => 'تم المراجعة',
        self::STATUS_MISMATCHED => 'غير متطابق',
        self::STATUS_DUPLICATE => 'مكرر',
    ];

    protected $fillable = [
        'invoice_number',
        'supplier_name',
        'status',
        'created_by',
        'notes',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function party1Entry()
    {
        return $this->hasOne(Party1Entry::class);
    }

    public function party2Entry()
    {
        return $this->hasOne(Party2Entry::class);
    }

    public function comparison()
    {
        return $this->hasOne(Comparison::class);
    }

    public function alerts()
    {
        return $this->hasMany(Alert::class);
    }

    protected function status(): Attribute
    {
        return Attribute::make(
            get: fn(string $value) => self::STATUS_LABELS[$value] ?? $value,
            set: fn(string $value) => $value,
        );
    }

    /**
     * إرجاع التسمية العربية لحالة معينة (بدون استخدام الـAccessor)
     */
    public static function statusLabel(string $status): string
    {
        return self::STATUS_LABELS[$status] ?? $status;
    }
}
