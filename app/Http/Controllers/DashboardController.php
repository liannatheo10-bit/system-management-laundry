<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
{
    $now = \Carbon\Carbon::now();

    // Mengambil semua order untuk dihitung manual agar logikanya sama dengan Blade
    $allOrders = \App\Models\Order::with('rating')->get();

    // Hitung statistik dengan logika yang sama seperti di tabel
    $pending = 0;
    $dicuci = 0;
    $selesai = 0;

    foreach ($allOrders as $o) {
        $sudahEstimasi = $o->pickup_at && $now->greaterThanOrEqualTo($o->pickup_at);

        if ($o->rating || ($o->karyawan_id && $sudahEstimasi)) {
            $selesai++;
        } elseif ($o->karyawan_id) {
            $dicuci++;
        } else {
            $pending++;
        }
    }

    $totalOrder = $allOrders->count();
    $pendapatan = \App\Models\Order::where('payment_status', 'lunas')->sum('total_amount');

    // Ambil 5 order terbaru untuk tabel
    $orders = \App\Models\Order::with(['customer', 'rating'])->latest()->limit(5)->get();

    return view('dashboard.index', compact(
        'totalOrder', 'pendapatan', 'pending', 'dicuci', 'selesai', 'orders'
    ));
}
}