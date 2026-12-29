<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AdminSeeder extends Seeder
{
    /**
     * إنشاء أو تحديث حساب الأدمن الأساسي
     */
    public function run(): void
    {
        // حماية إضافية: تأكد من وجود عمود is_admin
        if (!Schema::hasColumn('users', 'is_admin')) {
            $this->command?->warn('عمود is_admin غير موجود! شغّل php artisan migrate أولاً.');
            return;
        }

        $email    = 'admin@ocean-series.com';
        $password = 'OceanAdmin2026!';

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name'     => 'مدير المنصة',
                'password' => Hash::make($password),
                'is_admin' => true,
            ]
        );

        $this->command?->info('✅ حساب الأدمن جاهز: ' . $user->email);
    }
}