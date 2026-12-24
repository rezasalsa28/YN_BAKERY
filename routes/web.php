<?php

use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminPromoController;
use App\Http\Controllers\CashierMenuController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Models\Product;
use App\Models\Promo;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', function () {
    $featuredProducts = Product::with('category')
        ->where('is_available', true)
        ->whereNotNull('image')
        ->orderByDesc('id')
        ->take(3)
        ->get();
    $promos = Promo::active()->latest()->get();

    if ($featuredProducts->isEmpty()) {
        $featuredProducts = Product::with('category')
            ->where('is_available', true)
            ->orderByDesc('id')
            ->take(3)
            ->get();
    }

    return view('welcome', compact('featuredProducts', 'promos'));
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::get('/product', [ProductController::class, 'index'])
    ->name('product');

Route::middleware('auth')->group(function () {
    // Admin Reports & Analytics
    Route::get('/admin/reports', [DashboardController::class, 'reports'])->name('admin.reports');
    Route::get('/admin/top-products', [DashboardController::class, 'topProducts'])->name('admin.top-products');

    // Admin Products Management (CRUD)
    Route::resource('admin/products', AdminProductController::class)->names('admin.products');
    Route::patch('/admin/products/{product}/toggle-status', [AdminProductController::class, 'toggleStatus'])->name('admin.products.toggle-status');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Promo
    Route::get('/promos', [AdminPromoController::class, 'index'])->name('admin.promos.index');
    Route::get('/promos/create', [AdminPromoController::class, 'create'])->name('admin.promos.create');
    Route::post('/promos', [AdminPromoController::class, 'store'])->name('admin.promos.store');
    Route::get('/promos/{promo}/edit', [AdminPromoController::class, 'edit'])->name('admin.promos.edit');
    Route::put('/promos/{promo}', [AdminPromoController::class, 'update'])->name('admin.promos.update');
    Route::delete('/promos/{promo}', [AdminPromoController::class, 'destroy'])->name('admin.promos.destroy');
});

require __DIR__ . '/auth.php';


// Customer Routes
Route::middleware(['auth'])->prefix('customer')->name('customer.')->group(function () {
    // Keranjang
    Route::get('/cart', [\App\Http\Controllers\Customer\CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [\App\Http\Controllers\Customer\CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/{cart}', [\App\Http\Controllers\Customer\CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cart}', [\App\Http\Controllers\Customer\CartController::class, 'destroy'])->name('cart.destroy');

    // Checkout / Payment
    Route::get('/checkout', [\App\Http\Controllers\Customer\CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [\App\Http\Controllers\Customer\CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/{order}/payment', [\App\Http\Controllers\Customer\CheckoutController::class, 'payment'])->name('checkout.payment');
    Route::post('/checkout/{order}/upload-proof', [\App\Http\Controllers\Customer\CheckoutController::class, 'uploadProof'])->name('checkout.uploadProof');

    // Riwayat Pesanan
    Route::get('/orders', [\App\Http\Controllers\Customer\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [\App\Http\Controllers\Customer\OrderController::class, 'show'])->name('orders.show');

    // Favorit
    Route::get('/favorites', [\App\Http\Controllers\Customer\FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorites/{product}', [\App\Http\Controllers\Customer\FavoriteController::class, 'toggle'])->name('favorites.toggle');

    // Profil Customer
    Route::get('/profile', [\App\Http\Controllers\Customer\CustomerProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [\App\Http\Controllers\Customer\CustomerProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [\App\Http\Controllers\Customer\CustomerProfileController::class, 'updatePassword'])->name('profile.password');
});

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

// Serve public storage uploads safely even when public/storage symlink is unavailable
Route::get('/media/{path}', function (string $path) {
    $cleanPath = ltrim(str_replace('\\', '/', $path), '/');

    if ($cleanPath === '' || str_contains($cleanPath, '..') || str_contains($cleanPath, "\0")) {
        abort(404);
    }

    if (!Storage::disk('public')->exists($cleanPath)) {
        abort(404);
    }

    return Storage::disk('public')->response(
        $cleanPath,
        null,
        ['Cache-Control' => 'public, max-age=86400']
    );
})->where('path', '.*')->name('media.serve');

