@extends('layouts.app')

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold"><i class=" me-2"></i>Daftar Tugas Saya</h3>
        <div class="text-muted">Hari ini: {{ date('d M Y') }}</div>
    </div>

    <div class="row">
        @forelse($tugas as $t)
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 pt-3">
                        <span class="badge bg-light text-primary border border-primary small">
                            {{ $t->invoice_code }}
                        </span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-1">{{ $t->customer->name }}</h5>
                        <p class="text-muted small mb-3">Diterima: {{ $t->received_at }}</p>
                        
                        <div class="alert {{ $t->status_kerja == 'proses' ? 'alert-warning' : 'alert-secondary' }} py-2 border-0">
                            <small class="fw-bold text-uppercase">Status: {{ $t->status_kerja }}</small>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 pb-3">
                        <form action="{{ route('order.update_status', $t->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            @if($t->status_kerja == 'menunggu')
                                <input type="hidden" name="status" value="proses">
                                <button type="submit" class="btn btn-primary w-100 py-2">Mulai Pengerjaan</button>
                            @elseif($t->status_kerja == 'proses')
                                <input type="hidden" name="status" value="selesai">
                                <button type="submit" class="btn btn-success w-100 py-2">Selesaikan Tugas</button>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="100" class="opacity-25 mb-3">
                <p class="text-muted">Tidak ada tugas aktif untuk Anda saat ini.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection