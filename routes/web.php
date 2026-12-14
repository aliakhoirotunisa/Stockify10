<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

use App\Services\AuthService;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\IncomingController;
use App\Http\Controllers\OutgoingController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AttributeController;


// ==========================================
// HALAMAN BERANDA
// ==========================================

Route::get('/', function () {
    return view('welcome');
});


// ==========================================
// HALAMAN LOGIN
// ==========================================

Route::get('/login', function () {
    return view('auth.login');
})->middleware('guest')->name('login');


// ==========================================
// GOOGLE LOGIN
// ==========================================

Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])
    ->name('google.redirect');

Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
    ->name('google.callback');


// ==========================================
// PROSES LOGIN EMAIL DAN PASSWORD
// ==========================================

Route::post('/login', function (
    Request $request,
    AuthService $authService
) {

    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    // Kunci berdasarkan email dan IP.
    $key = Str::transliterate(
        Str::lower($request->input('email')) . '|' . $request->ip()
    );

    // Maksimal 5 percobaan gagal dalam 60 detik.
    if (RateLimiter::tooManyAttempts($key, 5)) {

        $seconds = RateLimiter::availableIn($key);

        return back()
            ->withErrors([
                'email' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.",
            ])
            ->onlyInput('email');
    }

    // Proses login melalui AuthService.
    $authenticated = $authService->loginWithCredentials(
        $credentials,
        $request->ip()
    );

    if ($authenticated) {

        RateLimiter::clear($key);

        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    // Catat percobaan login yang gagal.
    RateLimiter::hit($key, 60);

    return back()
        ->withErrors([
            'email' => 'Email atau password salah, atau akun tidak aktif.',
        ])
        ->onlyInput('email');

})->middleware('guest')->name('login.process');


// ==========================================
// SEMUA HALAMAN SETELAH LOGIN
// ==========================================

Route::middleware(['auth', 'active'])->group(function () {

    // ======================================
    // DASHBOARD: SEMUA ROLE
    // ======================================

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    // ======================================
    // PRODUK: SEMUA ROLE BOLEH MELIHAT
    // DAN EXPORT
    // ======================================

    Route::middleware('role:admin,manager,staff')->group(function () {

        Route::get('/products', [ProductController::class, 'index'])
            ->name('products.index');

        Route::get('/products/export', [ProductController::class, 'export'])
            ->name('products.export');

    });


    // ======================================
    // PRODUK: KHUSUS MANAGER BOLEH MENGELOLA
    // ======================================

    Route::middleware('role:manager')->group(function () {

        Route::get('/products/create', function () {
            return redirect()->route('products.index');
        })->name('products.create');

        Route::post('/products', [ProductController::class, 'store'])
            ->name('products.store');

        Route::post('/products/import', [ProductController::class, 'import'])
            ->name('products.import');

        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])
            ->name('products.edit');

        Route::put('/products/{product}', [ProductController::class, 'update'])
            ->name('products.update');

        Route::patch('/products/{product}', [ProductController::class, 'update']);

        Route::delete('/products/{product}', [ProductController::class, 'destroy'])
            ->name('products.destroy');

    });


    // ======================================
    // SUPPLIER: ADMIN DAN MANAGER BOLEH MELIHAT
    // ======================================

    Route::middleware('role:admin,manager')->group(function () {

        Route::get('/suppliers', [SupplierController::class, 'index'])
            ->name('suppliers.index');

    });


    // ======================================
    // SUPPLIER: KHUSUS ADMIN BOLEH MENGELOLA
    // ======================================

    Route::middleware('role:admin')->group(function () {

        Route::get('/suppliers/create', function () {
            return redirect()->route('suppliers.index');
        })->name('suppliers.create');

        Route::post('/suppliers', [SupplierController::class, 'store'])
            ->name('suppliers.store');

        Route::get('/suppliers/{supplier}/edit', [SupplierController::class, 'edit'])
            ->name('suppliers.edit');

        Route::put('/suppliers/{supplier}', [SupplierController::class, 'update'])
            ->name('suppliers.update');

        Route::patch('/suppliers/{supplier}', [SupplierController::class, 'update']);

        Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy'])
            ->name('suppliers.destroy');

    });


    // ======================================
    // BARANG MASUK: SEMUA ROLE BOLEH MELIHAT
    // ======================================

    Route::middleware('role:admin,manager,staff')->group(function () {

        Route::get('/incomings', [IncomingController::class, 'index'])
            ->name('incomings.index');

    });


    // ======================================
    // BARANG MASUK: MANAGER DAN STAFF BOLEH MEMBUAT
    // ======================================

    Route::middleware('role:manager,staff')->group(function () {

        Route::post('/incomings', [IncomingController::class, 'store'])
            ->name('incomings.store');

    });


    // ======================================
    // HAPUS BARANG MASUK: ADMIN DAN MANAGER
    // ======================================

    Route::middleware('role:manager')->group(function () {

    Route::delete('/incomings/{incoming}', [IncomingController::class, 'destroy'])
        ->name('incomings.destroy');

});


    // ======================================
    // BARANG KELUAR: SEMUA ROLE BOLEH MELIHAT
    // ======================================

    Route::middleware('role:admin,manager,staff')->group(function () {

        Route::get('/outgoings', [OutgoingController::class, 'index'])
            ->name('outgoings.index');

    });


    // ======================================
    // BARANG KELUAR: MANAGER DAN STAFF BOLEH MEMBUAT
    // ======================================

    Route::middleware('role:manager,staff')->group(function () {

        Route::post('/outgoings', [OutgoingController::class, 'store'])
            ->name('outgoings.store');

    });


    // ======================================
    // HAPUS BARANG KELUAR: ADMIN DAN MANAGER
    // ======================================

   Route::middleware('role:manager')->group(function () {

    Route::delete('/outgoings/{outgoing}', [OutgoingController::class, 'destroy'])
        ->name('outgoings.destroy');

});


    // ======================================
    // KONFIRMASI TRANSAKSI: KHUSUS STAFF
    // ======================================

    Route::middleware('role:staff')->group(function () {

        Route::post('/incomings/{incoming}/confirm', [IncomingController::class, 'confirm'])
            ->name('incomings.confirm');

        Route::post('/outgoings/{outgoing}/confirm', [OutgoingController::class, 'confirm'])
            ->name('outgoings.confirm');

    });


    // ======================================
    // STOCK OPNAME: SEMUA ROLE BOLEH MELIHAT
    // ======================================

    Route::middleware('role:admin,manager,staff')->group(function () {

        Route::get('/stock-opnames', [StockOpnameController::class, 'index'])
            ->name('stock-opnames.index');

    });


    // ======================================
    // STOCK OPNAME: MANAGER DAN STAFF
    // ======================================

    Route::middleware('role:manager,staff')->group(function () {

        Route::post('/stock-opnames', [StockOpnameController::class, 'store'])
            ->name('stock-opnames.store');

    });


    // ======================================
    // LAPORAN: SEMUA ROLE
    // ======================================

    Route::middleware('role:admin,manager,staff')->group(function () {

    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    Route::get('/reports/export', [ReportController::class, 'export'])
        ->name('reports.export');

});;


    // ======================================
    // MANAJEMEN PENGGUNA: KHUSUS ADMIN
    // ======================================

    Route::middleware('role:admin')->group(function () {

        Route::resource('users', UserController::class)
            ->except(['show']);

    });


    // ======================================
    // AUDIT LOG: KHUSUS ADMIN
    // ======================================

    Route::middleware('role:admin')->group(function () {

        Route::get('/audit-logs', [AuditLogController::class, 'index'])
            ->name('audit-logs.index');

    });


    // ======================================
    // KATEGORI: ADMIN DAN MANAGER BOLEH MELIHAT
    // ======================================

    Route::middleware('role:admin,manager')->group(function () {

        Route::get('/categories', [CategoryController::class, 'index'])
            ->name('categories.index');

    });


    // ======================================
    // KATEGORI: KHUSUS ADMIN BOLEH MENGELOLA
    // ======================================

    Route::middleware('role:admin')->group(function () {

        Route::post('/categories', [CategoryController::class, 'store'])
            ->name('categories.store');

        Route::put('/categories/{category}', [CategoryController::class, 'update'])
            ->name('categories.update');

        Route::patch('/categories/{category}', [CategoryController::class, 'update']);

        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
            ->name('categories.destroy');

    });


    // ======================================
    // ATRIBUT: ADMIN DAN MANAGER BOLEH MELIHAT
    // ======================================

    Route::middleware('role:admin,manager')->group(function () {

        Route::get('/attributes', [AttributeController::class, 'index'])
            ->name('attributes.index');

    });


    // ======================================
    // ATRIBUT: KHUSUS ADMIN BOLEH MENGELOLA
    // ======================================

    Route::middleware('role:admin')->group(function () {

        Route::post('/attributes', [AttributeController::class, 'store'])
            ->name('attributes.store');

        Route::put('/attributes/{attribute}', [AttributeController::class, 'update'])
            ->name('attributes.update');

        Route::patch('/attributes/{attribute}', [AttributeController::class, 'update']);

        Route::delete('/attributes/{attribute}', [AttributeController::class, 'destroy'])
            ->name('attributes.destroy');

    });


    // ======================================
    // LOGOUT
    // ======================================

    Route::post('/logout', function (
        Request $request,
        AuthService $authService
    ) {

        // Proses logout dan pencatatan aktivitas melalui AuthService.
        $authService->logout($request->ip());

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');

    })->name('logout');

});
