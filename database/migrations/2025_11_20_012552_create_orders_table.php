<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
            Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->string('invoice_code')->unique();
        $table->foreignId('customer_id')->constrained('customers');
        $table->foreignId('cashier_id')->constrained('users'); 
        
        // Penugasan Langsung (Pengganti tabel tugas)
        $table->foreignId('karyawan_id')->nullable()->constrained('users')->nullOnDelete();
        $table->string('status_kerja')->default('menunggu'); // menunggu, proses, selesai

        $table->dateTime('received_at');
        $table->dateTime('pickup_at')->nullable();
        $table->decimal('total_amount', 12, 2)->default(0);
        $table->enum('payment_status', ['lunas', 'belum_lunas'])->default('belum_lunas');
        $table->enum('order_status', ['pending', 'diproses', 'selesai', 'diambil'])->default('pending');
        $table->timestamps();
    });;
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
