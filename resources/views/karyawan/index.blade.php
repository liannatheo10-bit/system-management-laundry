@extends('layouts.app')

@section('title', 'Data Karyawan')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-semibold mb-0">Data Karyawan</h4>
                <div class="d-flex gap-2">
                    @if(in_array(auth()->user()->role, ['owner', 'admin']))
                        <a class="btn btn-outline-warning" href="{{ route('laporan.rating') }}">
                            <i class="bi bi-star-half"></i> Laporan Rating
                        </a>
                    @endif
                    @if(in_array(auth()->user()->role, ['owner', 'admin']))
                        <a class="btn btn-outline-danger" href="{{ route('laporan.karyawan') }}">
                            <i class="bi bi-file-earmark-pdf"></i> Laporan Karyawan
                        </a>
                    @endif
                    <a href="{{ route('karyawan.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> Tambah Karyawan
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Posisi</th>
                            <th>Gaji</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($karyawans as $karyawan)
                            <tr>
                                <td>{{ $karyawan->id }}</td>
                                <td class="fw-bold">{{ $karyawan->user->name }}</td>
                                {{-- Jika email null (produksi), tampilkan strip --}}
                                <td class="text-muted">{{ $karyawan->user->email ?? '-' }}</td>
                                <td>{{ $karyawan->user->phone ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $karyawan->user->jabatan == 'kasir' ? 'bg-info' : 'bg-secondary' }}">
                                        {{ $karyawan->user->jabatan == 'kasir' ? 'Kasir' : 'Produksi' }}
                                    </span>
                                </td>
                                <td>Rp {{ number_format($karyawan->salary, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    
                                        <a href="{{ route('karyawan.edit', $karyawan->id) }}" 
                                            class="btn btn-sm btn-warning">
                                            Edit
                                        </a>
                                        <form action="{{ route('karyawan.destroy', $karyawan->id) }}" 
                                            method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus karyawan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada data karyawan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection