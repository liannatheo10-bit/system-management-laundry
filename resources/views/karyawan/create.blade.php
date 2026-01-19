@extends('layouts.app')

@section('title', 'Tambah Karyawan')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-body">

            <h4 class="mb-4">Tambah Karyawan</h4>

            <form action="{{ route('karyawan.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Telepon</label>
                        <input type="text" name="phone" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="admin">Admin</option>
                            <option value="karyawan">Karyawan</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Posisi Pekerjaan</label>
                        <select name="posisi" class="form-select" required>
                            <option value="">-- Pilih Posisi --</option>
                            <option value="kasir">Kasir</option>
                            <option value="cuci">Cuci</option>
                            <option value="setrika">Setrika</option>
                            <option value="packing">Packing</option>
                        </select>
                    </div>


                    <div class="mb-3">
                        <label class="form-label">Gaji</label>
                        <input type="number" name="salary" class="form-control" required>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('karyawan.index') }}" class="btn btn-secondary me-2">
                        Batal
                    </a>
                    <button class="btn btn-primary">
                        Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
