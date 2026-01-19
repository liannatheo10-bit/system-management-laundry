<?php

namespace App\Http\Controllers;

use App\Models\Order;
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
    return view('order_detail.index', [
        'order'   => $order,
        'details' => $order->details,
        'layanan' => $this->layanan(),
    ]);
}


    public function store(Request $request, Order $order)
{
    if ($order->payment_status === 'lunas') {
        abort(403, 'Order sudah lunas, tidak bisa diubah');
    }

    $request->validate([
        'service_name' => 'required',
        'quantity'     => 'required|numeric|min:0.1',
    ]);

    $layanan = $this->layanan();

    $harga = $layanan[$request->service_name];
    $subtotal = $harga * $request->quantity;

    $order->details()->create([
        'service_name' => $request->service_name,
        'unit_price'   => $harga,
        'quantity'     => $request->quantity,
        'sub_total'    => $subtotal,
    ]);

    $this->generateTugas($order, $request->service_name);

    $order->update([
        'total_weight' => $order->details()->sum('quantity'),
        'total_amount' => $order->details()->sum('sub_total'),
    ]);

    return back()->with('success', 'Detail order ditambahkan');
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



}
