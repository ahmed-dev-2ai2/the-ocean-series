<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * عرض صفحة تسجيل الدخول
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return Auth::user()->is_admin ? redirect('/admin') : redirect('/');
        }

        return view('auth.login');
    }

    /**
     * تنفيذ تسجيل الدخول
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required'    => 'البريد الإلكتروني مطلوب.',
            'email.email'       => 'صيغة البريد الإلكتروني غير صحيحة.',
            'password.required' => 'كلمة المرور مطلوبة.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (Auth::user()->is_admin) {
                return redirect()->intended('/admin');
            }

            return redirect()->intended('/');
        }

        return back()
            ->withErrors(['email' => 'بيانات الدخول غير صحيحة.'])
            ->onlyInput('email');
    }

    /**
     * تسجيل الخروج
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * عرض صفحة إنشاء الحساب
     */
    public function showRegisterForm()
    {
        if (Auth::check()) {
            return redirect('/');
        }

        return view('auth.register');
    }

    /**
     * إنشاء حساب جديد وحفظه في قاعدة البيانات
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required'        => 'الاسم الكامل مطلوب.',
            'email.required'       => 'البريد الإلكتروني مطلوب.',
            'email.email'          => 'صيغة البريد الإلكتروني غير صحيحة.',
            'email.unique'         => 'هذا البريد الإلكتروني مسجّل بالفعل.',
            'password.required'    => 'كلمة المرور مطلوبة.',
            'password.min'         => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل.',
            'password.confirmed'   => 'تأكيد كلمة المرور غير مطابق.',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'is_admin' => false,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/')->with('success', 'تم إنشاء حسابك بنجاح! أهلاً بك في سلسلة المحيط 🌊');
    }
}