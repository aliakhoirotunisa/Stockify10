
<?php

use Illuminate\Support\Str;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\PasswordReset;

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


/*
|--------------------------------------------------------------------------
| HALAMAN BERANDA
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});


/*
|--------------------------------------------------------------------------
| LUPA PASSWORD
|--------------------------------------------------------------------------
*/

Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->middleware('guest')->name('password.request');


Route::post('/forgot-password', function (Request $request) {

    $request->validate([
        'email' => ['required', 'email'],
    ]);

    $status = Password::sendResetLink(
        $request->only('email')
    );

    return $status === Password::RESET_LINK_SENT
        ? back()->with('status', __($status))
        : back()->withErrors([
            'email' => __($status),
        ]);

})->middleware('guest')->name('password.email');


/*
|--------------------------------------------------------------------------
| RESET PASSWORD
|--------------------------------------------------------------------------
*/

Route::get('/reset-password/{token}', function (
    Request $request,
    string $token
) {
    return view('auth.reset-password', [
        'token' => $token,
        'email' => $request->query('email'),
    ]);

})->middleware('guest')->name('password.reset');


Route::post('/reset-password', function (Request $request) {

    $request->validate([
        'token' => ['required'],
        'email' => ['required', 'email'],
        'password' => ['required', 'min:8', 'confirmed'],
    ]);

    $status = Password::reset(
        $request->only(
            'email',
            'password',
            'password_confirmation',
            'token'
        ),

        function ($user, $password) {

            $user->forceFill([
                'password' => Hash::make($password),
            ])->save();

            event(new PasswordReset($user));
        }
    );

    return $status === Password::PASSWORD_RESET
        ? redirect()->route('login')->with(
            'status',
            __($status)
        )
        : back()->withErrors([
            'email' => [__($status)],
        ]);

})->middleware('guest')->name('password.update');


/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {
    return view('auth.login');
})->middleware('guest')->name('login');


/*
|--------------------------------------------------------------------------
| GOOGLE LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])
    ->middleware('guest')
    ->name('google.redirect');

Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
    ->middleware('guest')
    ->name('google.callback');

/*
|--------------------------------------------------------------------------
| PROSES LOGIN
|--------------------------------------------------------------------------
*/

Route::post('/login', function (
    Request $request,
    AuthService $authService
) {

    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    $key = Str::transliterate(
        Str::lower($request->input('email')) . '|' . $request->ip()
    );

    if (RateLimiter::tooManyAttempts($key, 5)) {

        $seconds = RateLimiter::availableIn($key);

        return back()
            ->withErrors([
                'email' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.",
            ])
            ->onlyInput('email');
    }

    $authenticated = $authService->loginWithCredentials(
        $credentials,
        $request->ip()
    );

    if ($authenticated) {

        RateLimiter::clear($key);

        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    RateLimiter::hit($key, 60);

    return back()
        ->withErrors([
            'email' => 'Email atau password salah, atau akun tidak aktif.',
        ])
        ->onlyInput('email');

})->middleware('guest')->name('login.process');


/*
|--------------------------------------------------------------------------
| SEMUA ROUTE SETELAH LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'active'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD - SEMUA ROLE
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | PRODUK
    |--------------------------------------------------------------------------
    */

    // Semua role dapat melihat dan mengekspor produk.
    Route::middleware('role:admin,manager,staff')->group(function () {

        Route::get('/products', [ProductController::class, 'index'])
            ->name('products.index');

        Route::get('/products/export', [ProductController::class, 'export'])
            ->name('products.export');

        Route::get('/products/export-csv', [ProductController::class, 'exportCsv'])
            ->name('products.export.csv');

    });

    // Khusus Manager dapat mengelola produk.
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

        // Menonaktifkan produk tanpa menghapus riwayat transaksi.
        Route::patch(
            '/products/{product}/deactivate',
            [ProductController::class, 'deactivate']
        )->name('products.deactivate');

        // Mengaktifkan kembali produk.
        Route::patch(
            '/products/{product}/activate',
            [ProductController::class, 'activate']
        )->name('products.activate');

    });


    /*
    |--------------------------------------------------------------------------
    | SUPPLIER
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,manager')->group(function () {

        Route::get('/suppliers', [SupplierController::class, 'index'])
            ->name('suppliers.index');

    });

// Khusus Admin dapat mengelola supplier.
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

    // Menonaktifkan supplier tanpa menghapus riwayat transaksi.
    Route::patch('/suppliers/{supplier}/deactivate', [SupplierController::class, 'deactivate'])
        ->name('suppliers.deactivate');

    // Mengaktifkan kembali supplier.
    Route::patch('/suppliers/{supplier}/activate', [SupplierController::class, 'activate'])
        ->name('suppliers.activate');

});



    /*
    |--------------------------------------------------------------------------
    | BARANG MASUK
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,manager,staff')->group(function () {

        Route::get('/incomings', [IncomingController::class, 'index'])
            ->name('incomings.index');

    });

    Route::middleware('role:manager,staff')->group(function () {

        Route::post('/incomings', [IncomingController::class, 'store'])
            ->name('incomings.store');

    });

    Route::middleware('role:staff')->group(function () {

        Route::post('/incomings/{incoming}/confirm', [IncomingController::class, 'confirm'])
            ->name('incomings.confirm');

    });

    // Khusus Manager dapat menghapus transaksi barang masuk.
    Route::middleware('role:manager')->group(function () {

        Route::delete('/incomings/{incoming}', [IncomingController::class, 'destroy'])
            ->name('incomings.destroy');

    });


    /*
    |--------------------------------------------------------------------------
    | BARANG KELUAR
    |--------------------------------------------------------------------------
    */

    // Semua role dapat melihat daftar barang keluar.
    Route::middleware('role:admin,manager,staff')->group(function () {

        Route::get('/outgoings', [OutgoingController::class, 'index'])
            ->name('outgoings.index');

    });

    // Manager dan Staff dapat membuat transaksi barang keluar.
    Route::middleware('role:manager,staff')->group(function () {

        Route::post('/outgoings', [OutgoingController::class, 'store'])
            ->name('outgoings.store');

    });

    // Staff bertugas mengonfirmasi transaksi barang keluar.
    Route::middleware('role:staff')->group(function () {

        Route::post('/outgoings/{outgoing}/confirm', [OutgoingController::class, 'confirm'])
            ->name('outgoings.confirm');

    });

    // Khusus Manager dapat menghapus transaksi barang keluar.
    Route::middleware('role:manager')->group(function () {

        Route::delete('/outgoings/{outgoing}', [OutgoingController::class, 'destroy'])
            ->name('outgoings.destroy');

    });


    /*
    |--------------------------------------------------------------------------
    | STOCK OPNAME
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,manager,staff')->group(function () {

        Route::get('/stock-opnames', [StockOpnameController::class, 'index'])
            ->name('stock-opnames.index');

    });

    Route::middleware('role:manager,staff')->group(function () {

        Route::post('/stock-opnames', [StockOpnameController::class, 'store'])
            ->name('stock-opnames.store');

    });


    /*
    |--------------------------------------------------------------------------
    | LAPORAN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,manager,staff')->group(function () {

        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

        Route::get('/reports/export', [ReportController::class, 'export'])
            ->name('reports.export');

    });


    /*
    |--------------------------------------------------------------------------
    | MANAJEMEN PENGGUNA - KHUSUS ADMIN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {

        Route::resource('users', UserController::class)
            ->except(['show']);

    });


    /*
    |--------------------------------------------------------------------------
    | AUDIT LOG - KHUSUS ADMIN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {

        Route::get('/audit-logs', [AuditLogController::class, 'index'])
            ->name('audit-logs.index');

    });


    /*
    |--------------------------------------------------------------------------
    | KATEGORI - KHUSUS ADMIN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {

        Route::get('/categories', [CategoryController::class, 'index'])
            ->name('categories.index');

        Route::post('/categories', [CategoryController::class, 'store'])
            ->name('categories.store');

        Route::put('/categories/{category}', [CategoryController::class, 'update'])
            ->name('categories.update');

        Route::patch('/categories/{category}', [CategoryController::class, 'update']);

        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
            ->name('categories.destroy');

    });


    /*
    |--------------------------------------------------------------------------
    | ATRIBUT - KHUSUS ADMIN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {

        Route::get('/attributes', [AttributeController::class, 'index'])
            ->name('attributes.index');

        Route::post('/attributes', [AttributeController::class, 'store'])
            ->name('attributes.store');

        Route::put('/attributes/{attribute}', [AttributeController::class, 'update'])
            ->name('attributes.update');

        Route::patch('/attributes/{attribute}', [AttributeController::class, 'update']);

        Route::delete('/attributes/{attribute}', [AttributeController::class, 'destroy'])
            ->name('attributes.destroy');

    });


    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', function (
        Request $request,
        AuthService $authService
    ) {

        $authService->logout($request->ip());

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');

    })->name('logout');

});
