<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'is_admin'          => 'boolean',
    ];

    /**
     * 🎫 صلاحيات المستخدم على المنتجات
     */
    public function entitlements()
    {
        return $this->hasMany(UserEntitlement::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * ✅ هل المستخدم يملك المنتج فعلياً (صلاحية نشطة ولم تنتهِ)؟
     */
    public function ownsProduct(int $productId): bool
    {
        return $this->entitlements()
            ->where('product_id', $productId)
            ->where('status', 'active')
            ->where(function ($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            })
            ->exists();
    }
}