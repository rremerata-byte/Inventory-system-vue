<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ActivityLogController;

// All API endpoints require authentication via session
Route::middleware(['web', 'auth:web'])->name('api.')->group(function () {
    // User info
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'apiIndex']);
    Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard']);

    // Products API
    Route::apiResource('products', ProductController::class);

    // Categories API
    Route::apiResource('categories', CategoryController::class);

    // Sales API
    Route::apiResource('sales', SaleController::class);
    Route::post('/stock/add', [ProductController::class, 'addStock']);

    // Purchase Orders API
    Route::get('/purchase-orders', [App\Http\Controllers\PurchaseOrderController::class, 'index']);
    Route::post('/purchase-orders', [App\Http\Controllers\PurchaseOrderController::class, 'store']);
    Route::put('/purchase-orders/{id}', [App\Http\Controllers\PurchaseOrderController::class, 'update']);
    Route::post('/purchase-orders/{id}/receive', [App\Http\Controllers\PurchaseOrderController::class, 'receive']);
    Route::delete('/purchase-orders/{id}', [App\Http\Controllers\PurchaseOrderController::class, 'destroy']);

    // Activity Logs API
    Route::get('/logs', [ActivityLogController::class, 'apiIndex']);

    // Profile API
    Route::put('/user/profile', function (Request $request) {
        $user = $request->user();
        $user->update($request->only(['name', 'email']));
        if ($request->password) {
            $user->password = bcrypt($request->password);
            $user->save();
        }
        return $user;
    });
});


