<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\FarmerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\UnitController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\DeliveryController;
use App\Http\Controllers\Admin\SettingController;

use App\Http\Controllers\FrontendController;

Route::get('/', [FrontendController::class, 'index'])->name('home');

Route::prefix('admin')->group(function () {
    Route::get('/', 'App\Http\Controllers\Admin\DashboardController@index')->name('admin.dashboard');
    
    // Products
    Route::get('/products', [ProductController::class, 'index'])->name('admin.products');
    Route::get('/products/pending', [ProductController::class, 'pending'])->name('admin.products.pending');
    Route::get('/products/create', [ProductController::class, 'create'])->name('admin.products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('admin.products.store');
    Route::get('/products/{id}', [ProductController::class, 'show'])->name('admin.products.show');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('admin.products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('admin.products.update');
    Route::post('/products/{id}/approve', [ProductController::class, 'approve'])->name('admin.products.approve');
    Route::post('/products/{id}/reject', [ProductController::class, 'reject'])->name('admin.products.reject');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('admin.products.destroy');

    // Categories
    Route::get('/categories', [CategoryController::class, 'index'])->name('admin.categories');
    Route::post('/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');

    // Units
    Route::get('/units', [UnitController::class, 'index'])->name('admin.units');
    Route::post('/units', [UnitController::class, 'store'])->name('admin.units.store');
    Route::put('/units/{id}', [UnitController::class, 'update'])->name('admin.units.update');
    Route::delete('/units/{id}', [UnitController::class, 'destroy'])->name('admin.units.destroy');
    
    // Orders
    Route::get('/orders/{status?}', [OrderController::class, 'index'])->name('admin.orders');
    Route::get('/order/{id}', [OrderController::class, 'show'])->name('admin.orders.show');
    Route::post('/order/{id}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.status');
    
    // Delivery
    Route::get('/delivery/tracking/{type?}', [DeliveryController::class, 'index'])->name('admin.delivery');
    Route::get('/delivery/assign/{orderId}', [DeliveryController::class, 'assignView'])->name('admin.delivery.assign.view');
    Route::post('/delivery/assign/{orderId}', [DeliveryController::class, 'assignPartner'])->name('admin.delivery.assign');
    Route::post('/delivery/partner', [DeliveryController::class, 'storePartner'])->name('admin.delivery.partner.store');
    Route::post('/delivery/order/{orderId}/status', [DeliveryController::class, 'updateStatus'])->name('admin.delivery.order.status');
    
    // Customers
    Route::get('/customer/{status?}', [App\Http\Controllers\Admin\CustomerController::class, 'index'])->name('admin.customer');
    Route::get('/customer/{id}', [App\Http\Controllers\Admin\CustomerController::class, 'show'])->name('admin.customer.show');
    Route::get('/customer/{id}/edit', [App\Http\Controllers\Admin\CustomerController::class, 'edit'])->name('admin.customer.edit');
    Route::put('/customer/{id}', [App\Http\Controllers\Admin\CustomerController::class, 'update'])->name('admin.customer.update');
    Route::post('/customer/{id}/block', [App\Http\Controllers\Admin\CustomerController::class, 'block'])->name('admin.customer.block');
    Route::post('/customer/{id}/unblock', [App\Http\Controllers\Admin\CustomerController::class, 'unblock'])->name('admin.customer.unblock');
    Route::delete('/customer/{id}', [App\Http\Controllers\Admin\CustomerController::class, 'destroy'])->name('admin.customer.destroy');

    // Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('admin.settings');
    Route::post('/settings', [SettingController::class, 'update'])->name('admin.settings.update');

    // Orders
    Route::get('/orders', [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('admin.orders');
    Route::get('/orders/{id}/edit', [App\Http\Controllers\Admin\OrderController::class, 'edit'])->name('admin.orders.edit');
    Route::put('/orders/{id}', [App\Http\Controllers\Admin\OrderController::class, 'update'])->name('admin.orders.update');
    Route::delete('/orders/{id}', [App\Http\Controllers\Admin\OrderController::class, 'destroy'])->name('admin.orders.destroy');

    // Farmer Management
    Route::get('/farmers/pending', [FarmerController::class, 'pending'])->name('admin.farmers.pending');
    Route::get('/farmers/approved', [FarmerController::class, 'approved'])->name('admin.farmers.approved');
    Route::get('/farmers/blocked', [FarmerController::class, 'blocked'])->name('admin.farmers.blocked');
    Route::get('/farmers/{id}', [FarmerController::class, 'show'])->name('admin.farmers.show');
    Route::post('/farmers/{id}/verify', [FarmerController::class, 'verify'])->name('admin.farmers.verify');
    Route::post('/farmers/{id}/reject', [FarmerController::class, 'reject'])->name('admin.farmers.reject');
    Route::post('/farmers/{id}/block', [FarmerController::class, 'block'])->name('admin.farmers.block');
    Route::post('/farmers/{id}/unblock', [FarmerController::class, 'unblock'])->name('admin.farmers.unblock');

    // Generic Admin Pages
    Route::get('/{page}', [PageController::class, 'show'])
        ->where('page', 'analytics|offers|inventory|sales|newsletter|settings')
        ->name('admin.page');
});

require __DIR__.'/auth.php';
