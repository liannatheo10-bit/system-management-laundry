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
                        <input type="text" name="name" class="form-control" value="{{ $karyawan->user->name }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Posisi Pekerjaan</label>
                        <select name="posisi" id="posisiSelect" class="form-select">
                            <option value="produksi" {{ $karyawan->user->jabatan=='produksi'?'selected':'' }}>Produksi</option>
                            <option value="kasir" {{ $karyawan->user->jabatan=='kasir'?'selected':'' }}>Kasir</option>
                        </select>
                    </div>

                    {{-- Bagian Login: Email & Password --}}
                    <div id="loginCredentials">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" id="emailInput" class="form-control" value="{{ $karyawan->user->email }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password (Kosongkan jika tidak ingin ganti)</label>
                            <input type="password" name="password" id="passwordInput" class="form-control">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Telepon</label>
                        <input type="text" name="phone" class="form-control" value="{{ $karyawan->user->phone }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gaji</label>
                        <input type="number" name="salary" class="form-control" value="{{ $karyawan->salary }}" required>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('karyawan.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const posisiSelect = document.getElementById('posisiSelect');
        const loginSection = document.getElementById('loginCredentials');
        const emailInput = document.getElementById('emailInput');

        function toggleInput() {
            if (posisiSelect.value === 'produksi') { // 'karyawan' di sini adalah value untuk Produksi
                loginSection.style.display = 'none';
                emailInput.required = false;
            } else {
                loginSection.style.display = 'block';
                emailInput.required = true;
            }
        }

        posisiSelect.addEventListener('change', toggleInput);
        toggleInput(); // Jalankan saat halaman pertama kali dimuat
    });
</script>
@endsection