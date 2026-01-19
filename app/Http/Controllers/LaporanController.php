<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Tugas;
use App\Models\Karyawan;


class LaporanController extends Controller
{
    /**
     * Halaman laporan karyawan (VIEW)
     */
    


public function karyawan()
{
    if (!in_array(auth()->user()->role, ['owner','admin'])) {
        abort(403);
    }

    $laporan = Tugas::with('karyawan.user', 'order')
        ->where('status', 'selesai')
        ->whereHas('order', function ($q) {
            $q->where('payment_status', 'lunas');
        })
        ->selectRaw('
            karyawan_id,
            COUNT(DISTINCT order_id) as total_order,
            SUM(order_id IS NOT NULL) as jumlah_tugas
        ')
        ->groupBy('karyawan_id')
        ->get();

    return view('laporan.karyawan', compact('laporan'));
}



    /**
     * DOWNLOAD LAPORAN (EXCEL / CSV)
     */
public function download()
{
    if (!in_array(auth()->user()->role, ['owner', 'admin'])) {
        abort(403);
    }

    $laporan = Tugas::join('karyawans', 'tugas.karyawan_id', '=', 'karyawans.id')
        ->join('users', 'karyawans.user_id', '=', 'users.id')
        ->join('orders', 'tugas.order_id', '=', 'orders.id')
        ->where('tugas.status', 'selesai')
        ->where('orders.payment_status', 'lunas')
        ->selectRaw('
            karyawans.id as karyawan_id,
            users.name as nama_karyawan,
            COUNT(DISTINCT orders.id) as total_order,
            SUM(orders.total_amount) as total_nominal
        ')
        ->groupBy('karyawans.id', 'users.name')
        ->get();

    $pdf = Pdf::loadView('laporan.karyawan_pdf', compact('laporan'))
        ->setPaper('A4', 'portrait');

    return $pdf->download('laporan-karyawan.pdf');
}


public function detailKaryawan(Karyawan $karyawan)
{
    // hanya owner & admin
    if (!in_array(auth()->user()->role, ['owner', 'admin'])) {
        abort(403);
    }

    if (!$karyawan->user) {
        abort(404);
    }

    // pastikan yang dibuka memang karyawan
    if ($karyawan->user->role !== 'karyawan') {
        abort(404);
    }

    $orders = Order::with('customer')
        ->whereIn(
            'id',
            Tugas::where('karyawan_id', $karyawan->id)
                ->where('status', 'selesai')
                ->pluck('order_id')
        )
        ->where('payment_status', 'lunas')
        ->orderBy('created_at', 'desc')
        ->get();

    $totalNominal = $orders->sum('total_amount');

    return view('laporan.detail_karyawan', [
        'karyawan'     => $karyawan,
        'orders'       => $orders,
        'totalNominal' => $totalNominal
    ]);
}


}
