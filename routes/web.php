
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CustomerController;

/*
|--------------------------------------------------------------------------
| Pintu Masuk Filament
|--------------------------------------------------------------------------
*/

// Semua pengguna diarahkan ke pilihan role BrewPoint.
// Login Filament bawaan tidak digunakan sebagai pintu masuk.
Route::get('/panel/login', function () {
    return redirect()->route('login');
})->name('panel.login.redirect');

/*
|--------------------------------------------------------------------------
| Halaman Utama
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->middleware('auth')
    ->name('home');

Route::get('/menu', [HomeController::class, 'menu'])
    ->name('menu');

/*
|--------------------------------------------------------------------------
| Login dan Register
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'chooseLogin'])
    ->name('login');

Route::get('/pilih-akun', [AuthController::class, 'chooseLogin'])
    ->name('login.choose');

Route::get('/login/{role}', [AuthController::class, 'showLogin'])
    ->whereIn('role', ['pemilik', 'admin', 'kasir', 'pelanggan'])
    ->name('login.role');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.post');

Route::get('/register', function () {
    return redirect()->route('login.role', [
        'role' => 'pelanggan',
        'mode' => 'register',
    ]);
})->name('register.page');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Keranjang dan Checkout
|--------------------------------------------------------------------------
*/

Route::get('/keranjang', [CartController::class, 'index'])
    ->name('cart.index');

Route::post('/keranjang/tambah/{product}', [CartController::class, 'add'])
    ->name('cart.add');

Route::patch('/keranjang/update/{product}', [CartController::class, 'update'])
    ->name('cart.update');

Route::delete('/keranjang/hapus/{product}', [CartController::class, 'remove'])
    ->name('cart.remove');

Route::post('/checkout', [CartController::class, 'checkout'])
    ->middleware('auth')
    ->name('checkout');

/*
|--------------------------------------------------------------------------
| Dashboard Admin, Pemilik, dan Kasir
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,pemilik,kasir'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

    });

/*
|--------------------------------------------------------------------------
| Produk dan Pelanggan - Admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::resource('products', ProductController::class);

        Route::resource('customers', CustomerController::class);

    });

/*
|--------------------------------------------------------------------------
| Pesanan - Admin dan Kasir
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,kasir'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/orders', [OrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/notifications', [AdminController::class, 'orderNotifications'])
            ->name('orders.notifications');

    });

/*
|--------------------------------------------------------------------------
| Aksi Pesanan - Kasir
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:kasir'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::patch('/orders/{order}/confirm-payment', [OrderController::class, 'confirmPayment'])
            ->name('orders.confirmPayment');

        Route::patch('/orders/{order}/finish', [OrderController::class, 'finish'])
            ->name('orders.finish');

        Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])
            ->name('orders.cancel');

        Route::get('/orders/{order}/receipt', [OrderController::class, 'receipt'])
            ->name('orders.receipt');

    });

/*
|--------------------------------------------------------------------------
| Laporan - Admin dan Pemilik
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,pemilik'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

    });

/*
|--------------------------------------------------------------------------
| Pesanan Pelanggan
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:pelanggan'])
    ->group(function () {

        Route::post('/pesan', [OrderController::class, 'storeMultiple'])
            ->name('orders.store.multiple');

        Route::get('/pesan/{product}', [OrderController::class, 'create'])
            ->name('orders.create');

        Route::post('/pesan/{product}', [OrderController::class, 'store'])
            ->name('orders.store');

        Route::get('/pesanan-saya', [OrderController::class, 'myOrders'])
            ->name('orders.mine');

    });
