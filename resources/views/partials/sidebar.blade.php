{{-- ===================== --}}
{{-- SIDEBAR CSS --}}
{{-- ===================== --}}
<style>
.sidebar {
    width: 240px;
    background: #ffffff;
    min-height: 100vh;
    padding: 20px 14px;
}

.sidebar ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar li {
    margin-bottom: 6px;
}

.sidebar a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    border-radius: 10px;
    color: #8fade6;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.2s ease;
}

.sidebar a:hover {
    background: #ffffff;
    color: #1e293b;
}

.sidebar a.active {
    background: #ffffff;
    color: #1e293b;
    font-weight: 600;
}

.sidebar i {
    font-size: 18px;
}
</style>

{{-- ===================== --}}
{{-- SIDEBAR HTML --}}
{{-- ===================== --}}
<div class="sidebar">
    <ul>

        {{-- DASHBOARD --}}
        <li>
            <a href="{{ route('dashboard') }}"
               class="{{ request()->is('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i> Dashboard
            </a>
        </li>

        @if(auth()->user()->role === 'karyawan')
        <li>
            <a href="{{ route('absensi.index') }}">
                <i class="bi bi-calendar-check"></i> Absensi
            </a>
        </li>
        @endif

        {{-- ADMIN --}}
        @if(auth()->user()->role === 'admin')
            <li>
                <a href="{{ route('karyawan.index') }}">
                    <i class="bi bi-people"></i> Karyawan
                </a>
            </li>

            <li>
                <a href="{{ route('absensi.admin') }}">
                    <i class="bi bi-calendar-check"></i> Absensi Karyawan
                </a>
            </li>


            <li>
                <a href="{{ route('customer.index') }}">
                    <i class="bi bi-person"></i> Pelanggan
                </a>
            </li>

            <li>
                <a href="{{ route('order.index') }}">
                    <i class="bi bi-basket"></i> Order Laundry
                </a>
            </li>

            <li>
                <a href="{{ route('tugas.index') }}">
                    <i class="bi bi-list-task"></i> Manajemen Tugas
                </a>
            </li>
        @endif

        {{-- KASIR --}}
        @if(auth()->user()->role === 'karyawan'
            && auth()->user()->karyawan
            && auth()->user()->karyawan->posisi === 'kasir')

            <li>
                <a href="{{ route('customer.index') }}">
                    <i class="bi bi-person"></i> Pelanggan
                </a>
            </li>

            <li>
                <a href="{{ route('order.index') }}">
                    <i class="bi bi-basket"></i> Order Laundry
                </a>
            </li>
        @endif

        {{-- PRODUKSI --}}
        @if(auth()->user()->role === 'karyawan'
            && auth()->user()->karyawan
            && in_array(auth()->user()->karyawan->posisi, ['cuci','setrika','packing']))

            <li>
                <a href="{{ route('tugas.index') }}">
                    <i class="bi bi-list-task"></i> Tugas 
                </a>
            </li>
        @endif

    </ul>
</div>
