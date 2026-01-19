<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;


class AbsensiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $karyawan = auth()->user()->karyawan;
        $today = Carbon::today()->toDateString();

        $absenHariIni = Absensi::where('karyawan_id', $karyawan->id)
            ->where('date', $today)
            ->first();

        return view('absensi.index', compact('absenHariIni'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $karyawan = auth()->user()->karyawan;
        $today = Carbon::today()->toDateString();

        // CEK SUDAH ABSEN ATAU BELUM
        $cek = Absensi::where('karyawan_id', $karyawan->id)
            ->where('date', $today)
            ->exists();

        if ($cek) {
            return back()->with('error', 'Anda sudah absen hari ini');
        }

        Absensi::create([
            'karyawan_id' => $karyawan->id,
            'date'        => $today,
            'check_in'    => Carbon::now()->format('H:i:s'),
            'status'      => 'Hadir',
        ]);

        return back()->with('success', 'Absen berhasil');
    
    }

    /**
     * Display the specified resource.
     */
    public function show(Absensi $absensi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Absensi $absensi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Absensi $absensi)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Absensi $absensi)
    {
        //
    }

    public function admin()
    {
        $absensis = \App\Models\Absensi::with('karyawan.user')
            ->orderBy('date', 'desc')
            ->orderBy('check_in', 'desc')
            ->get();

        return view('absensi.admin', compact('absensis'));
    }

    public function downloadPdf()
    {
        $absensis = \App\Models\Absensi::with('karyawan.user')
            ->orderBy('date', 'desc')
            ->get();

        $pdf = Pdf::loadView('absensi.pdf', compact('absensis'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('laporan-absensi-karyawan.pdf');
    }
}
