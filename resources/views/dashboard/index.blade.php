@extends('layouts.app')

@section('title', 'Dashboard')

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
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->customer->name ?? '-' }}</td>
                    <td>
                        <span class="badge bg-{{ 
                            $order->order_status == 'pending' ? 'warning' :
                            ($order->order_status == 'dicuci' ? 'info' : 'success')
                        }}">
                            {{ ucfirst($order->order_status) }}
                        </span>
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
