<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DesignerController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\OrderStatusController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $collections = \App\Models\Collection::with('designer')->where('is_published', true)->limit(6)->get();
    return view('home', compact('collections'));
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Public Routes (Non-admin use cases)
Route::prefix('collections')->name('collections.')->group(function () {
    Route::get('/', [CollectionController::class, 'index'])->name('index');
    Route::get('/{collection}', [CollectionController::class, 'show'])->name('show');
    Route::get('/{collection}/products', [CollectionController::class, 'products'])->name('products');
});

Route::prefix('products')->name('products.')->group(function () {
    Route::get('/{product}', [ProductController::class, 'show'])->name('show');
});

// Cart Routes
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add/{product}', [CartController::class, 'add'])->name('add');
    Route::put('/update/{product}', [CartController::class, 'update'])->name('update');
    Route::delete('/remove/{product}', [CartController::class, 'remove'])->name('remove');
    Route::delete('/clear', [CartController::class, 'clear'])->name('clear');
});

Route::prefix('orders')->name('orders.')->middleware('auth')->group(function () {
    Route::get('/create', [OrderController::class, 'create'])->name('create');
    Route::post('/', [OrderController::class, 'store'])->name('store');
    Route::get('/{order}', [OrderController::class, 'show'])->name('show');
});

// Manager Routes
Route::prefix('manager')->name('manager.')->middleware(['auth', 'role:manager,admin'])->group(function () {
    Route::get('/', [ManagerController::class, 'index'])->name('dashboard');
    Route::get('/orders/{order}', [ManagerController::class, 'showOrder'])->name('orders.show');
    Route::put('/orders/{order}/status', [ManagerController::class, 'updateOrderStatus'])->name('orders.update-status');
});

// Admin Routes (CRUD for Designers, Collections, Products, Orders, Users, Roles, Order Statuses)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    // Admin Dashboard
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    
    // User Management
    Route::resource('users', UserController::class);
    
    // Role Management
    Route::resource('roles', RoleController::class);
    
    // Order Status Management
    Route::resource('order-statuses', OrderStatusController::class);
    
    // Designer Routes
    Route::resource('designers', DesignerController::class);
    
    // Collection Routes
    Route::get('collections', [CollectionController::class, 'adminIndex'])->name('collections.index');
    Route::get('collections/create', [CollectionController::class, 'create'])->name('collections.create');
    Route::post('collections', [CollectionController::class, 'store'])->name('collections.store');
    Route::get('collections/{collection}', [CollectionController::class, 'adminShow'])->name('collections.show');
    Route::get('collections/{collection}/edit', [CollectionController::class, 'edit'])->name('collections.edit');
    Route::put('collections/{collection}', [CollectionController::class, 'update'])->name('collections.update');
    Route::delete('collections/{collection}', [CollectionController::class, 'destroy'])->name('collections.destroy');
    
    // Product Routes
    Route::resource('products', ProductController::class);
    Route::get('products/{product}/admin', [ProductController::class, 'adminShow'])->name('products.admin-show');
    
    // Order Routes
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [OrderController::class, 'adminShow'])->name('orders.show');
    Route::get('orders/{order}/edit', [OrderController::class, 'edit'])->name('orders.edit');
    Route::put('orders/{order}', [OrderController::class, 'update'])->name('orders.update');
    Route::delete('orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
