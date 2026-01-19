@extends('layouts.app')

@section('content')
<h2>Dashboard Admin</h2>

<div class="grid">
    <div class="card">Total Order<br><b>{{ $totalOrder }}</b></div>
    <div class="card">Pending<br><b>{{ $orderPending }}</b></div>
    <div class="card">Dicuci<br><b>{{ $orderDicuci }}</b></div>
    <div class="card">Selesai<br><b>{{ $orderSelesai }}</b></div>

    <div class="card">Total Tugas<br><b>{{ $totalTugas }}</b></div>
    <div class="card">Menunggu<br><b>{{ $tugasMenunggu }}</b></div>
    <div class="card">Proses<br><b>{{ $tugasProses }}</b></div>
    <div class="card">Selesai<br><b>{{ $tugasSelesai }}</b></div>
</div>
@endsection
