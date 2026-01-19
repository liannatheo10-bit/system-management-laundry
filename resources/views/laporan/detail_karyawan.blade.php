@extends('layouts.app')

@section('title', 'Detail Order Karyawan')

@section('content')
<div class="container">
    <h4 class="mb-3">
        Detail Order: {{ $karyawan->user->name }}
    </h4>
    <p>Posisi: {{ ucfirst($karyawan->posisi) }}</p>

    <div class="mb-3">
        <strong>Total Nominal:</strong>
        Rp {{ number_format($totalNominal, 0, ',', '.') }}
    </div>

    <table class="table table-bordered table-sm">
        <thead>
            <tr>
                <th>No</th>
                <th>Invoice</th>
                <th>Pelanggan</th>
                <th>Tanggal</th>
                <th>Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $i => $order)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $order->invoice_code }}</td>
                <td>{{ $order->customer->name ?? '-' }}</td>
                <td>{{ $order->created_at->format('d-m-Y') }}</td>
                <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Tidak ada order</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('laporan.karyawan') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>
@endsection
