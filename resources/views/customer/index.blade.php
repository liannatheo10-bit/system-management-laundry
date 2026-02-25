@extends('layouts.app')

@section('title', 'Daftar Pelanggan')
@php
$no = 1 ;
@endphp

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-body">

            {{-- Header --}}
            <div class="d-flex justify-content-between mb-3">
                <h4>Daftar Pelanggan</h4>
                <a href="{{ route('customer.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Tambah Pelanggan
                </a>
            </div>

            {{-- Table --}}
            <table class="table table-bordered table-striped">
                <thead class="table">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Telepon</th>
                        <th>Alamat</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $p)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>{{ $p->name }}</td>
                            <td>{{ $p->phone }}</td>
                            <td>{{ $p->address ?? '-' }}</td>
                            <td>
                                <a href="{{ route('customer.edit', $p->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('customer.destroy', $p->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin hapus?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada pelanggan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection