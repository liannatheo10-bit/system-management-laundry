<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('customer')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('order.index', compact('orders'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        return view('order.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'received_at' => 'required|date',
        ]);

        $order = Order::create([
            'invoice_code' => 'INV-' . strtoupper(Str::random(8)),
            'customer_id'  => $request->customer_id,
            'cashier_id'   => Auth::id(),
            'received_at'  => $request->received_at,
            'order_status' => 'pending',
            'payment_status' => 'belum_lunas',
            'total_price' => 0
        ]);

        return redirect()
            ->route('order.detail.index', $order->id)
            ->with('success', 'Order dibuat, silakan isi detail');
    }

    public function lunas(Order $order)
{
    if (!auth()->user()->canLunas()) {
        abort(403, 'Anda tidak punya akses melunasi order');
    }

     $order->update([
        'payment_status' => 'lunas'
    ]);

    // CEK: jangan buat tugas dobel
    if ($order->tugas()->count() === 0) {

        $posisi = ['cuci', 'setrika', 'packing'];

        foreach ($posisi as $p) {
            Tugas::create([
                'order_id'    => $order->id,
                'position'    => $p,
                'status'      => 'menunggu',
                'karyawan_id' => null,
            ]);
        }
    }

    return back()->with('success', 'Order lunas & tugas berhasil dibuat');
}

public function batal(Order $order)
{
    if ($order->payment_status === 'lunas') {
        abort(403);
    }

    $order->update(['order_status' => 'batal']);

    return back()->with('success', 'Order dibatalkan');
}


}
