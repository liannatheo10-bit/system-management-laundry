<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Order;
use Illuminate\Http\Request;

class TugasController extends Controller
{
    // Kita tidak butuh syncOrderStatus lagi karena semua sudah di satu tabel Order

    public function index()
    {
        $user = auth()->user();

        // ADMIN / OWNER / KASIR lihat semua order yang perlu dikerjakan
        if (in_array($user->role, ['admin', 'owner', 'kasir'])) {
            $tugas = Order::with(['customer', 'karyawan.user'])
                ->latest()
                ->get();
        } 
        // KARYAWAN lihat tugas yang ditugaskan ke dia
        else {
            $karyawan = $user->karyawan;
            $tugas = Order::with('customer')
                ->where('karyawan_id', $karyawan->id)
                ->get();
        }

        return view('tugas.index', compact('tugas'));
    }

    public function ambil(Order $order)
    {
        $user = auth()->user();

        if ($user->role !== 'karyawan') {
            abort(403);
        }

        // Jika belum ada karyawan yang ditugaskan, karyawan bisa ambil sendiri
        if ($order->karyawan_id !== null && $order->karyawan_id !== $user->karyawan->id) {
            return back()->with('error', 'Tugas ini sudah dikerjakan orang lain');
        }

        $order->update([
            'karyawan_id' => $user->karyawan->id,
            'status_kerja' => 'proses',
            'order_status' => 'diproses' // Ganti dari 'dicuci' agar lebih umum
        ]);

        return back()->with('success', 'Tugas berhasil diambil dan mulai diproses');
    }

    public function selesai(Order $order)
    {
        $user = auth()->user();

        // Validasi: hanya yang ditugaskan yang bisa menyelesaikan
        if ($order->karyawan_id !== $user->karyawan->id && $user->role !== 'admin') {
            abort(403, 'Bukan tugas anda');
        }

        $order->update([
            'status_kerja' => 'selesai',
            'order_status' => 'selesai'
        ]);

        return back()->with('success', 'Tugas telah diselesaikan');
    }

    // Fungsi assign untuk Admin jika ingin memindahkan tugas ke karyawan lain
    public function assignKaryawan(Request $request, Order $order)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawans,id',
        ]);

        $order->update([
            'karyawan_id' => $request->karyawan_id,
            'status_kerja' => 'menunggu', // Set default awal saat ditugaskan
        ]);

        return back()->with('success', 'Karyawan berhasil ditugaskan ke order ini.');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $status = $request->status; // 'proses' atau 'selesai'

        if ($status == 'proses') {
            $order->update([
                'status_kerja' => 'proses',
                'order_status' => 'diproses'
            ]);
        } elseif ($status == 'selesai') {
            $order->update([
                'status_kerja' => 'selesai',
                'order_status' => 'selesai'
            ]);
        }

        return back()->with('success', 'Status tugas berhasil diperbarui!');
    }
}