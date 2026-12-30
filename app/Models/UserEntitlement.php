<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserEntitlement extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'order_id',
        'order_item_id',
        'access_type',
        'starts_at',
        'expires_at',
        'status',
    ];

    protected $casts = [
        'starts_at'  => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }

    /**
     * ✅ نطاق الصلاحيات الفعّالة الآن:
     * - status = active
     * - (expires_at IS NULL OR expires_at > now)
     */
    public function scopeActiveNow($q)
    {
        return $q->where('status', 'active')
                 ->where(function ($sub) {
                     $sub->whereNull('expires_at')
                         ->orWhere('expires_at', '>', now());
                 });
    }
}