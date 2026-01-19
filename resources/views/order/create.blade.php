@extends('layouts.app')

@section('title', 'Order Baru')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-body">

            <h4 class="mb-3">Order Laundry Baru</h4>

            <form method="POST" action="{{ route('order.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Pelanggan</label>
                    <select name="customer_id" class="form-control" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->name }} - {{ $c->phone }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Terima</label>
                    <input type="datetime-local" name="received_at" class="form-control" required>
                </div>

                <button class="btn btn-success">Simpan Order</button>
                <a href="{{ route('order.index') }}" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>
</div>
@endsection
