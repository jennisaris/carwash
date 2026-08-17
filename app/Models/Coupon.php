<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coupon extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'discount_type',
        'discount_value',
        'min_transaction',
        'max_discount',
        'is_active',
        'description',
    ];

    protected $casts = [
        'discount_value' => 'integer',
        'min_transaction' => 'integer',
        'max_discount' => 'integer',
        'is_active' => 'boolean',
    ];

    public function calculateDiscount(int $subtotal): int
    {
        if ($subtotal < $this->min_transaction) {
            return 0;
        }

        if ($this->discount_type === 'percentage') {
            $discount = (int) round(($subtotal * $this->discount_value) / 100);
            if ($this->max_discount && $discount > $this->max_discount) {
                return $this->max_discount;
            }
            return $discount;
        }

        return min($this->discount_value, $subtotal);
    }
}
