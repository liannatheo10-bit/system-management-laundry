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
        Schema::create('tugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
        
            // Karyawan yang ditugaskan (Bisa null jika belum ada yang ambil)
            $table->foreignId('karyawan_id')->nullable()->constrained('karyawans'); 
            
            $table->enum('jenis_tugas', ['cuci', 'setrika', 'packing']);
            $table->enum('status', ['menunggu', 'proses', 'selesai'])->default('menunggu');
            
            $table->dateTime('completed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tugas');
    }
};
