@extends('layouts.app')

@extends('layouts.app')

@section('content')
<style>
    /* Menyembunyikan radio button asli */
    .rate-check {
        display: none;
    }
    /* Gaya ketika emoji dipilih */
    .rate-check:checked + .btn-rate {
        background-color: #f8f9fa;
        border-color: currentColor;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        transform: scale(1.05);
    }
    .btn-rate {
        transition: all 0.2s;
        cursor: pointer;
        border: 2px solid #dee2e6;
    }
</style>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card shadow border-0 text-center p-5" style="max-width: 500px; border-radius: 20px;">
        <div class="card-body">
            <h3 class="fw-bold mb-3">Penilaian Pelayanan</h3>
            <p class="text-muted mb-4">Apakah Anda puas dengan pelayanan kami?</p>

            <form action="{{ route('order.rate', $order->id) }}" method="POST">
                @csrf
                <input type="hidden" name="karyawan_id" value="{{ $order->karyawan_id }}">
                
                {{-- Emoji --}}
                <div class="d-flex justify-content-center gap-3 mb-4">
                    {{-- Tidak Puas --}}
                    <input type="radio" name="skor" value="1" id="rate1" class="rate-check" required>
                    <label for="rate1" class="btn btn-outline-danger py-3 btn-rate" style="width: 110px; border-radius: 15px;">
                        <i class="bi bi-emoji-frown fs-1 d-block"></i>
                        <small class="fw-bold">Tidak Puas</small>
                    </label>

                    {{-- Biasa --}}
                    <input type="radio" name="skor" value="2" id="rate2" class="rate-check">
                    <label for="rate2" class="btn btn-outline-warning py-3 btn-rate" style="width: 110px; border-radius: 15px;">
                        <i class="bi bi-emoji-neutral fs-1 d-block"></i>
                        <small class="fw-bold">Biasa</small>
                    </label>

                    {{-- Puas --}}
                    <input type="radio" name="skor" value="3" id="rate3" class="rate-check">
                    <label for="rate3" class="btn btn-outline-success py-3 btn-rate" style="width: 110px; border-radius: 15px;">
                        <i class="bi bi-emoji-smile fs-1 d-block"></i>
                        <small class="fw-bold">Puas</small>
                    </label>
                </div>

                {{-- Ulasan --}}
                <div class="mb-4 text-start">
                    <label for="comment" class="form-label small fw-bold text-muted">Berikan Ulasan:</label>
                    <textarea name="comment" id="comment" class="form-control" rows="3" placeholder="Tuliskan pengalaman Anda..." style="border-radius: 12px; resize: none;"></textarea>
                </div>

                {{-- Tombol Kirim --}}
                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow-sm" style="border-radius: 12px;">
                    Kirim Penilaian
                </button>
            </form>
            
            <div class="mt-3">
                <a href="{{ route('order.detail.index', $order->id) }}" class="text-decoration-none text-secondary small">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection