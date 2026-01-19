{{-- resources/views/karyawan/index.blade.php --}}

@extends('layouts.app')

@section('title', 'Data Karyawan')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-semibold mb-0">Data Karyawan</h4>
                @if(in_array(auth()->user()->role, ['owner', 'admin']))
                    
                        <a class=" btn btn-primary" href="{{ route('laporan.karyawan') }}">
                            Laporan Karyawan
                        </a>
                    
                @endif


                <a href="{{ route('karyawan.create') }}" class="btn btn-primary">
                    + Tambah Karyawan
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Posisi</th>
                            <th>Gaji</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($karyawans as $index => $karyawan)
                            <tr>
                                <td class="text-center">{{ $karyawan->id }}</td>
                                <td>{{ $karyawan->user->name }}</td>
                                <td>{{ $karyawan->user->email }}</td>
                                <td>{{ $karyawan->user->phone ?? '-' }}</td>
                                <td>{{ ucfirst($karyawan->posisi) }}</td>
                                <td>Rp {{ number_format($karyawan->salary, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('karyawan.edit', $karyawan->id) }}"
                                       class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <form action="{{ route('karyawan.destroy', $karyawan->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin hapus karyawan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    Belum ada data karyawan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection
