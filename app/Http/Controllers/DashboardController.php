<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Tugas;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
{
    $user = auth()->user();

    // ======================
    // OWNER / ADMIN
    // ======================
    if (in_array($user->role, ['owner','admin'])) {

    $orders = Order::with('customer')
        ->orderBy('created_at','desc')
        ->limit(5)
        ->get();

    return view('dashboard.index', [
        'totalOrder'  => Order::count(),
        'pendapatan'  => Order::where('payment_status','lunas')->sum('total_amount'), // 🔥 PENTING
        'pending'     => Order::where('order_status','pending')->count(),
        'dicuci'      => Order::where('order_status','dicuci')->count(),
        'selesai'     => Order::where('order_status','selesai')->count(),
        'orders'      => $orders,
    ]);
}


    // ======================
    // KARYAWAN
    // ======================
     if ($user->role === 'karyawan') {

        // ⛔ safety check
        if (!$user->karyawan) {
            abort(403, 'Data karyawan tidak ditemukan');
        }

    $karyawanId = $user->karyawan->id;

    $tugasAktif = Tugas::with(['order.customer'])
            ->where('karyawan_id', $karyawanId)
            ->where('status', 'proses')
            ->orderBy('id', 'desc')
            ->get();

    return view('dashboard.karyawan', [
        'totalTugas' => \App\Models\Tugas::where('karyawan_id', $karyawanId)->count(),
        'proses'     => \App\Models\Tugas::where('karyawan_id', $karyawanId)
                            ->where('status','proses')->count(),
        'selesai'    => \App\Models\Tugas::where('karyawan_id', $karyawanId)
                            ->where('status','selesai')->count(),
        'menunggu'   => \App\Models\Tugas::whereNull('karyawan_id')->count(),
    
        'tugasAktif' => $tugasAktif,
    ]);
}
}
}
