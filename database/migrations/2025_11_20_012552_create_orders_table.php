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

            // Relasi
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('cashier_id')->constrained('users'); // User yang login (Kasir)

            // Data Transaksi
            $table->dateTime('received_at');
            $table->dateTime('pickup_at')->nullable();
            $table->float('total_weight')->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);

            // Status
            $table->enum('payment_status', ['lunas', 'belum_lunas'])->default('belum_lunas');
            $table->enum('order_status', ['pending', 'dicuci', 'selesai', 'diambil'])->default('pending');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
