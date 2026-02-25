<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;

class Karyawan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'salary',
    ];

    public function order()
{
    return $this->hasMany(Order::class, 'karyawan_id');
}

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }

    public function tugas()
    {
        return $this->hasMany(Tugas::class);
    }
}
