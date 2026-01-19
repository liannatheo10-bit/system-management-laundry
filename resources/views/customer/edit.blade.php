@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">Edit Pelanggan</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('customer.update', $customers->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="name"
                           class="form-control"
                           value="{{ $customers->name }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Telepon</label>
                    <input type="text" name="phone"
                           class="form-control"
                           value="{{ $customers->phone }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="address"
                              class="form-control"
                              rows="3">{{ $customers->address }}</textarea>
                </div>

                <button class="btn btn-primary">Update</button>
                <a href="{{ route('customer.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>

</div>
@endsection
