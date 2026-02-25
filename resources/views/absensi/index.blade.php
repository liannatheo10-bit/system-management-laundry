@extends('layouts.app')

@section('title', 'Absensi')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            <h4 class="mb-3">Absensi Hari Ini</h4>

            {{-- Pesan Notifikasi --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if($absenHariIni)
                {{-- Tampilan Sederhana Info Absen --}}
                <div class="alert alert-info">
                    <p class="m-0">Status: <b>{{ $absenHariIni->status }}</b></p>
                    <p class="m-0">Jam masuk: <b>{{ $absenHariIni->check_in }}</b></p>
                    <p class="m-0">Batas jam masuk: <b>08:00</b></p>
                    @if($absenHariIni->check_out)
                        <p class="m-0">Jam pulang: <b>{{ $absenHariIni->check_out }}</b></p>
                    @endif
                </div>

                @if(!$absenHariIni->check_out)
                    @php
                        // checkout jam 17:00
                        $sudahJamPulang = \Carbon\Carbon::now()->hour >= 17;
                    @endphp

                    <form action="{{ route('absensi.checkout') }}" method="POST">
                        @csrf
                        {{-- Tombol akan otomatis mati (grey) jika belum jam 17:00 --}}
                        <button class="btn btn-warning" {{ !$sudahJamPulang ? 'disabled' : '' }}>
                            {{ $sudahJamPulang ? 'Absen Pulang' : 'Belum Jam Pulang (Tunggu jam 17:00)' }}
                        </button>
                    </form>
                @endif
            @else
                {{-- Form Absen Masuk Sederhana --}}
                <form action="{{ route('absensi.store') }}" method="POST">
                    @csrf
                    <button class="btn btn-success">
                        Absen Masuk
                    </button>
                </form>
            @endif

        </div>
    </div>
</div>
@endsection