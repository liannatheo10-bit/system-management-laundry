@extends('layouts.app')

@section('title', 'Laporan Karyawan')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Laporan Pekerjaan Karyawan</h4>

        {{-- tombol download PDF --}}
        <a href="{{ route('laporan.karyawan.download') }}"
           class="btn btn-danger">
            <i class="bi bi-file-earmark-pdf"></i> Download PDF
        </a>
    </div>

    <table class="table table-bordered table-sm">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama Karyawan</th>
                <th>Total Order</th>
                <th>Total Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporan as $i => $row)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>
                        <a href="{{ route('laporan.detail_karyawan', $row->karyawan->id) }}">
                            {{ $row->karyawan->user->name }}
                        </a>
                    </td>
                    <td>{{ $row->total_order }}</td>
                    @php
                        $totalNominal = \App\Models\Order::whereIn(
                            'id',
                            \App\Models\Tugas::where('karyawan_id', $row->karyawan_id)
                                ->where('status','selesai')
                                ->pluck('order_id')
                        )->sum('total_amount');

                    @endphp

                    <td>Rp {{ number_format($totalNominal,0,',','.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">
                        Belum ada data
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>
@endsection
