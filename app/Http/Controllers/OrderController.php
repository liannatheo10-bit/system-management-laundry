<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth; 

class OrderController extends Controller
{
    // Dashboard khusus tampilan tugas karyawan
    public function dashboardKaryawan()
    {
        $user = Auth::user();
        $karyawan = $user->karyawan;

        if (!$karyawan) {
            return redirect()->route('dashboard')->with('error', 'Data karyawan tidak ditemukan.');
        }

        $allOrders = Order::where('karyawan_id', $karyawan->id)->get();

        return view('tugas.index', [
            'totalTugas' => $allOrders->count(),
            'menunggu'   => $allOrders->where('status_kerja', 'menunggu')->count(),
            'proses'     => $allOrders->where('status_kerja', 'proses')->count(),
            'selesai'    => $allOrders->where('status_kerja', 'selesai')->count(),
            'tugasAktif' => Order::with('customer')
                            ->where('karyawan_id', $karyawan->id)
                            ->where('status_kerja', '!=', 'selesai')
                            ->orderBy('received_at', 'asc')
                            ->get()
        ]);
    }

    public function index()
    {
        $orders = Order::with(['customer', 'karyawan', 'cashier'])
            ->latest()
            ->get();

        return view('order.index', compact('orders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'received_at' => 'required|date',
        ]);

        $tglTerima = \Carbon\Carbon::parse($request->received_at);
        $tglAmbil = $tglTerima->copy()->addWeekdays(3);

        Order::create([
            'invoice_code'   => 'INV-' . strtoupper(Str::random(6)),
            'customer_id'    => $request->customer_id,
            'cashier_id'     => Auth::id(), 
            'received_at'    => $request->received_at,
            'pickup_at'      => $tglAmbil,
            'status_kerja'   => 'menunggu',
            'order_status'   => 'pending',
            'payment_status' => 'belum_lunas',
            'total_amount'   => 0
        ]);

        return redirect()->route('order.index')->with('success', 'Order berhasil dibuat.');
    }

    public function create()
    { 
        // Tambahkan backslash (\) di depan App
        $users = \App\Models\User::where('role', 'karyawan')
                ->where('jabatan', 'produksi')
                ->get(); 
        $customers = Customer::all();

        return view('order.create', compact('users', 'customers'));
    }

    public function lunas(Order $order)
{
    $user = Auth::user();
    
    // Ambil posisi dari relasi karyawan
    $posisi = $user->karyawan ? $user->jabatan : null;

    // Hanya Admin, Owner, atau Karyawan yang posisinya 'kasir' yang boleh melunasi
    if (in_array($user->role, ['admin', 'owner']) || $posisi === 'kasir') {
        $order->update(['payment_status' => 'lunas']);
        return back()->with('success', 'Pembayaran berhasil dikonfirmasi.');
    }

    abort(403, 'Akses Ditolak! Hanya Kasir yang boleh memproses pembayaran.');
}

    public function updateStatusKerja(Request $request, Order $order)
    {
        $request->validate(['status' => 'required|in:menunggu,proses,selesai']);

        $statusMapping = [
            'menunggu' => 'pending',
            'proses'   => 'diproses',
            'selesai'  => 'selesai'
        ];

        $order->update([
            'status_kerja' => $request->status,
            'order_status' => $statusMapping[$request->status]
        ]);

        return back()->with('success', 'Status pengerjaan berhasil diperbarui.');
    }

    public function assignKaryawan(Request $request, Order $order)
    {
        // 1. Cek apakah sudah ada karyawan (Proteksi sisi Server)
        if ($order->karyawan_id) {
            return redirect()->route('order.index')
                ->with('error', 'Karyawan sudah ditugaskan dan tidak dapat diubah.');
        }

        $request->validate([
            'karyawan_id' => 'required|exists:karyawans,id',
        ]);

        // 2. Update karyawan
        $order->update([
            'karyawan_id' => $request->karyawan_id,
            'status_kerja' => 'menunggu' // Otomatis set status ke menunggu
        ]);

        // 3. Redirect ke halaman utama Order
        return redirect()->route('order.index')
            ->with('success', 'Karyawan berhasil ditugaskan.');
        
    }

    // Tambahkan atau ganti fungsi receipt yang lama dengan ini:
    public function receipt(Order $order)
    {
        // Eager loading untuk mengambil data customer, detail paket, dan kasir sekaligus
        $order->load(['customer', 'details', 'karyawan', 'cashier']);
        
        return view('order.receipt', compact('order'));
    }


    public function showRatePage($id)
    {
        $order = \App\Models\Order::with('karyawan')->findOrFail($id);
        
        // Cegah akses jika sudah diberi rating
        if ($order->rating) {
            return redirect()->route('order.detail.index', $id)->with('error', 'Order ini sudah dinilai.');
        }

        return view('order.rate', compact('order'));
    }

    public function rate(Request $request, $id)
    {
        $order = \App\Models\Order::findOrFail($id);
        
        $request->validate([
            'skor' => 'required|in:1,2,3',
            'comment' => 'nullable|string|max:500',
        ]);

        \App\Models\Rating::updateOrCreate(
        ['order_id' => $id], // Unik: satu order hanya boleh punya satu rating
        [
            'kasir_id'    => auth()->id(),      // Mengikuti kolom di migration kamu
            'karyawan_id' => $order->karyawan_id, // WAJIB ada agar laporan performa jalan
            'skor'        => $request->skor,
            'comment'     => $request->comment,
        ]);

        return redirect()->back()->with('success', 'Terima kasih atas penilaian Anda!');
    }

    
}