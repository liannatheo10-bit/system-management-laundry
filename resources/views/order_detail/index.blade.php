@extends('layouts.app')

@section('content')
<div class="container-fluid">
    {{-- Info Invoice --}}
    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between">
            <div>
                <h4>Invoice: {{ $order->invoice_code }}</h4>
                <p class="text-muted m-0">Pelanggan: {{ $order->customer->name }}</p>
                
                {{-- Info Tanggal --}}
                <div class="mt-2">
                    <small class="text-muted">Tgl Masuk: </small>
                    <small class="fw-bold me-3">{{ \Carbon\Carbon::parse($order->received_at)->format('d/m/Y') }}</small>
                    
                    <small class="text-muted">Estimasi Selesai: </small>
                    <small class="fw-bold ">{{ $order->pickup_at ? \Carbon\Carbon::parse($order->pickup_at)->format('d/m/Y') : '-' }}</small>
                </div>
            </div>
            <div class="text-end">
                <h4 class="text-primary">Total: Rp {{ number_format($order->total_amount) }}</h4>
                <span class="badge {{ $order->payment_status == 'lunas' ? 'bg-success' : 'bg-danger' }}">
                    {{ strtoupper($order->payment_status) }}
                </span>
            </div>
        </div>
    </div>

 
    {{-- Form Input Layanan --}}
    @if($order->payment_status !== 'lunas')
    <div class="card mb-3 border-primary">
        <div class="card-body">
            <form method="POST" action="{{ route('order.detail.store', $order->id) }}">
                @csrf
                <div class="row g-2">
                    <div class="col-md-5">
                        <select name="service_name" class="form-select" required>
                            <option value="">-- Pilih Layanan --</option>
                            @foreach($layanan as $nama => $harga)
                                <option value="{{ $nama }}">{{ $nama }} (Rp {{ number_format($harga) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input type="number" step="0.1" name="quantity" class="form-control" placeholder="Berat/Qty" required>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-primary w-100">Tambah Paket</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @endif

    {{-- Tabel Rincian --}}
    <div class="card mb-3">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead class="table">
                    <tr>
                        <th>Layanan</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($details as $d)
                    <tr>
                        <td>{{ $d->service_name }}</td>
                        <td>{{ number_format($d->unit_price) }}</td>
                        <td>{{ $d->quantity }}</td>
                        <td>{{ number_format($d->sub_total) }}</td>
                        <td>
                            @if($order->payment_status !== 'lunas')
                                <form action="{{ route('order.detail.destroy', $d->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Penugasan & Aksi --}}
    <div class="row mt-4">
        {{-- Penugasan Karyawan --}}
        <div class="col-md-6">
            @if($order->payment_status === 'lunas')
                <div class="card {{ $order->karyawan_id ? 'bg-light' : 'border-warning' }} shadow-sm">
                    <div class="card-body">
                        <h6 class="{{ $order->karyawan_id ? 'text-muted' : 'text-warning' }} fw-bold mb-3">
                            Penugasan Karyawan
                        </h6>
                        
                        @if($order->karyawan_id)
                            <div class="d-flex align-items-center p-2 border rounded bg-white">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                <div>
                                    {{-- Perbaikan: Langsung ke name (karena relasi ke model User) --}}
                                    <strong>{{ $order->karyawan->name }}</strong>
                                </div>
                            </div>
                        @else
                            <form method="POST" action="{{ route('order.assign_karyawan', $order->id) }}">
                                @csrf
                                <div class="input-group">
                                    <select name="karyawan_id" class="form-select border-warning" required>
                                        <option value="">-- Pilih Petugas --</option>
                                        @foreach($users as $user)
                                            @if($user->jabatan === 'produksi')
                                            <option value="{{ $user->id }}">
                                                {{ $user->name }} ({{ ucfirst($user->jabatan ?? $user->role) }})
                                            </option>
                                            @endif
                                        @endforeach
                                    </select>
                                    <button class="btn btn-warning fw-bold" type="submit">Simpan Tugas</button>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
            @else
                <div class="alert alert-info border-0 shadow-sm d-flex align-items-center">
                    <i class="bi bi-info-circle-fill fs-4 me-3"></i>
                    <div>
                        <strong>Pembayaran Belum Lunas</strong><br>
                        Selesaikan pembayaran untuk menugaskan karyawan.
                    </div>
                </div>
            @endif
        </div>

        {{-- Tombol Cetak & Lunas --}}
        <div class="col-md-6 d-flex align-items-end justify-content-end">
            <div class="d-flex gap-2">
                @if($order->payment_status === 'lunas')
                    <a href="{{ route('order.receipt', $order->id) }}" target="_blank" class="btn btn-dark px-4 py-2 shadow-sm">
                         Cetak Struk
                    </a>
                @endif
                
                @if($order->payment_status !== 'lunas')
                    <form method="POST" action="{{ route('order.lunas', $order->id) }}">
                        @csrf
                        <button class="btn btn-success px-5 py-2 fw-bold shadow-sm" onclick="return confirm('Konfirmasi Pelunasan?')">
                             BAYAR LUNAS
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <br>

    {{-- Rating --}}
    @if($order->karyawan_id && !$order->rating)
    <div class="alert alert-light border shadow-sm d-flex justify-content-between align-items-center mb-3">
        <div>
            <h6 class="mb-0 fw-bold"><i class="bi bi-star-fill text-warning me-2"></i> Beri Penilaian Pelayanan</h6>
            <small class="text-muted">Bantu kami meningkatkan kualitas layanan kami.</small>
        </div>
        <a href="{{ route('order.rate.page', $order->id) }}" class="btn btn-primary fw-bold px-4 shadow-sm">
            Beri Rating
        </a>
    </div>
    @elseif($order->rating)
    <div class="alert alert-success border-0 shadow-sm mb-3">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <h6 class="mb-1 fw-bold"><i class="bi bi-check-circle-fill me-2"></i> Penilaian Pelanggan Berhasil Dicatat</h6>
                {{-- INI YANG PENTING: Menampilkan komentar yang Anda tulis di halaman rate --}}
                <p class="mb-0 text-dark italic small">
                    <strong>Ulasan:</strong> "{{ $order->rating->comment ?? 'Pelanggan tidak meninggalkan ulasan teks.' }}"
                </p>
            </div>
            <div class="text-warning text-end">
                <div>
                    @for($i = 1; $i <= 3; $i++)
                        <i class="bi {{ $i <= $order->rating->skor ? 'bi-star-fill' : 'bi-star text-muted' }}"></i>
                    @endfor
                </div>
                
            </div>
        </div>
    </div>
    @endif


</div>
@endsection