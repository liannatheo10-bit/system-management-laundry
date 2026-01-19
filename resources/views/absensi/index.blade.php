@extends('layouts.app')

@section('title', 'Absensi')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">

            <h4>Absensi Hari Ini</h4>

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
                <div class="alert alert-info">
                    Anda sudah absen hari ini<br>
                    Jam masuk: <b>{{ $absenHariIni->check_in }}</b>
                </div>
            @else
                <form action="{{ route('absensi.store') }}" method="POST">
                    @csrf
                    <button class="btn btn-success">
                        Absen Hari Ini
                    </button>
                </form>
            @endif

        </div>
    </div>
</div>
@endsection
