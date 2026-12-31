<?php
use App\Http\Controllers\{ShopController as Shop, AdminController as Admin, PdfController as PdfC};
use Illuminate\Support\Facades\Route;

// Shop
Route::get('/', [Shop::class, 'index']);
Route::get('/product/{product}', [Shop::class, 'show']);
Route::get('/cart', [Shop::class, 'cart']);
Route::post('/cart', [Shop::class, 'addToCart']);
Route::post('/cart/{id}', [Shop::class, 'updateCart']);

// Login and register
Route::view('/login', 'auth')->name('login');
Route::view('/register', 'auth', ['register' => true]);
Route::post('/login', [Shop::class, 'login'])->middleware('throttle:6,1');
Route::post('/register', [Shop::class, 'register']);

// Customer
Route::middleware('auth')->group(function () {
    Route::post('/logout', [Shop::class, 'logout']);
    Route::post('/checkout', [Shop::class, 'checkout']);
    Route::get('/my-orders', [Shop::class, 'myOrders']);
    Route::get('/my-orders/pdf', [PdfC::class, 'myPurchases']);
    Route::get('/order/{order:order_no}', [Shop::class, 'result']);
    Route::get('/order/{order:order_no}/pdf', [PdfC::class, 'invoice']);
});

// SSLCommerz callback (no session or CSRF)
Route::post('/payment/{result}', [Shop::class, 'callback'])->withoutMiddleware('web');

// Admin
Route::middleware(['auth', 'can:admin'])->prefix('admin')->group(function () {
    Route::get('/', [Admin::class, 'dashboard']);
    Route::get('/products', [Admin::class, 'products']);
    Route::get('/products/create', [Admin::class, 'form']);
    Route::get('/products/{product}', [Admin::class, 'form']);
    Route::post('/products', [Admin::class, 'save']);
    Route::post('/products/{product}', [Admin::class, 'save']);
    Route::get('/categories', [Admin::class, 'categories']);
    Route::post('/categories', [Admin::class, 'addCategory']);
    Route::post('/categories/{category}/delete', [Admin::class, 'deleteCategory']);
    Route::get('/pos', [Admin::class, 'posPage']);
    Route::post('/pos', [Admin::class, 'pos']);
    Route::get('/orders', [Admin::class, 'orders']);
    Route::get('/report', [PdfC::class, 'sales']);
});
