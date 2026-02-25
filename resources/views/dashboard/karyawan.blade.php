@extends('layouts.app')

@section('title', 'Dashboard Karyawan')

@section('content')

{{-- CARD AREA --}}
<div class="row g-4 mb-4">
    @include('components.stat-card', [
        'title' => 'Total Tugas',
        'value' => $totalTugas,
        'icon'  => 'bi-list-task',
        'color' => 'primary'
    ])

    @include('components.stat-card', [
        'title' => 'Menunggu',
        'value' => $menunggu,
        'icon'  => 'bi-hourglass',
        'color' => 'secondary'
    ])

    @include('components.stat-card', [
        'title' => 'Proses',
        'value' => $proses,
        'icon'  => 'bi-gear',
        'color' => 'warning'
    ])

    @include('components.stat-card', [
        'title' => 'Selesai',
        'value' => $selesai,
        'icon'  => 'bi-check-circle',
        'color' => 'success'
    ])
</div>

{{-- CONTENT BESAR --}}
@if(auth()->user()->jabatan === 'produksi')
<div class="card">
    <div class="card-header fw-bold">
        Tugas Aktif Saya
    </div>

    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Order</th>
                    <th>Jenis</th>
                    <th>Status</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($tugasAktif as $t)
            <tr>
                <td>{{ $t->invoice_code }}</td>
                <td>
                    <strong>{{ $t->customer->name ?? '-' }}</strong>
                    <br>
                    <small class="text-muted">Diterima: {{ $t->received_at }}</small>
                </td>
                <td>
                    {{-- Karena sistem sekarang satu orang handle semua, jenis tugasnya adalah "Lengkap" --}}
                    <span class="badge bg-info">Satu Order Penuh</span>
                </td>
                <td>
                    <span class="badge @if($t->status_kerja == 'menunggu') bg-secondary @elseif($t->status_kerja == 'proses') bg-warning @else bg-success @endif">
                        {{ ucfirst($t->status_kerja) }}
                    </span>
                </td>
                <td>
                {{-- Form ini akan berfungsi sama baik di Tugas maupun Dashboard --}}
                <form action="{{ route('order.update_status', $t->id) }}" method="POST">
                    @csrf
                    @method('PATCH') {{-- Penting: Sesuai dengan Route::patch di web.php --}}

                    @if ($t->status_kerja == 'menunggu')
                        <input type="hidden" name="status" value="proses">
                        <button type="submit" class="btn btn-sm btn-warning">
                            <i></i> Mulai Kerja
                        </button>
                    @elseif ($t->status_kerja == 'proses')
                        <input type="hidden" name="status" value="selesai">
                        <button type="submit" class="btn btn-sm btn-success">
                            <i class="bi bi-check-lg"></i> Selesaikan
                        </button>
                    @else
                        <span class="badge bg-success">
                            <i class="bi bi-check-all"></i> Selesai
                        </span>
                    @endif
                </form>
            </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center py-3">Tidak ada tugas aktif untuk Anda.</td>
            </tr>
            @endforelse
        </tbody>
        </table>
    </div>
</div>
@endif

@endsection
