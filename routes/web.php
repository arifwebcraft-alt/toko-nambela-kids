<?php

use App\Http\Controllers\OwnerController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CustomerAccountController;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Route;



// Jalur Khusus Pemilik Toko (Owner)
Route::middleware(['auth', 'owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerController::class, 'index'])->name('dashboard');
    Route::get('/report/pdf', [OwnerController::class, 'exportPdf'])->name('report.pdf');
});
// Halaman Publik Toko
Route::get('/', [ShopController::class, 'index'])->name('home');
Route::get('/produk/{slug}', [ShopController::class, 'show'])->name('product.show');

Route::view('/help', 'shop.help')->name('help');


// Jalur Customer (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Keranjang Belanja
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [ShopController::class, 'addToCart'])->name('cart.add');
    Route::patch('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');

    // Checkout & Riwayat Pesanan + Ulasan + Upload Ulang Bukti + Cetak Invoice
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout.process');
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('orders.my');
    Route::post('/orders/{order}/review', [OrderController::class, 'storeReview'])->name('orders.review');
    Route::patch('/orders/{order}/receive', [OrderController::class, 'markReceived'])->name('orders.receive');
    Route::post('/orders/{order}/reupload-proof', [OrderController::class, 'reuploadProof'])->name('orders.reupload');
    Route::get('/orders/{order}/invoice', [OrderController::class, 'printInvoice'])->name('orders.invoice');
    // Midtrans Snap QRIS & Virtual Account
    Route::post('/orders/{order}/snap-token', [OrderController::class, 'getSnapToken'])->name('orders.snap-token');
    Route::post('/orders/{order}/midtrans-success', [OrderController::class, 'midtransSuccess'])->name('orders.midtrans-success');

    // Pengaturan Akun Pelanggan
    Route::get('/account/settings', [CustomerAccountController::class, 'edit'])->name('account.settings');
    Route::put('/account/settings', [CustomerAccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::put('/account/password', [CustomerAccountController::class, 'updatePassword'])->name('account.password.update');
});

// Jalur khusus Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard', [
            'totalCategories' => Category::count(),
            'totalProducts' => Product::count(),
            'totalOrders' => Order::count(),
        ]);
    })->name('dashboard');

    Route::get('/orders/check-new', [OrderController::class, 'checkNewOrders'])->name('orders.check');

    Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);
    Route::resource('products', ProductController::class)->except(['create', 'show', 'edit']);
    Route::resource('orders', OrderController::class)->only(['index', 'update']);
});

require __DIR__.'/auth.php';