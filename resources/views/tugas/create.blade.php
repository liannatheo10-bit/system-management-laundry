@extends('layouts.app')

@section('title', 'Tambah Tugas')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-body">

            <h4 class="mb-3">Tambah Tugas Laundry</h4>

            <form action="{{ route('tugas.store') }}" method="POST">
                @csrf

                {{-- ORDER --}}
                <div class="mb-3">
                    <label class="form-label">Order</label>
                    <select name="order_id" class="form-select" required>
                        <option value="">-- Pilih Order --</option>
                        @foreach ($orders as $o)
                            <option value="{{ $o->id }}">
                                {{ $o->invoice_code }} - {{ $o->customer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- JENIS TUGAS --}}
                <div class="mb-3">
                    <label class="form-label">Jenis Tugas</label>
                    <select name="jenis_tugas" class="form-select" required>
                        <option value="cuci">Cuci</option>
                        <option value="setrika">Setrika</option>
                        <option value="packing">Packing</option>
                    </select>
                </div>

                {{-- KARYAWAN --}}
                <div class="mb-3">
                    <label class="form-label">Karyawan (Opsional)</label>
                    <select name="karyawan_id" class="form-select">
                        <option value="">-- Belum Ditentukan --</option>
                        @foreach ($karyawans as $k)
                            <option value="{{ $k->id }}">
                                {{ $k->user->name }} ({{ $k->position }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('tugas.index') }}" class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>
</div>
@endsection
