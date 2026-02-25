<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Tugas;
use App\Models\Karyawan;
use Illuminate\Support\Facades\DB;


class LaporanController extends Controller
{
    /**
     * Halaman laporan karyawan (VIEW)
     */
    


public function karyawan()
{
    $now = \Carbon\Carbon::now();

    $laporan = \App\Models\Order::query()
        ->select('karyawan_id')
        // Pastikan karyawan_id tidak null agar tidak muncul baris kosong
        ->whereNotNull('karyawan_id') 
        ->selectRaw('COUNT(*) as total_order')
        ->selectRaw('SUM(total_amount) as total_nominal')
        // LOGIKA SINKRON: Hitung sebagai 'selesai' jika sudah ada rating ATAU waktu sudah lewat
        ->selectRaw("
            SUM(CASE 
                WHEN EXISTS (SELECT 1 FROM ratings WHERE ratings.order_id = orders.id) THEN 1 
                WHEN pickup_at <= ? THEN 1 
                ELSE 0 
            END) as total_order_selesai
        ", [$now])
        ->groupBy('karyawan_id')
        ->with('karyawan') // Pastikan ada relasi 'karyawan' di model Order
        ->get()
        ->map(function ($row) {
            return (object) [
                'karyawan_id' => $row->karyawan_id,
                'nama_karyawan' => $row->karyawan->name ?? 'Karyawan Dihapus',
                'total_order' => $row->total_order,
                'total_order_selesai' => $row->total_order_selesai,
                'total_nominal' => $row->total_nominal,
            ];
        });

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

    $now = \Carbon\Carbon::now();

    $laporan = \DB::table('users')
        ->where('jabatan', 'produksi') // Mengambil semua karyawan produksi
        ->leftJoin('orders', 'users.id', '=', 'orders.karyawan_id')
        ->select(
            'users.id as karyawan_id', 
            'users.name as nama_karyawan', 
            \DB::raw('COUNT(orders.id) as total_order'),
            // Logika Selesai: Jika ada di tabel ratings ATAU waktu pickup sudah lewat
            \DB::raw("
                SUM(CASE 
                    WHEN EXISTS (SELECT 1 FROM ratings WHERE ratings.order_id = orders.id) THEN 1 
                    WHEN orders.pickup_at <= '{$now}' THEN 1 
                    ELSE 0 
                END) as total_order_selesai
            "),
            \DB::raw('SUM(CASE WHEN orders.payment_status = "lunas" THEN orders.total_amount ELSE 0 END) as total_nominal')
        )
        ->groupBy('users.id', 'users.name')
        ->havingRaw('total_order > 0')
        ->get();

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.karyawan_pdf', compact('laporan'))
        ->setPaper('A4', 'portrait');

    return $pdf->download('laporan-karyawan-' . date('d-m-Y') . '.pdf');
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

    // Ambil order yang ditugaskan ke karyawan ini dan sudah selesai dikerjakan
    $orders = Order::with('customer')
        ->where('karyawan_id', $karyawan->id)
        ->where('status_kerja', 'selesai')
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
