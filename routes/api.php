<?php

use App\Http\Controllers\AccountHeadController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyUnitController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\PurchaseBillController;
use App\Http\Controllers\RawMaterialController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\SalesBillController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\VoucherController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('api.session')->group(function () {
    Route::get('/me', fn (Request $request) => response()->json([
        'user' => $request->user(),
        'session' => $request->attributes->get('jwt_session'),
    ]));

    Route::get('/sessions', [AuthController::class, 'sessions']);
    Route::get('/login-attempts', [AuthController::class, 'loginAttempts']);

    Route::get('/org-structure', [CompanyUnitController::class, 'index']);
    Route::post('/companies', [CompanyUnitController::class, 'storeCompany']);
    Route::post('/units', [CompanyUnitController::class, 'storeUnit']);
    Route::post('/godowns', [CompanyUnitController::class, 'storeGodown']);
    Route::post('/financial-years', [CompanyUnitController::class, 'storeFinancialYear']);

    Route::get('/products', [ProductController::class, 'index']);
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{product}', [ProductController::class, 'update']);
    Route::delete('/products/{product}', [ProductController::class, 'destroy']);

    Route::get('/raw-materials', [RawMaterialController::class, 'index']);
    Route::post('/raw-materials', [RawMaterialController::class, 'store']);
    Route::put('/raw-materials/{product}', [RawMaterialController::class, 'update']);
    Route::delete('/raw-materials/{product}', [RawMaterialController::class, 'destroy']);

    Route::get('/production', [ProductionController::class, 'index']);
    Route::post('/production', [ProductionController::class, 'store']);
    Route::post('/production/bom', [ProductionController::class, 'storeBom']);
    Route::put('/production/{production}', [ProductionController::class, 'update']);
    Route::delete('/production/{production}', [ProductionController::class, 'destroy']);

    Route::get('/heads', [AccountHeadController::class, 'index']);
    Route::post('/heads', [AccountHeadController::class, 'store']);
    Route::put('/heads/{accountHead}', [AccountHeadController::class, 'update']);
    Route::delete('/heads/{accountHead}', [AccountHeadController::class, 'destroy']);

    Route::get('/sales', [SalesBillController::class, 'index']);
    Route::post('/sales', [SalesBillController::class, 'store']);
    Route::delete('/sales/{salesBill}', [SalesBillController::class, 'destroy']);

    Route::get('/purchases', [PurchaseBillController::class, 'index']);
    Route::post('/purchases', [PurchaseBillController::class, 'store']);
    Route::delete('/purchases/{purchaseBill}', [PurchaseBillController::class, 'destroy']);

    Route::get('/returns', [ReturnController::class, 'index']);
    Route::post('/returns', [ReturnController::class, 'store']);
    Route::delete('/returns/{returnEntry}', [ReturnController::class, 'destroy']);

    Route::get('/vouchers', [VoucherController::class, 'index']);
    Route::post('/vouchers', [VoucherController::class, 'store']);
    Route::delete('/vouchers/{voucher}', [VoucherController::class, 'destroy']);

    Route::get('/stock-checker', [StockController::class, 'checker']);
    Route::get('/stock-transfer', [StockController::class, 'transfers']);
    Route::post('/stock-transfer', [StockController::class, 'storeTransfer']);
});
