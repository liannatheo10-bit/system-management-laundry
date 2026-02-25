@extends('layouts.app')

@section('title', 'Dashboard')

@php
    $no = 1;
@endphp

@section('content')

{{-- CARD AREA --}}
<div class="row g-4 mb-4">
    @include('components.stat-card', [
        'title' => 'Total Order',
        'value' => $totalOrder,
        'icon' => 'bi-bag',
        'color' => 'primary'
    ])

    @include('components.stat-card', [
        'title' => 'Pendapatan',
        'value' => 'Rp '.number_format($pendapatan),
        'icon' => 'bi-cash',
        'color' => 'success'
    ])

    @include('components.stat-card', [
        'title' => 'Pending',
        'value' => $pending,
        'icon' => 'bi-hourglass',
        'color' => 'warning'
    ])

    @include('components.stat-card', [
        'title' => 'Dicuci',
        'value' => $dicuci,
        'icon' => 'bi-water',
        'color' => 'info'
    ])
</div>

{{-- CONTENT BESAR --}}
<div class="card">
    <div class="card-header fw-bold">
        Status Order Laundry
    </div>

    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Pelanggan</th>
                    <th>Status Order</th>
                    <th>Pembayaran</th>
                    <th>Total</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $order->customer->name ?? '-' }}</td>
                    <td>
                        @php
                            // Pastikan menggunakan $order sesuai dengan penamaan di @forelse
                            $sudahEstimasi = $order->pickup_at && \Carbon\Carbon::now()->greaterThanOrEqualTo($order->pickup_at);
                        @endphp

                        @if($order->rating || ($order->karyawan_id && $sudahEstimasi))
                            <span class="badge bg-success">Selesai</span>
                        @elseif($order->karyawan_id)
                            <span class="badge bg-info">Proses</span>
                        @else
                            <span class="badge bg-secondary">Pending</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-{{ $order->payment_status == 'lunas' ? 'success' : 'secondary' }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </td>
                    <td>Rp {{ number_format($order->total_amount) }}</td>
                    <td>{{ $order->created_at->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-3">
                        Belum ada data
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


@endsection
