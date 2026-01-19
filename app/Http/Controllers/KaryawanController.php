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
        //
        // Ambil data Employee beserta data User-nya (untuk nama & email)
        // Kita gunakan paginate(10) agar kalau karyawannya ratusan, tidak berat.
        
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

    

    $request->validate([
        'name'     => 'required|string',
        'email'    => 'required|email|unique:users,email',
        'password' => 'required|min:6',
        'role'     => 'required|in:admin,karyawan',
        'posisi' => 'nullable|in:kasir,cuci,setrika,packing',
        'salary'   => 'required_if:role,karyawan|numeric',
    ]);

    // OWNER tidak boleh punya posisi
    if ($request->role === 'admin') {
        $request->merge([
            'posisi' => null,
            'salary'   => null
        ]);
    }

    // KARYAWAN wajib punya posisi
    if ($request->role === 'karyawan' && !$request->posisi) {
        return back()->withErrors([
            'posisi' => 'Posisi wajib diisi untuk karyawan'
        ]);
    }

    // CREATE USER
    $user = User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'password' => Hash::make($request->password),
        'role'     => $request->role,
        'phone'    => $request->phone,
    ]);

    // CREATE DATA KARYAWAN (HANYA JIKA ROLE = KARYAWAN)
    if ($request->role === 'karyawan') {
        Karyawan::create([
            'user_id'  => $user->id,
            'posisi'  => $request->posisi ?? $request->position,
            'salary'   => $request->salary,
        ]);
    }

    return redirect()->route('karyawan.index')
        ->with('success', 'Data berhasil ditambahkan');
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
    public function update(Request $request, $id)
{
    $karyawan = Karyawan::findOrFail($id);
    $user = $karyawan->user;

    $request->validate([
        'name'   => 'required|string',
        'email'  => 'required|email|unique:users,email,' . $user->id,
        'posisi' => 'required_if:role,karyawan|in:kasir,cuci,setrika,packing',
        'salary' => 'required|numeric',
    ]);

    $user->update([
        'name'  => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
    ]);

    if ($request->password) {
        $user->update([
            'password' => Hash::make($request->password),
        ]);
    }

    $karyawan->update([
        'posisi' => $request->posisi,
        'salary'   => $request->salary,
    ]);

    return redirect()->route('karyawan.index')
        ->with('success', 'Karyawan berhasil diperbarui');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    DB::transaction(function () use ($id) {

        $karyawan = Karyawan::with('user')->findOrFail($id);

        // 1. Lepas relasi tugas (karena nullable)
        $karyawan->tugas()->update([
            'karyawan_id' => null
        ]);

        // 2. Hapus absensi (cascade juga aman)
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
}