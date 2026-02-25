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
        $now = Carbon::now();

        $cek = Absensi::where('karyawan_id', $karyawan->id)
            ->where('date', $today)
            ->exists();

        if ($cek) {
            return back()->with('error', 'Anda sudah absen masuk hari ini');
        }

        // Logika Terlambat: Jika lewat dari jam 08:00
        $jamMasukMaksimal = Carbon::createFromTime(8, 0, 0);
        $status = $now->gt($jamMasukMaksimal) ? 'Terlambat' : 'Hadir';

        Absensi::create([
            'karyawan_id' => $karyawan->id,
            'date'        => $today,
            'check_in'    => $now->format('H:i:s'),
            'status'      => $status,
        ]);

        $pesan = $status == 'Terlambat' ? 'Absen berhasil (Terlambat)' : 'Absen berhasil tepat waktu';
        return back()->with('success', $pesan);
    }

    public function checkout(Request $request)
    {
        $karyawan = auth()->user()->karyawan;
        $today = Carbon::today()->toDateString();
        $now = Carbon::now();

        // Cek jam pulang (Jam 17:00 / 5 Sore)
        if ($now->hour < 17) {
            return back()->with('error', 'Belum waktunya jam pulang (Min. pukul 17:00)');
        }

        $absensi = Absensi::where('karyawan_id', $karyawan->id)
            ->where('date', $today)
            ->whereNull('check_out')
            ->first();

        if (!$absensi) {
            return back()->with('error', 'Data absen tidak ditemukan atau sudah absen pulang');
        }

        $absensi->update([
            'check_out' => $now->format('H:i:s'),
        ]);

        return back()->with('success', 'Absen pulang berhasil. Selamat beristirahat!');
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

    /**
     * Handle check-out for the authenticated user.
     */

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
