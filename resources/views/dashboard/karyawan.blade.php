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
                @forelse ($tugasAktif ?? [] as $t)
                <tr>
                    <td>{{ $t->id }}</td>
                    <td>
                        {{ $t->order->id ?? '-' }} <br>
                        <small class="text-muted">
                            {{ $t->order->customer->nama ?? '-' }}
                        </small>
                    </td>
                    <td>
                        <span class="badge bg-info">
                            {{ ucfirst($t->jenis_tugas) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-{{ $t->status == 'selesai' ? 'success' : 'warning' }}">
                            {{ ucfirst($t->status) }}
                        </span>
                    </td>
                    <td>
                        @if ($t->status !== 'selesai')
                        <form action="{{ route('tugas.selesai', $t->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-sm btn-success">
                                Selesai
                            </button>
                        </form>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-3">
                        Tidak ada tugas aktif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
