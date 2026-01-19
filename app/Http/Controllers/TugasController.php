<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use App\Models\Karyawan;
use App\Models\Order;
use Illuminate\Http\Request;

class TugasController extends Controller
{
    private function syncOrderStatus(Order $order)
{
    $total = $order->tugas()->count();

    if ($total === 0) {
        $order->update(['order_status' => 'pending']);
        return;
    }

    $selesai  = $order->tugas()->where('status', 'selesai')->count();
    $proses   = $order->tugas()->where('status', 'proses')->count();

    if ($selesai === $total) {
        $order->update(['order_status' => 'selesai']);
    } elseif ($proses > 0) {
        $order->update(['order_status' => 'dicuci']);
    } else {
        $order->update(['order_status' => 'pending']);
    }
}



    public function index()
{
    $user = auth()->user();

    // ADMIN lihat semua
    if (in_array($user->role, ['admin','owner'])) {
        $tugas = Tugas::with(['order','karyawan.user'])
            ->latest()
            ->get();
    }
    // KARYAWAN
    else {
        $karyawan = $user->karyawan;

        $tugas = Tugas::with('order')
            ->where('jenis_tugas', $karyawan->posisi)
            ->where(function ($q) use ($karyawan) {
                $q->whereNull('karyawan_id')
                  ->orWhere('karyawan_id', $karyawan->id);
            })
            ->get();
    }

    return view('tugas.index', compact('tugas'));
}


    public function create()
{
    $orders = Order::orderBy('created_at', 'desc')->get();
    $karyawans = Karyawan::with('user')->get();

    return view('tugas.create', compact('orders','karyawans'));
}


    public function store(Request $request)
{
    $request->validate([
        'order_id' => 'required|exists:orders,id',
        'jenis_tugas' => 'required|in:cuci,setrika,packing',
        'karyawan_id' => 'nullable|exists:karyawans,id',
    ]);

    $order = Order::findOrFail($request->order_id);

    if ($order->payment_status === 'lunas') {
        abort(403, 'Order sudah lunas');
    }

    $tugas = Tugas::create([
    'order_id'    => $request->order_id,
    'karyawan_id' => $request->karyawan_id,
    'jenis_tugas' => $request->jenis_tugas,
    'status'      => 'menunggu',
    ]);


$this->syncOrderStatus($tugas->order);


    return redirect()->route('tugas.index')
        ->with('success', 'Tugas berhasil dibuat');
}


    public function edit(Tugas $tugas)
{
    $orders = Order::orderBy('created_at', 'desc')->get();
    $karyawans = Karyawan::with('user')->get();

    return view('tugas.edit', compact('tugas', 'orders', 'karyawans'));
}


    public function update(Request $request, Tugas $tugas)
{
    $request->validate([
        'order_id'     => 'required|exists:orders,id',
        'jenis_tugas'  => 'required|in:cuci,setrika,packing',
        'status'       => 'required|in:menunggu,proses,selesai',
        'karyawan_id'  => 'nullable|exists:karyawans,id',
    ]);

     if ($tugas->order->payment_status === 'lunas') {
        abort(403, 'Order sudah lunas');
    
    }
    if (!in_array(auth()->user()->role, ['admin', 'owner'])) {
    abort(403);
}

    $tugas->update([
        'order_id'    => $request->order_id,
        'jenis_tugas' => $request->jenis_tugas,
        'status'      => $request->status,
        'karyawan_id' => $request->karyawan_id,
    ]);

    $this->syncOrderStatus($tugas->order);

    return redirect()->route('tugas.index')
        ->with('success', 'Tugas berhasil diperbarui');
}

    public function ambil(Tugas $tugas)
{
    $user = auth()->user();

    // hanya karyawan
    if ($user->role !== 'karyawan') {
        abort(403);
    }

    // tugas sudah diambil orang lain
    if ($tugas->karyawan_id !== null) {
        return back()->with('error', 'Tugas sudah diambil');
    }

    $tugas->update([
        'karyawan_id' => $user->karyawan->id,
        'status' => 'proses',
    ]);

    $this->syncOrderStatus($tugas->order);

    return back()->with('success', 'Tugas berhasil diambil');
}

    public function destroy($id)
    {
        $tugas = Tugas::findOrFail($id);

        if ($tugas->order->payment_status === 'lunas') {
        abort(403, 'Order sudah lunas');
    }
    if (auth()->user()->role !== 'admin') {
    abort(403);
}
$order = $tugas->order;

$tugas->delete();

$this->syncOrderStatus($order);

        return redirect()->route('tugas.index')->with('success', 'Tugas berhasil dihapus');
    }

    public function selesai(Tugas $tugas)
{
    $user = auth()->user();

    if ($user->role !== 'karyawan') {
        abort(403);
    }

    if ($tugas->karyawan_id !== $user->karyawan->id) {
        abort(403, 'Bukan tugas anda');
    }

    if ($tugas->status !== 'proses') {
        return back()->with('error', 'Tugas belum diproses');
    }

    // 1. Selesaikan tugas sekarang
    $tugas->update(['status' => 'selesai']);

    $order = $tugas->order;

    /**
     * ===============================
     * LOGIKA BERANTAI BERDASARKAN JENIS_TUGAS
     * ===============================
     */

    // 🔹 SETELAH CUCI → BUAT SETRIKA (JIKA BELUM ADA)
    if ($tugas->jenis_tugas === 'cuci') {

        Tugas::firstOrCreate([
            'order_id' => $order->id,
            'jenis_tugas' => 'setrika',
        ], [
            'status' => 'menunggu'
        ]);

    }

    // 🔹 SETELAH SETRIKA → BUAT PACKING
    if ($tugas->jenis_tugas === 'setrika') {

        Tugas::firstOrCreate([
            'order_id' => $order->id,
            'jenis_tugas' => 'packing',
        ], [
            'status' => 'menunggu'
        ]);

    }

    // 🔹 PACKING SELESAI → ORDER SELESAI
    if ($tugas->jenis_tugas === 'packing') {

        $order->update([
            'order_status' => 'selesai'
        ]);

    }

    return back()->with('success', 'Tugas selesai');
}

}
