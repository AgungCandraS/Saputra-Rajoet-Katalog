<?php

use App\Http\Controllers\Admin\ContentAdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InquiryAdminController;
use App\Http\Controllers\Admin\ProductAdminController;
use App\Http\Controllers\Admin\ProductCategoryAdminController;
use App\Http\Controllers\Admin\SettingAdminController;
use App\Http\Controllers\Admin\UserAdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

$admin_path = env('ADMIN_PATH', 'sr-admin');

Route::middleware('web')->group(function () use ($admin_path) {
    // Public Routes
    Route::get('/login', fn () => redirect()->route('admin.login'))->name('login');
    Route::get('/dashboard', fn () => redirect()->route('admin.dashboard'))->middleware(['auth', 'admin'])->name('dashboard');
    Route::get('/', [ProductController::class, 'index'])->name('home');
    Route::get('/catalog', [ProductController::class, 'catalog'])->name('catalog');
    Route::get('/produk/{product:slug}', [ProductController::class, 'show'])->name('product.show');
    Route::view('/about', 'pages.about')->name('about');
    Route::get('/contact', fn () => view('pages.contact'))->name('contact');
    Route::post('/contact', [ContactController::class, 'store'])
        ->middleware('throttle:3,1')
        ->name('contact.submit');

    // Admin Area
    Route::prefix($admin_path)->name('admin.')->middleware(['auth', 'admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('products', ProductAdminController::class)->except(['show']);
        Route::post('products/{product}/toggle-featured', [ProductAdminController::class, 'toggleFeatured'])->name('products.toggle-featured');
        Route::resource('categories', ProductCategoryAdminController::class)->except(['show']);
        Route::resource('users', UserAdminController::class)->except(['show']);

        // Banner Carousel
        Route::get('content', [ContentAdminController::class, 'index'])->name('content.index');
        Route::post('content/banner', [ContentAdminController::class, 'storeBanner'])->name('content.banner.store');
        Route::delete('content/banner/{banner}', [ContentAdminController::class, 'destroyBanner'])->name('content.banner.destroy');

        // Inquiries / Pesan Masuk
        Route::get('inquiries', [InquiryAdminController::class, 'index'])->name('inquiries.index');
        Route::get('inquiries/{inquiry}', [InquiryAdminController::class, 'show'])->name('inquiries.show');
        Route::delete('inquiries/{inquiry}', [InquiryAdminController::class, 'destroy'])->name('inquiries.destroy');

        // General Settings
        Route::get('settings', [SettingAdminController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingAdminController::class, 'update'])->name('settings.update');
    });
});

require __DIR__.'/auth.php';
