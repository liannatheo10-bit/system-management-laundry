@extends('layouts.app')

@section('title', 'Order Laundry')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-body">

            <div class="d-flex justify-content-between mb-3">
                <h4>Order Laundry</h4>
                <a href="{{ route('order.create') }}" class="btn btn-primary">
                    + Order Baru
                </a>
            </div>

            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Pelanggan</th>
                        <th>Tanggal Terima</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $o)
                        <tr>
                            <td>{{ $o->invoice_code }}</td>
                            <td>{{ $o->customer->name }}</td>
                            <td>{{ $o->received_at }}</td>
                            <td>
    <span class="badge 
        @if($o->order_status=='pending') bg-secondary
        @elseif($o->order_status=='dicuci') bg-warning
        @elseif($o->order_status=='selesai') bg-success
        @endif">
        {{ ucfirst($o->order_status) }}
    </span>
</td>

                            <td>{{ $o->payment_status }}</td>
                            <td>
                                <a href="{{ route('order.detail.index', $o->id) }}"
                                class="btn btn-sm btn-info">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada order</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection
