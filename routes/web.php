<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderDetailController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\LaporanController;

// Halaman depan (opsional)
Route::get('/', function () {
    return redirect('/dashboard');
});

// Dashboard
use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::get('/dashboard-karyawan', [DashboardController::class, 'karyawan'])
    ->middleware('auth')
    ->name('dashboard.karyawan');

    Route::get('/dashboard/data', function () {

    $user = auth()->user();

    //ADMIN
    if (in_array($user->role, ['admin'])) {
        return response()->json([
            'pending' => \App\Models\Order::where('order_status','pending')->count(),
            'dicuci'  => \App\Models\Order::where('order_status','dicuci')->count(),
            'selesai' => \App\Models\Order::where('order_status','selesai')->count(),
            'pendapatan'  => \App\Models\Order::where('payment_status','lunas')->sum('total_amount'),
        ]);
    }

    // KARYAWAN
    $karyawan = $user->karyawan;

    return response()->json([
        'proses'   => \App\Models\Tugas::where('karyawan_id',$kid)->where('status','proses')->count(),
        'selesai'  => \App\Models\Tugas::where('karyawan_id',$kid)->where('status','selesai')->count(),
        'menunggu' => \App\Models\Tugas::whereNull('karyawan_id')->count(),
    ]);

})->middleware('auth');


// Group route yang butuh login


    /** Data Karyawan */
    Route::resource('karyawan', KaryawanController::class);

   

    /** Absensi */
    Route::resource('absensi', AbsensiController::class);

    Route::middleware(['auth'])->group(function () {
    Route::get('/absensi', [AbsensiController::class, 'index'])
        ->name('absensi.index');

    Route::post('/absensi', [AbsensiController::class, 'store'])
        ->name('absensi.store');
    });

    Route::middleware(['auth','role:admin'])->group(function () {
    Route::get('/absensi-admin', [AbsensiController::class, 'admin'])
        ->name('absensi.admin');
    });

    Route::middleware(['auth','role:admin'])->group(function () {
        Route::get('/absensi-admin/pdf', [AbsensiController::class, 'downloadPdf'])
            ->name('absensi.admin.pdf');
    });


    /** Pelanggan */
    Route::resource('customer', CustomerController::class);

    /** Tugas */
   
    Route::get('/tugas', [TugasController::class, 'index'])
    ->middleware('auth')
    ->name('tugas.index');

    // ADMIN
    Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('tugas', TugasController::class)
        ->except(['index', 'show']);
    });

    // AKSI KARYAWAN
    Route::post('/tugas/{tugas}/ambil', [TugasController::class, 'ambil'])
        ->middleware('auth')
        ->name('tugas.ambil');

    Route::post('/tugas/{tugas}/selesai', [TugasController::class, 'selesai'])
        ->middleware('auth')
        ->name('tugas.selesai');   


    Route::middleware(['auth'])->group(function () {
        Route::resource('order', OrderController::class);
    });


Route::middleware(['auth'])->group(function () {

    Route::resource('order', OrderController::class);

    Route::get('order/{order}/detail', [OrderDetailController::class, 'index'])
        ->name('order.detail.index');

    Route::post('order/{order}/detail', [OrderDetailController::class, 'store'])
        ->name('order.detail.store');

    Route::delete('order/detail/{orderDetail}', [OrderDetailController::class, 'destroy'])
        ->name('order.detail.destroy');
});

Route::post('/tugas/{tugas}/ambil', [TugasController::class, 'ambil'])
    ->name('tugas.ambil')
    ->middleware('auth');

Route::post('/tugas/{tugas}/selesai', [TugasController::class, 'selesai'])
    ->name('tugas.selesai')
    ->middleware('auth');

Route::post('/order/{order}/lunas', [OrderController::class, 'lunas'])
    ->name('order.lunas')
    ->middleware('auth');

Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/login');
})->name('logout');

Route::middleware(['auth'])->group(function () {

    Route::get('/laporan/karyawan', 
        [App\Http\Controllers\LaporanController::class, 'karyawan']
    )->name('laporan.karyawan');

    Route::get('/laporan/karyawan/download', 
        [App\Http\Controllers\LaporanController::class, 'download']
    )->name('laporan.karyawan.download');

    Route::get('/laporan/karyawan/{karyawan}', 
        [App\Http\Controllers\LaporanController::class, 'detailKaryawan']
    )->name('laporan.detail_karyawan');


});



Route::middleware('auth')->group(function () {
    Route::get('/laporan/karyawan', [LaporanController::class, 'karyawan'])
        ->name('laporan.karyawan');

    Route::get('/laporan/karyawan/{user}', [LaporanController::class, 'detailKaryawan'])
        ->name('laporan.karyawan.detail');
});




// Auth route bawaan Laravel Breeze/Fortify
require __DIR__.'/auth.php';
