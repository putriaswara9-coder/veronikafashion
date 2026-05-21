<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TransactionController;

// Public Routes
Route::get('/', [HomeController::class, 'index']);
Route::get('/team', [TeamController::class, 'index'])->name('team.index');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginPost']);

Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'registerPost']);

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    // Admin Routes
    Route::middleware('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        Route::resource('products', ProductController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('users', UserController::class);
        
        Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions');
        Route::get('/transactions/{id}', [TransactionController::class, 'show'])->name('transactions.show');
        Route::post('/transactions/{id}/update-status', [TransactionController::class, 'updateStatus'])->name('transactions.updateStatus');

        Route::get('/admin/team', [TeamController::class, 'adminIndex'])->name('admin.team.index');
        Route::get('/admin/team/create', [TeamController::class, 'create'])->name('admin.team.create');
        Route::post('/admin/team', [TeamController::class, 'store'])->name('admin.team.store');
        Route::get('/admin/team/{id}/edit', [TeamController::class, 'edit'])->name('admin.team.edit');
        Route::put('/admin/team/{id}', [TeamController::class, 'update'])->name('admin.team.update');
        Route::delete('/admin/team/{id}', [TeamController::class, 'destroy'])->name('admin.team.destroy');
    });
    
    // Shop Routes (accessible by both admin and customer)
    Route::get('/shop', [ShopController::class, 'index'])->name('shop');
    Route::get('/shop/{id}', [ShopController::class, 'show'])->name('shop.show');
    
    // Cart Routes (accessible by authenticated users)
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::get('/cart', [CartController::class, 'view'])->name('cart');
    Route::delete('/cart/{productId}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::post('/cart/{productId}', [CartController::class, 'update'])->name('cart.update');

    // Order Routes
    Route::get('/orders/checkout', [OrderController::class, 'checkout'])->name('orders.checkout');
    Route::post('/orders/store', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    // Common Routes
    Route::get('/home', function () {
        if(auth()->user()->role === 'admin') {
            return redirect('/dashboard');
        }
        return redirect('/shop');
    });
});