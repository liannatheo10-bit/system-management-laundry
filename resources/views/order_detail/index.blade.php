@extends('layouts.app')

@section('title', 'Detail Order')

@section('content')


<div class="container-fluid">
    <div class="card mb-3">
        <div class="card-body">
            <h5>Invoice: {{ $order->invoice_code }}</h5>
            <p>Pelanggan: {{ $order->customer->name }}</p>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            @if($order->payment_status !== 'lunas')
            <form method="POST" action="{{ route('order.detail.store', $order->id) }}">
    @csrf
    <div class="row g-2">
        <div class="col-md-5">
            <select name="service_name" class="form-control" required>
                <option value="">-- Pilih Layanan --</option>
                @foreach($layanan as $nama => $harga)
                    <option value="{{ $nama }}">
                        {{ $nama }} - Rp {{ number_format($harga) }}/kg
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <input type="number" step="0.1" name="quantity"
                class="form-control"
                placeholder="Berat (kg)" required>
        </div>

        <div class="col-md-3">
            <button class="btn btn-primary w-100">
                Tambah
            </button>
        </div>
    </div>
</form>
@endif

        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach($details as $d)
                    <tr>
                        <td>{{ $d->service_name }}</td>
                        <td>Rp {{ number_format($d->unit_price) }}</td>
                        <td>{{ $d->quantity }}</td>
                        <td>Rp {{ number_format($d->sub_total) }}</td>
                        <td class="text-center align-middle text-nowrap">
                    @if($order->payment_status !== 'lunas')
                        <form action="{{ route('order.detail.destroy', $d->id) }}" method="POST" class="m-0">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">
                                Hapus
                            </button>
                        </form>
                    @else
                        <span class="text-muted">Terkunci</span>
                    @endif
                </td>


                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="d-flex justify-content-between align-items-center mt-3">
            <strong>Total: Rp {{ number_format($order->total_amount) }}</strong>

            @if(auth()->user()->canLunas() && $order->payment_status === 'belum_lunas')
                <form method="POST" action="{{ route('order.lunas', $order->id) }}">
                    @csrf
                    <button class="btn btn-success btn-sm">
                        Lunas
                    </button>
                </form>
            @endif
        </div>


            


            
        </div>
    </div>
</div>
@endsection
