@extends('layouts.app')

@section('title', 'Edit Karyawan')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-body">

            <h4 class="mb-4">Edit Karyawan</h4>

            <form action="{{ route('karyawan.update', $karyawan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ $karyawan->user->name }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ $karyawan->user->email }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Telepon</label>
                        <input type="text" name="phone" class="form-control"
                               value="{{ $karyawan->user->phone }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password (Opsional)</label>
                        <input type="password" name="password" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Posisi</label>
                        <select name="posisi" class="form-select">
                            <option value="cuci" {{ $karyawan->posisi=='cuci'?'selected':'' }}>Cuci</option>
                            <option value="setrika" {{ $karyawan->posisi=='setrika'?'selected':'' }}>Setrika</option>
                            <option value="packing" {{ $karyawan->posisi=='packing'?'selected':'' }}>Packing</option>
                            <option value="kasir" {{ $karyawan->posisi=='kasir'?'selected':'' }}>Kasir</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gaji</label>
                        <input type="number" name="salary" class="form-control"
                               value="{{ $karyawan->salary }}" required>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('karyawan.index') }}" class="btn btn-secondary me-2">
                        Batal
                    </a>
                    <button class="btn btn-primary">
                        Update
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
