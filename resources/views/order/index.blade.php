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
                        <th>Tanggal Selesai</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                        <th>Petugas (PJ)</th> 
                        <th width="180">Aksi</th> 
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $o)
                        <tr>
                            <td>{{ $o->invoice_code }}</td>
                            <td>{{ $o->customer->name }}</td>
                            <td>{{ $o->received_at }}</td>
                            <td>{{ $o->pickup_at ? \Carbon\Carbon::parse($o->pickup_at)->format('d/m/y') : '-' }}
                            </td>
                            <td>
                                @php
                                    $sudahEstimasi = \Carbon\Carbon::now()->greaterThanOrEqualTo($o->pickup_at);
                                @endphp

                                @if($o->rating == 'selesai' || ($o->karyawan_id && $sudahEstimasi))
                                    <span class="badge bg-success">Selesai</span>
                                @elseif($o->karyawan_id)
                                    <span class="badge bg-info">Proses</span>
                                @else
                                    <span class="badge bg-secondary">Pending</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $o->payment_status == 'lunas' ? 'bg-success' : 'bg-danger' }}">
                                    {{ str_replace('_', ' ', ucfirst($o->payment_status)) }}
                                </span>
                            </td>
                            
                            {{-- Kolom Petugas --}}
                            <td>
                                @if($o->karyawan)
                                    {{ $o->karyawan->name }} 
                                @else
                                    <span class="text-muted small">Belum ditunjuk</span>
                                @endif
                            </td>
                            
                            {{-- Aksi --}}
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('order.detail.index', $o->id) }}" class="btn btn-sm btn-info text-white">
                                        Detail
                                    </a>
                                    <a href="{{ route('order.receipt', $o->id) }}" target="_blank" class="btn btn-sm btn-dark">
                                        Cetak
                                    </a>
                                    
                                    @if(auth()->user()->role === 'admin' && $o->payment_status !== 'lunas')
                                        <form action="{{ route('order.destroy', $o->id) }}" method="POST" onsubmit="return confirm('Hapus order?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada order</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection