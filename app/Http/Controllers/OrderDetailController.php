<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Karyawan;
use App\Models\OrderDetail;
use Illuminate\Http\Request;


class OrderDetailController extends Controller
{

    private function layanan()
{
    return [
        'Cuci Kering'   => 5000,
        'Cuci Setrika' => 7000,
        'Setrika'      => 4000,
        'Express'      => 10000,
    ];
}

private function generateTugas(Order $order, string $service)
{
    $map = [
        'Cuci Kering'   => ['cuci'],
        'Setrika'      => ['setrika'],
        'Cuci Setrika' => ['cuci', 'setrika'],
        'Express'      => ['cuci', 'setrika', 'packing'],
    ];

    foreach ($map[$service] as $jenis) {
        $order->tugas()->create([
            'jenis_tugas' => $jenis,
            'status' => 'menunggu',
        ]);
    }
}

private function hapusTugasByService(Order $order, string $service)
{
    $map = [
        'Cuci Kering'   => ['cuci'],
        'Setrika'      => ['setrika'],
        'Cuci Setrika' => ['cuci', 'setrika'],
        'Express'      => ['cuci', 'setrika', 'packing'],
    ];

    if (!isset($map[$service])) return;

    $order->tugas()
        ->whereIn('jenis_tugas', $map[$service])
        ->where('status', 'menunggu') // hanya yg belum dikerjakan
        ->delete();
}


    public function index(Order $order)
{
    $layanan = [
        'Cuci Kiloan' => 6000,
        'Setrika Saja' => 4000,
        'Cuci + Setrika' => 8000,
    ];

    $details = $order->details;

    // Ganti pengambilan karyawan menjadi user
    // Kita ambil semua user, atau bisa difilter yang bukan kasir jika mau
    $users = \App\Models\User::all(); 

    // Jika ingin tetap mengirim variabel dengan nama $karyawans agar tidak perlu ubah Blade:
    $karyawans = $users; 

    return view('order_detail.index', compact('order', 'details', 'layanan', 'karyawans', 'users'));
}

public function store(Request $request, Order $order)
{
    $layanan = ['Cuci Kiloan' => 6000, 'Setrika Saja' => 4000, 'Cuci + Setrika' => 8000];
    $hargaSatuan = $layanan[$request->service_name];
    $subtotal = $hargaSatuan * $request->quantity;

    $order->details()->create([
        'service_name' => $request->service_name,
        'unit_price' => $hargaSatuan,
        'quantity' => $request->quantity,
        'sub_total' => $subtotal,
    ]);

    // Update total harga di tabel orders
    $order->increment('total_amount', $subtotal);

    return back()->with('success', 'Paket ditambahkan!');
}


   public function destroy(OrderDetail $orderDetail)
{
    $order = $orderDetail->order;

    if ($order->payment_status === 'lunas') {
        abort(403, 'Order sudah lunas, tidak bisa diubah');
    }

    $this->hapusTugasByService($order, $orderDetail->service_name);

    $orderDetail->delete();

    $order->update([
        'total_weight' => $order->details()->sum('quantity'),
        'total_amount' => $order->details()->sum('sub_total'),
    ]);

    return back()->with('success', 'Detail & tugas terkait berhasil dihapus');
}

public function assignKaryawan(Request $request, $id)
{
    $request->validate([
        'karyawan_id' => 'required|exists:users,id'
    ]);

    $order = \App\Models\Order::findOrFail($id);
    
    // Simpan ID User ke kolom karyawan_id di tabel orders
    $order->update([
        'karyawan_id' => $request->karyawan_id,
        'order_status' => 'pending' // Otomatis ubah status ke proses saat petugas ditunjuk
    ]);

    return redirect()->back()->with('success', 'Petugas berhasil ditunjuk!');
}

}
