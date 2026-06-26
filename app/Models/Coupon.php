<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'discount_type',
        'discount_value',
        'min_purchase',
        'max_uses',
        'used_count',
        'valid_from',
        'valid_until',
        'is_active',
    ];

    protected $casts = [
        'valid_from'  => 'date',
        'valid_until' => 'date',
        'is_active'   => 'boolean',
    ];

    public function isValid(): bool
    {
        if (!$this->is_active) return false;
        if ($this->valid_from->isFuture()) return false;
        if ($this->valid_until->isPast()) return false;
        if ($this->max_uses > 0 && $this->used_count >= $this->max_uses) return false;
        return true;
    }

    public function calculateDiscount(float $totalPrice): float
    {
        if (!$this->isValid()) return 0;

        $discount = $this->discount_type === 'percentage'
            ? $totalPrice * ($this->discount_value / 100)
            : $this->discount_value;

        // Jangan melebihi total price
        return min($discount, $totalPrice);
    }

    public function scopeValid($query)
    {
        return $query->where('is_active', true)
            ->whereDate('valid_from', '<=', now())
            ->whereDate('valid_until', '>=', now())
            ->where(function ($q) {
                $q->where('max_uses', 0)
                  ->orWhereColumn('used_count', '<', 'max_uses');
            });
    }
}
