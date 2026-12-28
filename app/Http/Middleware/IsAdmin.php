<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * التحقق من أن المستخدم مسجل الدخول ويملك صلاحية مسؤول (Admin)
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. التحقق من تسجيل الدخول
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'يجب تسجيل الدخول أولاً.');
        }

        // 2. التحقق من صلاحية Admin (مع تحويل آمن إلى boolean)
        if (!(bool) Auth::user()->is_admin) {
            abort(403, 'غير مصرح لك بالوصول إلى هذه الصفحة.');
        }

        return $next($request);
    }
}