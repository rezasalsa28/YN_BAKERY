<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CashierMenuController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\ProductController;
use App\Models\Product;

Route::get('/', function () {
    $featuredProducts = Product::with('category')
        ->where('is_available', true)
        ->whereNotNull('image')
        ->orderByDesc('id')
        ->take(3)
        ->get();

    if ($featuredProducts->isEmpty()) {
        $featuredProducts = Product::with('category')
            ->where('is_available', true)
            ->orderByDesc('id')
            ->take(3)
            ->get();
    }

    return view('welcome', compact('featuredProducts'));
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::get('/product', [ProductController::class, 'index'])
    ->name('product');

Route::middleware('auth')->group(function () {
    // Admin Reports & Analytics
    Route::get('/admin/reports', [DashboardController::class, 'reports'])->name('admin.reports');
    Route::get('/admin/reports/export', [DashboardController::class, 'exportReports'])->name('admin.reports.export');

    // Admin Products Management (CRUD)
    Route::resource('admin/products', AdminProductController::class)->names('admin.products');
    Route::patch('/admin/products/{product}/toggle-status', [AdminProductController::class, 'toggleStatus'])->name('admin.products.toggle-status');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

// Cashier Routes
Route::middleware('auth')->prefix('cashier')->name('cashier.')->group(function () {
    Route::get('/menu', [CashierMenuController::class, 'menu'])->name('menu');
    Route::post('/cart/add', [CashierMenuController::class, 'addToCart'])->name('cart.add');
    Route::get('/cart', [CashierMenuController::class, 'cart'])->name('cart');
    Route::post('/cart/update', [CashierMenuController::class, 'updateCart'])->name('cart.update');
    Route::post('/cart/remove', [CashierMenuController::class, 'removeFromCart'])->name('cart.remove');
    Route::post('/cart/clear', [CashierMenuController::class, 'clearCart'])->name('cart.clear');
    Route::post('/cart/checkout', [CashierMenuController::class, 'checkout'])->name('cart.checkout');
    Route::get('/purchase-history', [CashierMenuController::class, 'purchaseHistory'])->name('purchase-history');
    Route::get('/orders/{id}', [CashierMenuController::class, 'orderDetail'])->name('orders.detail');
});

