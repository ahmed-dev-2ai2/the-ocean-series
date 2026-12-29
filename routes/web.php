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

// ✅ مسار الفحص الصحي الخاص بـ Railway (Healthcheck)
Route::get('/health', function () {
    return response('OK', 200)->header('Content-Type', 'text/plain');
})->name('health');

// 🏠 الصفحة الرئيسية
Route::get('/', function () {
    return view('pages.home');
});

// 📄 صفحة الخدمات
Route::get('/services', function () {
    return view('pages.services');
})->name('services');

// =========================================================
// 🎥 الفيديوهات: إدارة (رفع / تعديل / حذف / تعطيل) للمدير فقط
// =========================================================
Route::middleware(['auth', 'is_admin'])->prefix('videos')->name('videos.')->group(function () {
    Route::get('/create', [VideoController::class, 'create'])->name('create');
    Route::post('/', [VideoController::class, 'store'])->name('store');
    Route::get('/{video}/edit', [VideoController::class, 'edit'])->name('edit');
    Route::match(['put', 'patch'], '/{video}', [VideoController::class, 'update'])->name('update');
    Route::patch('/{video}/toggle-status', [VideoController::class, 'toggleStatus'])->name('toggle-status');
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
    // الصفحة الرئيسية للوحة التحكم
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // إدارة المستخدمين
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::patch('/users/{user}/toggle-admin', [AdminController::class, 'toggleAdmin'])->name('users.toggle-admin');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
});