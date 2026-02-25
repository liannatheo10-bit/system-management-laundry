<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class KaryawanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        
    {
        $karyawans = Karyawan::whereHas('user', function ($q) {
        $q->where('role', 'karyawan');
        })->get();

        return view('karyawan.index', compact('karyawans'));

    }
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('karyawan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    
    public function store(Request $request)
    {
        // 1. Validasi Kondisional
        $rules = [
            'name'   => 'required',
            'role'   => 'required',
            'posisi' => 'required|in:kasir,produksi',
            'salary' => 'required|numeric',
        ];

        // Jika Kasir, Email & Password WAJIB diisi
        if ($request->posisi === 'kasir') {
            $rules['email'] = 'required|email|unique:users,email';
            $rules['password'] = 'required|min:6';
        }

        $request->validate($rules);

        DB::beginTransaction();
        try {
            // 2. Simpan ke tabel User
            $user = User::create([
                'name'     => $request->name,
                // Email & Password NULL jika posisi produksi (karyawan)
                'email'    => $request->posisi === 'kasir' ? $request->email : null,
                'password' => $request->posisi === 'kasir' ? Hash::make($request->password) : null,
                'role'     => $request->role, 
                'jabatan'  => $request->posisi, 
                'phone'    => $request->phone,
            ]);

            // 3. Simpan ke tabel Karyawan (Detail)
            Karyawan::create([
                'user_id' => $user->id,
                'salary'  => $request->salary ?? 0,
            ]);

            DB::commit();
            return redirect()->route('karyawan.index')->with('success', 'Data berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal menambahkan data: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Karyawan $karyawan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $karyawan = Karyawan::with('user')->findOrFail($id);
        return view('karyawan.edit', compact('karyawan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Karyawan $karyawan)
    {
        // $karyawan = Karyawan::findOrFail($id);
        $user = $karyawan->user;

        // 1. Validasi Kondisional
        $rules = [
            'name'   => 'required',
            'posisi' => 'required',
            'salary' => 'required|numeric',
        ];

        if ($request->posisi === 'kasir') {
            $rules['email'] = 'required|email|unique:users,email,' . $user->id;
        }

        $request->validate($rules);

        DB::beginTransaction();
        try {
            // 2. Data untuk tabel User
            $userData = [
                'name'    => $request->name,
                'jabatan' => $request->posisi, 
                'phone'   => $request->phone,
            ];

            if ($request->posisi === 'kasir') {
                $userData['email'] = $request->email;
                if ($request->filled('password')) {
                    $userData['password'] = Hash::make($request->password);
                }
            } else {
                // Jika diubah ke Produksi, hapus akses login
                $userData['email'] = null;
                $userData['password'] = null;
            }

            $user->update($userData);

            // 3. Update tabel Karyawan
            $karyawan->update([
                'salary' => $request->salary,
            ]);

            DB::commit();
            return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal memperbarui data');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    DB::transaction(function () use ($id) {

        $karyawan = Karyawan::with('user')->findOrFail($id);

        // 1. Lepas relasi tugas
        $karyawan->tugas()->update([
            'karyawan_id' => null
        ]);

        // 2. Hapus absensi 
        $karyawan->absensis()->delete();

        // 3. Hapus karyawan
        $karyawan->delete();

        // 4. Hapus user
        $karyawan->user()->delete();
    });

    return redirect()
        ->route('karyawan.index')
        ->with('success', 'Karyawan berhasil dihapus');
    }

    public function karyawan()
    {
        $user = auth()->user();
        $karyawanId = $user->karyawan->id;

        // Ambil semua order yang ditugaskan ke karyawan ini
        $orders = \App\Models\Order::where('karyawan_id', $karyawanId);

        $data = [
            'totalTugas' => (clone $orders)->count(),
            'menunggu'   => (clone $orders)->where('status_kerja', 'menunggu')->count(),
            'proses'     => (clone $orders)->where('status_kerja', 'proses')->count(),
            'selesai'    => (clone $orders)->where('status_kerja', 'selesai')->count(),
            // Ambil order yang belum selesai untuk tabel "Tugas Aktif"
            'tugasAktif' => (clone $orders)->where('status_kerja', '!=', 'selesai')
                            ->with('customer')
                            ->orderBy('created_at', 'desc')
                            ->get(),
        ];

        return view('dashboard.karyawan', $data);
}

public function laporanRating()
{
    // Mengambil user dengan jabatan produksi dan menghitung rata-rata skornya
    $laporan = \App\Models\User::where('jabatan', 'produksi')
        ->withAvg('ratingsAsKaryawan', 'skor') // Menghitung rata-rata skor
        ->withCount('ratingsAsKaryawan')      // Menghitung jumlah orang yang menilai
        ->orderBy('ratings_as_karyawan_avg_skor', 'desc')
        ->get();

    // Mengambil 10 ulasan terbaru untuk ditampilkan di bawah tabel
    $ulasanTerbaru = \App\Models\Rating::with(['order', 'karyawan'])
        ->latest()
        ->take(10)
        ->get();

    return view('laporan.rating', compact('laporan', 'ulasanTerbaru'));
}
}