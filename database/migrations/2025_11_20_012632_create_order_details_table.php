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
        Schema::create('order_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
        
            // Input manual karena tabel PaketLayanan dihapus
            $table->string('service_name'); // Misal: "Cuci Kering"
            $table->decimal('unit_price', 12, 2); // Harga per kg/pcs saat itu
            $table->float('quantity'); // Jumlah berat/pcs
            $table->decimal('sub_total', 12, 2); // unit_price * quantity

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_details');
    }
};
