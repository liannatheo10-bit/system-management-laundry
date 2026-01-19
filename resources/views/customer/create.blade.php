@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">Tambah Pelanggan</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('customer.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Telepon</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="address" class="form-control" rows="3"></textarea>
                </div>

                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('customer.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>

</div>
@endsection
