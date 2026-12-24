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
use App\Http\Controllers\WebAuthnController;
use App\Models\Company;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/webauthn/login/options', [WebAuthnController::class, 'loginOptions'])->name('webauthn.login.options');
Route::post('/webauthn/login/verify', [WebAuthnController::class, 'loginVerify'])->name('webauthn.login.verify');

Route::get('/signup', [AuthController::class, 'showSignup'])->name('signup');
Route::post('/signup', [AuthController::class, 'signup'])->name('signup.post');

Route::middleware('jwt.auth')->group(function () {
    Route::post('/webauthn/register/options', [WebAuthnController::class, 'registerOptions'])->name('webauthn.register.options');
    Route::post('/webauthn/register/verify', [WebAuthnController::class, 'registerVerify'])->name('webauthn.register.verify');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/onboarding/company', [CompanyUnitController::class, 'showSetup'])->name('company.setup');
    Route::post('/onboarding/company', [CompanyUnitController::class, 'storeSetup'])->name('company.setup.post');
    Route::put('/onboarding/company/{company}', [CompanyUnitController::class, 'updateSetupCompany'])->name('company.setup.update');
    Route::post('/onboarding/unit', [CompanyUnitController::class, 'storeSetupUnit'])->name('company.unit.post');
    Route::post('/onboarding/godown', [CompanyUnitController::class, 'storeSetupGodown'])->name('company.godown.post');
    Route::post('/onboarding/fy', [CompanyUnitController::class, 'storeSetupFy'])->name('company.fy.post');

    Route::post('/switch-company', function (\Illuminate\Http\Request $request) {
        $request->validate(['company_id' => ['required', 'exists:companies,id']]);
        session(['active_company_id' => (int) $request->company_id]);
        return back();
    })->name('company.switch');

    Route::get('/dashboard', function () {
        if (! Company::exists()) {
            return redirect()->route('company.setup');
        }

        $user = auth()->user();
        $sessions = $user->sessions()->latest()->paginate(10, ['*'], 'sessions_page');
        $attempts = $user->loginAttempts()->latest('attempted_at')->paginate(10, ['*'], 'attempts_page');

        return view('dashboard', compact('sessions', 'attempts'));
    })->name('dashboard');
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/raw-materials', [RawMaterialController::class, 'index'])->name('raw-materials.index');
    Route::post('/raw-materials', [RawMaterialController::class, 'store'])->name('raw-materials.store');
    Route::put('/raw-materials/{product}', [RawMaterialController::class, 'update'])->name('raw-materials.update');
    Route::delete('/raw-materials/{product}', [RawMaterialController::class, 'destroy'])->name('raw-materials.destroy');

    Route::get('/production', [ProductionController::class, 'index'])->name('production.index');
    Route::post('/production', [ProductionController::class, 'store'])->name('production.store');
    Route::post('/production/bom', [ProductionController::class, 'storeBom'])->name('production.bom.store');
    Route::put('/production/{production}', [ProductionController::class, 'update'])->name('production.update');
    Route::delete('/production/{production}', [ProductionController::class, 'destroy'])->name('production.destroy');

    Route::get('/heads', [AccountHeadController::class, 'index'])->name('heads.index');
    Route::post('/heads', [AccountHeadController::class, 'store'])->name('heads.store');
    Route::put('/heads/{accountHead}', [AccountHeadController::class, 'update'])->name('heads.update');
    Route::delete('/heads/{accountHead}', [AccountHeadController::class, 'destroy'])->name('heads.destroy');

    Route::get('/settings/sales-bill', [CompanyUnitController::class, 'billSettings'])->name('settings.sales-bill');
    Route::post('/settings/sales-bill', [CompanyUnitController::class, 'updateBillSettings'])->name('settings.sales-bill.update');

    Route::get('/sales', [SalesBillController::class, 'index'])->name('sales.index');
    Route::post('/sales', [SalesBillController::class, 'store'])->name('sales.store');
    Route::delete('/sales/{salesBill}', [SalesBillController::class, 'destroy'])->name('sales.destroy');

    Route::get('/purchases', [PurchaseBillController::class, 'index'])->name('purchases.index');
    Route::post('/purchases', [PurchaseBillController::class, 'store'])->name('purchases.store');
    Route::delete('/purchases/{purchaseBill}', [PurchaseBillController::class, 'destroy'])->name('purchases.destroy');

    Route::get('/returns', [ReturnController::class, 'index'])->name('returns.index');
    Route::post('/returns', [ReturnController::class, 'store'])->name('returns.store');
    Route::delete('/returns/{returnEntry}', [ReturnController::class, 'destroy'])->name('returns.destroy');

    Route::get('/vouchers', [VoucherController::class, 'index'])->name('vouchers.index');
    Route::post('/vouchers', [VoucherController::class, 'store'])->name('vouchers.store');
    Route::delete('/vouchers/{voucher}', [VoucherController::class, 'destroy'])->name('vouchers.destroy');

    Route::get('/brs', [VoucherController::class, 'brs'])->name('brs.index');
    Route::post('/brs/{voucher}/reconcile', [VoucherController::class, 'reconcile'])->name('brs.reconcile');

    Route::get('/stock-checker', [StockController::class, 'checker'])->name('stock.checker');
    Route::get('/stock-transfer', [StockController::class, 'transfers'])->name('stock.transfer');
    Route::post('/stock-transfer', [StockController::class, 'storeTransfer'])->name('stock.transfer.store');

    Route::get('/sessions', [AuthController::class, 'sessions'])->name('sessions');
    Route::delete('/sessions-clear', [AuthController::class, 'clearSessions'])->name('sessions.clear');
    Route::delete('/sessions/{userSession}', [AuthController::class, 'destroySession'])->name('sessions.destroy');
    Route::get('/login-attempts', [AuthController::class, 'loginAttempts'])->name('login-attempts');
    Route::delete('/login-attempts-clear', [AuthController::class, 'clearLoginAttempts'])->name('login-attempts.clear');
    Route::delete('/login-attempts/{loginAttempt}', [AuthController::class, 'destroyLoginAttempt'])->name('login-attempts.destroy');
});
