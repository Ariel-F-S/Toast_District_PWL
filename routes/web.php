<?php

use App\Http\Controllers\KasirController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\UserController;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $menus = Menu::all();
    return view('welcome', compact('menus'));
});

Route::get('/menu', function () {
    $menus = Menu::all();
    return view('menu', compact('menus'));
});

Route::get('/sponsorship', function () {
    return view('sponsorship');
});

Route::middleware(['auth', 'role:owner'])->prefix('owner')->group(function () {
    // CRUD Users
    Route::get('/users', [UserController::class, 'index'])->name('owner.users.index');
    Route::post('/users', [UserController::class, 'store'])->name('owner.users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('owner.users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('owner.users.destroy');

    // CRUD Kelola Menu & Stok
    Route::get('/menus', [MenuController::class, 'manage'])->name('owner.menus.index');
    Route::post('/menus', [MenuController::class, 'store'])->name('owner.menus.store');
    Route::put('/menus/{menu}', [MenuController::class, 'update'])->name('owner.menus.update');
    Route::delete('/menus/{menu}', [MenuController::class, 'destroy'])->name('owner.menus.destroy');

    // Laporan Owner (/owner/laporan)
    Route::get('/laporan', [LaporanController::class, 'index'])->name('owner.laporan.index');
});

Route::get('/dashboard', function () {
    $totalPendapatan = DB::table('orders')->where('status_pembayaran', 'lunas')->sum('total_harga');
    $pendapatanTunai = DB::table('orders')->where('status_pembayaran', 'lunas')->where('jenis_pembayaran', 'tunai')->sum('total_harga');
    $pendapatanQris = DB::table('orders')->where('status_pembayaran', 'lunas')->whereIn('jenis_pembayaran', ['qris', 'qris_dp', 'qris_lunas'])->sum('total_harga');
    $totalPesanan = DB::table('orders')->count();
    $totalUser = User::count();
    $totalMenu = DB::table('menus')->count();
    $recentOrders = DB::table('orders')->latest()->limit(5)->get();

    return view('owner.dashboard', compact(
        'totalPendapatan',
        'pendapatanTunai',
        'pendapatanQris',
        'totalPesanan',
        'totalUser',
        'totalMenu',
        'recentOrders'
    ));
})->middleware(['auth', 'role:owner'])->name('dashboard');

Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->group(function () {
    Route::get('/', [KasirController::class, 'index'])->name('kasir.index');
    Route::post('/transaksi', [KasirController::class, 'store'])->name('kasir.store');
    Route::get('/struk/{order}', [KasirController::class, 'struk'])->name('kasir.struk');
    Route::get('/pesanan/notifikasi', [PesananController::class, 'onlineNotifications'])->name('kasir.pesanan.notifikasi');
});

Route::middleware(['auth'])->prefix('pelanggan')->group(function () {
    Route::get('/order', [PesananController::class, 'create'])->name('pelanggan.order');
    Route::post('/order', [PesananController::class, 'store'])->name('pelanggan.order.store');
    Route::post('/order/midtrans-token', [PesananController::class, 'createMidtransToken'])->name('pelanggan.order.midtrans_token');
    Route::post('/order/midtrans-status', [PesananController::class, 'checkMidtransStatus'])->name('pelanggan.order.midtrans_status');
    Route::get('/pesanan', [PesananController::class, 'riwayat'])->name('pelanggan.pesanan');
    Route::post('/pesanan/{pesanan}/batal', [PesananController::class, 'batal'])->name('pelanggan.pesanan.batal');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/pesan', [PesananController::class, 'create'])->name('pesanan.create');
    Route::post('/pesan', [PesananController::class, 'store'])->name('pesanan.store');
    Route::post('/pesan/midtrans-token', [PesananController::class, 'createMidtransToken'])->name('pesanan.midtrans_token');
    Route::post('/pesan/midtrans-status', [PesananController::class, 'checkMidtransStatus'])->name('pesanan.midtrans_status');
});

Route::middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::patch('/pesanan/{order}/status', [PesananController::class, 'updateStatus'])->name('pesanan.updateStatus');
});