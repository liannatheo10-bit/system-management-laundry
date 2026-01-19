@extends('layouts.app')

@section('title', 'Tugas Laundry')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-body">

            {{-- HEADER --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">
                    @if(auth()->user()->role === 'admin')
                        Manajemen Tugas Laundry
                    @else
                        Tugas Saya
                    @endif
                </h4>
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('tugas.create') }}" class="btn btn-primary">
                        + Tambah Tugas
                    </a>
                @endif

            </div>

            {{-- TABLE --}}
            <table class="table table-bordered table-striped mb-0">
                <thead class="table">
                    <tr>
                        <th width="5%">ID</th>
                        <th>Invoice</th>
                        <th>Pelanggan</th>
                        <th>Jenis Tugas</th>
                        <th>Status</th>
                        <th>Karyawan</th>
                        <th width="18%">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($tugas as $t)
                        <tr>
                            <td>{{ $t->id }}</td>

                            {{-- INVOICE --}}
                            <td>{{ $t->order->invoice_code ?? '-' }}</td>

                            {{-- PELANGGAN --}}
                            <td>{{ $t->order->customer->name ?? '-' }}</td>

                            {{-- JENIS --}}
                            <td>
                                <span class="badge bg-info">
                                    {{ ucfirst($t->jenis_tugas) }}
                                </span>
                            </td>

                            {{-- STATUS --}}
                            <td>
                                <span class="badge
                                    {{ $t->status === 'selesai'
                                        ? 'bg-success'
                                        : 'bg-warning text-dark' }}">
                                    {{ ucfirst($t->status) }}
                                </span>
                            </td>

                            {{-- KARYAWAN --}}
                            <td>
                                {{ $t->karyawan->user->name ?? '-' }}
                            </td>

                            {{-- AKSI --}}
                            <td>
                                {{-- ADMIN / OWNER --}}
                                @if(auth()->user()->role === 'admin')
                                    @if($t->order->payment_status !== 'lunas')
                                        <a href="{{ route('tugas.edit', $t->id) }}"
                                           class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('tugas.destroy', $t->id) }}"
                                              method="POST"
                                              class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm"
                                                onclick="return confirm('Hapus tugas ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                @endif

                                {{-- KARYAWAN --}}
                                @if(auth()->user()->role === 'karyawan')
                                    @if(
                                    $t->karyawan_id === null &&
                                    $t->status === 'menunggu' &&
                                    $t->jenis_tugas === auth()->user()->karyawan->posisi
                                )
                                        <form action="{{ route('tugas.ambil', $t->id) }}"
                                              method="POST"
                                              class="d-inline">
                                            @csrf
                                            <button class="btn btn-success btn-sm">
                                                Ambil
                                            </button>
                                        </form>
                                    @elseif($t->karyawan_id === auth()->user()->karyawan->id)
                                        <span class="badge bg-info">Tugas Saya</span>
                                    @endif

                                    @if($t->karyawan_id === auth()->user()->karyawan->id && $t->status === 'proses')
                                        <form action="{{ route('tugas.selesai', $t->id) }}"
                                              method="POST"
                                              class="d-inline">
                                            @csrf
                                            <button class="btn btn-success btn-sm">
                                                Selesai
                                            </button>
                                        </form>
                                    @elseif($t->status === 'selesai')
                                        <span class="badge bg-success">Selesai</span>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                Belum ada tugas
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection