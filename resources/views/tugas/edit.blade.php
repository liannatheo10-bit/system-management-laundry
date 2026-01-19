@extends('layouts.app')

@section('title', 'Edit Tugas')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-body">

            <h4 class="mb-3">Edit Tugas Laundry</h4>

            <form action="{{ route('tugas.update', $tugas->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- ORDER --}}
                <div class="mb-3">
                    <label class="form-label">Order</label>
                    <select name="order_id" class="form-control" required>
                        <option value="">-- Pilih Order --</option>
                        @foreach ($orders as $o)
                            <option value="{{ $o->id }}"
                                {{ $tugas->order_id == $o->id ? 'selected' : '' }}>
                                {{ $o->invoice_code }} - {{ $o->customer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- JENIS TUGAS --}}
                <div class="mb-3">
                    <label class="form-label">Jenis Tugas</label>
                    <select name="jenis_tugas" class="form-control" required>
                        <option value="cuci" {{ $tugas->jenis_tugas == 'cuci' ? 'selected' : '' }}>Cuci</option>
                        <option value="setrika" {{ $tugas->jenis_tugas == 'setrika' ? 'selected' : '' }}>Setrika</option>
                        <option value="packing" {{ $tugas->jenis_tugas == 'packing' ? 'selected' : '' }}>Packing</option>
                    </select>
                </div>

                {{-- STATUS --}}
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control" required>
                        <option value="menunggu" {{ $tugas->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="proses" {{ $tugas->status == 'proses' ? 'selected' : '' }}>Proses</option>
                        <option value="selesai" {{ $tugas->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                {{-- KARYAWAN --}}
                <div class="mb-3">
                    <label class="form-label">Karyawan</label>
                    <select name="karyawan_id" class="form-control">
                        <option value="">-- Belum Ditugaskan --</option>
                        @foreach ($karyawans as $k)
                            <option value="{{ $k->id }}"
                                {{ $tugas->karyawan_id == $k->id ? 'selected' : '' }}>
                                {{ $k->user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('tugas.index') }}" class="btn btn-secondary me-2">
                        Kembali
                    </a>
                    <button class="btn btn-primary">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
