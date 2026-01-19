<div class="w-60 bg-gray-800 text-white min-h-screen p-4">

    <h2 class="text-xl font-bold mb-6">Laundry System</h2>

    <ul class="space-y-3">
        <li><a href="/dashboard" class="block hover:bg-gray-700 p-2 rounded">Dashboard</a></li>
        <li><a href="/karyawan" class="block hover:bg-gray-700 p-2 rounded">Karyawan</a></li>
        <li><a href="/orders" class="block hover:bg-gray-700 p-2 rounded">Order Laundry</a></li>
        <li><a href="/absensi" class="block hover:bg-gray-700 p-2 rounded">Absensi</a></li>
        <li><a href="/customers" class="block hover:bg-gray-700 p-2 rounded">Data Pelanggan</a></li>
        <li><a href="/tugas" class="block hover:bg-gray-700 p-2 rounded">Tugas</a></li>

        <li class="border-t pt-4 mt-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-left bg-red-600 hover:bg-red-700 p-2 rounded">Logout</button>
            </form>
        </li>
    </ul>

</div>
