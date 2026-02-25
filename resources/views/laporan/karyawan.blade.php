@extends('layouts.app')

@section('title', 'Laporan Karyawan')

@php
    $no = 1;
@endphp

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
                <th>Total Order Selesai</th>
                <th>Total Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporan as $i => $row)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>
                        <a href="{{ route('laporan.detail_karyawan', $row->karyawan_id) }}">
                            {{ $row->nama_karyawan }}
                        </a>
                    </td>
                    <td>{{ $row->total_order }}</td>
                    <td>{{ $row->total_order_selesai }}</td>
                    <td>Rp {{ number_format($row->total_nominal, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">
                        Belum ada data
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>
@endsection
