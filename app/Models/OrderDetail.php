<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'service_name',
        'unit_price',
        'quantity',
        'sub_total',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}