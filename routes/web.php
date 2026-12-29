<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\AhmedPortfolioController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes - The Ocean Series
|--------------------------------------------------------------------------
*/

// 🏠 الصفحة الرئيسية
Route::get('/', function () {
    return view('pages.home');
});

// 📄 صفحة الخدمات
Route::get('/services', function () {
    return view('pages.services');
})->name('services');

// =========================================================
// 🎥 الفيديوهات: إدارة (رفع / حذف) للمدير فقط
// =========================================================
Route::middleware(['auth', 'is_admin'])->prefix('videos')->name('videos.')->group(function () {
    Route::get('/create', [VideoController::class, 'create'])->name('create');
    Route::post('/', [VideoController::class, 'store'])->name('store');
    Route::delete('/{video}', [VideoController::class, 'destroy'])->name('destroy');
});

// 🎥 الفيديوهات: مشاهدة عامة (للطلاب والزوار والمشرفين)
Route::resource('videos', VideoController::class)->only(['index', 'show']);

// 🎨 مسارات البورتفوليو (/ahmed)
Route::prefix('ahmed')->name('ahmed.')->group(function () {
    Route::get('/',         [AhmedPortfolioController::class, 'home'])->name('home');
    Route::get('/about',    [AhmedPortfolioController::class, 'about'])->name('about');
    Route::get('/projects', [AhmedPortfolioController::class, 'projects'])->name('projects');
    Route::get('/contact',  [AhmedPortfolioController::class, 'contact'])->name('contact');
});

// 🔐 مسارات تسجيل الدخول وإنشاء الحساب
Route::get('/login',     [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login',    [LoginController::class, 'login']);
Route::post('/logout',   [LoginController::class, 'logout'])->name('logout');
Route::get('/register',  [LoginController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [LoginController::class, 'register']);

// 🛡️ لوحة التحكم (/admin) - محمية بتسجيل الدخول وصلاحية المدير
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::patch('/users/{user}/toggle-admin', [AdminController::class, 'toggleAdmin'])->name('users.toggle-admin');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
});