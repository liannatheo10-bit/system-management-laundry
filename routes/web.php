<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderDetailController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TugasController;

// Redirect awal
Route::get('/', function () {
    return redirect('/dashboard');
});

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard-karyawan', [DashboardController::class, 'karyawan'])->name('dashboard.karyawan');
    
    // API Data Statistik 
    Route::get('/dashboard/data', function () {
        $user = auth()->user();
        
        // Admin atau Kasir
        if (in_array($user->role, ['admin', 'kasir'])) {
            return response()->json([
                'pending'    => \App\Models\Order::where('order_status','pending')->count(),
                'dicuci'     => \App\Models\Order::where('order_status','dicuci')->count(),
                'selesai'    => \App\Models\Order::where('order_status','selesai')->count(),
                'pendapatan' => \App\Models\Order::where('payment_status','lunas')->sum('total_amount'),
            ]);
        }
        
        // Karyawan (lihat tugas miliknya)
        $kid = $user->karyawan->id ?? 0;
        return response()->json([
            'proses'   => \App\Models\Order::where('karyawan_id', $kid)->where('status_kerja', 'proses')->count(),
            'selesai'  => \App\Models\Order::where('karyawan_id', $kid)->where('status_kerja', 'selesai')->count(),
            'menunggu' => \App\Models\Order::where('karyawan_id', $kid)->where('status_kerja', 'menunggu')->count(),
        ]);
    });

    // ===========================
    // ORDER & TUGAS (INTI)
    // ===========================
    Route::resource('order', OrderController::class);

    Route::post('/order/{id}/assign-karyawan', [OrderDetailController::class, 'assignKaryawan'])->name('order.assign_karyawan');
    
    // Fitur Pembayaran & Update Status Kerja
    Route::get('/tugas', [TugasController::class, 'index'])->name('tugas.index');

    Route::post('/order/{order}/lunas', [OrderController::class, 'lunas'])->name('order.lunas');
    Route::patch('/order/{order}/update_status', [OrderController::class, 'updateStatusKerja'])->name('order.update_status');
    Route::get('/order/{order}/receipt', [OrderController::class, 'receipt'])->name('order.receipt');

    // Detail Order (Paket-paket terpisah dalam 1 invoice)
    Route::get('order/{order}/detail', [OrderDetailController::class, 'index'])->name('order.detail.index');
    Route::post('order/{order}/detail', [OrderDetailController::class, 'store'])->name('order.detail.store');
    Route::delete('order/detail/{orderDetail}', [OrderDetailController::class, 'destroy'])->name('order.detail.destroy');

   

    // Admin
    Route::resource('customer', CustomerController::class);
    Route::middleware(['role:admin, cashier'])->group(function () {
        Route::resource('karyawan', KaryawanController::class);
    });

    // Laporan
    Route::get('/laporan/karyawan', [LaporanController::class, 'karyawan'])->name('laporan.karyawan');
    Route::get('/laporan/karyawan/download', [LaporanController::class, 'download'])->name('laporan.karyawan.download');
    Route::get('/laporan/karyawan/{karyawan}', [LaporanController::class, 'detailKaryawan'])->name('laporan.detail_karyawan');

    // Rating
    Route::get('/order/{id}/rate', [App\Http\Controllers\OrderController::class, 'showRatePage'])->name('order.rate.page');
    Route::post('/order/{id}/rate', [OrderController::class, 'rate'])->name('order.rate');
    Route::get('/laporan/rating', [KaryawanController::class, 'laporanRating'])->name('laporan.rating');

    });

// Auth + logout
Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
})->name('logout');

require __DIR__.'/auth.php';