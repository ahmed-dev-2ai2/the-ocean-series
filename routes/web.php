<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\AhmedPortfolioController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\PaymobWebhookController;

use App\Http\Controllers\Admin\DocumentController as AdminDocumentController;
use App\Http\Controllers\DocumentController     as PublicDocumentController;
use App\Http\Controllers\Admin\OrderController   as AdminOrderController;

/*
|--------------------------------------------------------------------------
| Web Routes - The Ocean Series
|--------------------------------------------------------------------------
*/

Route::get('/health', function () {
    return response('OK', 200)->header('Content-Type', 'text/plain');
})->name('health');

Route::get('/', function () { return view('pages.home'); });
Route::get('/services', function () { return view('pages.services'); })->name('services');

// 🎥 الفيديوهات: إدارة (للمدير فقط)
Route::middleware(['auth', 'is_admin'])->prefix('videos')->name('videos.')->group(function () {
    Route::get('/create', [VideoController::class, 'create'])->name('create');
    Route::post('/', [VideoController::class, 'store'])->name('store');
    Route::get('/{video}/edit', [VideoController::class, 'edit'])->name('edit');
    Route::match(['put', 'patch'], '/{video}', [VideoController::class, 'update'])->name('update');
    Route::patch('/{video}/toggle-status', [VideoController::class, 'toggleStatus'])->name('toggle-status');
    Route::delete('/{video}', [VideoController::class, 'destroy'])->name('destroy');
});

// 🎥 الفيديوهات: عرض عام
Route::resource('videos', VideoController::class)->only(['index', 'show']);

// 📥 تحميل الفيديو
Route::middleware('auth')->get('/videos/{video}/download', [VideoController::class, 'download'])->name('videos.download');

// 📄 المستندات
Route::prefix('documents')->name('documents.')->group(function () {
    Route::get('/', [PublicDocumentController::class, 'index'])->name('index');
    Route::get('/{document}', [PublicDocumentController::class, 'show'])->name('show');
    Route::get('/{document}/download', [PublicDocumentController::class, 'download'])->name('download');
});

// 🛒 الطلبات والدفع
Route::middleware('auth')->prefix('orders')->name('orders.')->group(function () {
    Route::get('/', [OrderController::class, 'index'])->name('index');
    Route::post('/initiate/{product}', [OrderController::class, 'initiate'])->name('initiate');
    Route::get('/{order}/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/{order}/test-pay', [OrderController::class, 'testPay'])->name('test-pay');
    Route::post('/{order}/paymob', [OrderController::class, 'payWithPaymob'])->name('paymob');
    Route::get('/{order}/success', [OrderController::class, 'success'])->name('success');
});

// 📚 مكتبتي الموحدة
Route::middleware('auth')->get('/library', [LibraryController::class, 'index'])->name('library.index');

// 🎨 البورتفوليو
Route::prefix('ahmed')->name('ahmed.')->group(function () {
    Route::get('/',         [AhmedPortfolioController::class, 'home'])->name('home');
    Route::get('/about',    [AhmedPortfolioController::class, 'about'])->name('about');
    Route::get('/projects', [AhmedPortfolioController::class, 'projects'])->name('projects');
    Route::get('/contact',  [AhmedPortfolioController::class, 'contact'])->name('contact');
});

// 🔐 المصادقة
Route::get('/login',     [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login',    [LoginController::class, 'login']);
Route::post('/logout',   [LoginController::class, 'logout'])->name('logout');
Route::get('/register',  [LoginController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [LoginController::class, 'register']);

// 🛡️ لوحة التحكم
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::patch('/users/{user}/toggle-admin', [AdminController::class, 'toggleAdmin'])->name('users.toggle-admin');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');

    Route::prefix('documents')->name('documents.')->group(function () {
        Route::get('/', [AdminDocumentController::class, 'index'])->name('index');
        Route::get('/create', [AdminDocumentController::class, 'create'])->name('create');
        Route::post('/', [AdminDocumentController::class, 'store'])->name('store');
        Route::get('/{document}/edit', [AdminDocumentController::class, 'edit'])->name('edit');
        Route::match(['put', 'patch'], '/{document}', [AdminDocumentController::class, 'update'])->name('update');
        Route::patch('/{document}/toggle-status', [AdminDocumentController::class, 'toggleStatus'])->name('toggle-status');
        Route::delete('/{document}', [AdminDocumentController::class, 'destroy'])->name('destroy');
        Route::get('/{document}/download', [AdminDocumentController::class, 'download'])->name('download');
    });

    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [AdminOrderController::class, 'index'])->name('index');
        Route::get('/{order}', [AdminOrderController::class, 'show'])->name('show');
        Route::patch('/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('update-status');
        Route::delete('/{order}', [AdminOrderController::class, 'destroy'])->name('destroy');
    });
});

// 💳 Paymob Webhook & Callback
Route::post('/webhooks/paymob', [PaymobWebhookController::class, 'handle'])->name('webhooks.paymob');
Route::get('/payment/callback', [PaymobWebhookController::class, 'callback'])->name('payment.callback');
