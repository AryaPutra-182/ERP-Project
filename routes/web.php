<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController; // <-- PASTIKAN INI ADA
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\PurchaseOrderController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// == RUTE MODUL PRODUK (MANUAL) ==

// 1. (Read) Tampilkan Daftar (Gallery)
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// 2. (Create) Tampilkan Form Buat Baru
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');

// 3. (Create) Simpan Data Baru dari Form
Route::post('/products', [ProductController::class, 'store'])->name('products.store');

// 4. (Read) Tampilkan Halaman Detail
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// 5. (Update) Tampilkan Form Edit
Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');

// 6. (Update) Simpan Data Edit
Route::patch('/products/{product}', [ProductController::class, 'update'])->name('products.update');

// 7. (Delete) Hapus Data
Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

// ... (Semua 7 rute 'products' Anda) ...


// == RUTE MODUL PARTNER (MANUAL) ==

// 1. (Read) Tampilkan Daftar
Route::get('/partners', [PartnerController::class, 'index'])->name('partners.index');

// 2. (Create) Tampilkan Form Buat Baru
Route::get('/partners/create', [PartnerController::class, 'create'])->name('partners.create');

// 3. (Create) Simpan Data Baru dari Form
Route::post('/partners', [PartnerController::class, 'store'])->name('partners.store');

// 4. (Read) Tampilkan Halaman Detail
Route::get('/partners/{partner}', [PartnerController::class, 'show'])->name('partners.show');

// 5. (Update) Tampilkan Form Edit
Route::get('/partners/{partner}/edit', [PartnerController::class, 'edit'])->name('partners.edit');

// 6. (Update) Simpan Data Edit
Route::patch('/partners/{partner}', [PartnerController::class, 'update'])->name('partners.update');

// 7. (Delete) Hapus Data
Route::delete('/partners/{partner}', [PartnerController::class, 'destroy'])->name('partners.destroy');

Route::get('/purchase-orders', [PurchaseOrderController::class, 'index'])->name('purchase_orders.index');
Route::get('/purchase-orders/create', [PurchaseOrderController::class, 'create'])->name('purchase_orders.create');
Route::post('/purchase-orders', [PurchaseOrderController::class, 'store'])->name('purchase_orders.store');
Route::get('/purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'show'])->name('purchase_orders.show');
Route::get('/purchase-orders/{purchaseOrder}/edit', [PurchaseOrderController::class, 'edit'])->name('purchase_orders.edit');
Route::patch('/purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'update'])->name('purchase_orders.update');
Route::delete('/purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'destroy'])->name('purchase_orders.destroy');

Route::post('/purchase-orders/{purchaseOrder}/confirm', [PurchaseOrderController::class, 'confirm'])->name('purchase_orders.confirm');
Route::post('/purchase-orders/{purchaseOrder}/receive', [PurchaseOrderController::class, 'receive'])->name('purchase_orders.receive');
Route::post('/purchase-orders/{purchaseOrder}/cancel', [PurchaseOrderController::class, 'cancel'])->name('purchase_orders.cancel');