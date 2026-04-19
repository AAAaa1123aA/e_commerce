<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{

    protected $casts = [
        'expires_at' => 'datetime',
        'is_active'  => 'boolean',
    ];

    protected $fillable = [
        'code',
        'type',
        'value',
        'cart_min_value',
        'usage_limit',
        'used_count',
        'expires_at',
        'is_active'
    ];

    public function isValid($cartTotal)
    {
        if (!$this->is_active) return false;

        if ($this->expires_at && $this->expires_at->isPast()) return false;

        if ($this->usage_limit && $this->used_count >= $this->usage_limit) return false;

        if ($cartTotal < $this->cart_min_value) return false;

        return true;
    }
}
