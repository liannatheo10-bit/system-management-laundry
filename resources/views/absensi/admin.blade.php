@extends('layouts.app')

@section('title', 'Data Absensi Karyawan')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-body">

            <h4 class="mb-3">Data Absensi Karyawan</h4>

            <a href="{{ route('absensi.admin.pdf') }}"
            class="btn btn-danger mb-3">
                <i class="bi bi-file-earmark-pdf"></i> Download PDF
            </a>

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Karyawan</th>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($absensis as $a)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $a->karyawan->user->name }}</td>
                            <td>{{ $a->date }}</td>
                            <td>{{ $a->check_in }}</td>
                            <td>{{ $a->check_out ?? '-' }}</td>
                            <td>
                                <span class="badge bg-success">
                                    {{ $a->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Belum ada data absensi
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection
