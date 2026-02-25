@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="fw-bold mb-4">Laporan Performa Karyawan</h3>

    <div class="row">
        {{-- Tabel Ranking Karyawan --}}
        <div class="col-md-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold">Ranking Kepuasan Pelanggan</div>
                <div class="card-body">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Karyawan</th>
                                <th>Total Dinilai</th>
                                <th>Rata-rata Skor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($laporan as $k)
                            <tr>
                                <td>
                                    <span class="fw-bold">{{ $k->name }}</span>
                                </td>
                                <td>{{ $k->ratings_as_karyawan_count }} Kali</td>
                                <td>
                                    <div class="text-warning">
                                        {{ number_format($k->ratings_as_karyawan_avg_skor, 1) }} 
                                        <i class="bi bi-star-fill small"></i>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Ulasan Terbaru --}}
        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold">Ulasan Pelanggan Terbaru</div>
                <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                    @foreach($ulasanTerbaru as $u)
                    <div class="mb-3 p-2 border-bottom">
                        <div class="d-flex justify-content-between">
                            <small class="fw-bold text-primary">#{{ $u->order->invoice_code }}</small>
                            <small class="text-muted">{{ $u->created_at->diffForHumans() }}</small>
                        </div>
                        <p class="mb-1 small">"{{ $u->comment ?? 'Tanpa ulasan' }}"</p>
                        <small class="text-muted">Karyawan: <strong>{{ $u->karyawan->name }}</strong></small>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection