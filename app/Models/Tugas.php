<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tugas extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'karyawan_id',
        'jenis_tugas',
        'posisi',
        'status',
        'completed_at',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }
}
