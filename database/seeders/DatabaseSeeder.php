<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Karyawan;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Tugas;
use App\Models\Absensi;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $owner = User::create([
            'name' => 'Test Owner',
            'email' => 'owner@example.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
            'phone' => '081111',
        ]);

        $kasirUser = User::create([
            'name' => 'Test Kasir',
            'email' => 'kasir@example.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan',
            'phone' => '0822222',
        ]);

        $cuciUser = User::create([
            'name' => 'Test Cuci',
            'email' => 'cuci@example.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan',
            'phone' => '0822222',
        ]);

        Karyawan::create([
            'user_id' => $kasirUser->id,
            'position' => 'kasir',
            'salary' => 3000000,
        ]);
        
        $karyawanCuci = Karyawan::create([
            'user_id' => $cuciUser->id,
            'position' => 'pencuci',
            'salary' => 2500000,
        ]);

        $cust1 = Customer::create([
            'name' => 'Pak Ahmad',
            'phone' => '08999999999',
            'address' => 'Jl. Mawar No. 10',
        ]);

        $cust2 = Customer::create([
            'name' => 'Bu Ani',
            'phone' => '08888888888',
            'address' => 'Komp. Griya Indah',
        ]);

        $order1 = Order::create([
            'invoice_code' => 'INV-' . now()->format('dmY') . '-001',
            'customer_id' => $cust1->id,
            'cashier_id' => $kasirUser->id,
            'received_at' => now(),
            'total_weight' => 5.5,
            'total_amount' => 38500, // Misal 7000/kg
            'payment_status' => 'lunas',
            'order_status' => 'dicuci',
        ]);

        OrderDetail::create([
            'order_id' => $order1->id,
            'service_name' => 'Cuci Komplit Reguler',
            'unit_price' => 7000,
            'quantity' => 5.5,
            'sub_total' => 38500,
        ]);

        Tugas::create([
            'order_id' => $order1->id,
            'karyawan_id' => $karyawanCuci->id, // Rudi yang mengerjakan
            'jenis_tugas' => 'cuci',
            'status' => 'proses',
        ]);

        Tugas::create([
            'order_id' => $order1->id,
            'karyawan_id' => null, // Belum ada yang ambil
            'jenis_tugas' => 'setrika',
            'status' => 'menunggu',
        ]);

        // BUAT ABSENSI HARI INI
        Absensi::create([
            'karyawan_id' => $karyawanCuci->id,
            'date' => now()->toDateString(),
            'check_in' => '08:00:00',
            'status' => 'Hadir',
        ]);
    }
}
