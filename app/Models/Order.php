<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_code',
        'customer_id',
        'cashier_id',
        'received_at',
        'pickup_at',
        'total_weight',
        'total_amount',
        'payment_status',
        'order_status',
    ];

    public function cashier()
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function details()
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function tugas()
    {
        return $this->hasMany(Tugas::class);
    }

    public function refreshStatus()
{
    $total = $this->tugas()->count();
    $selesai = $this->tugas()->where('status', 'selesai')->count();
    $proses  = $this->tugas()->where('status', 'proses')->count();

    if ($selesai === $total && $total > 0) {
        $this->update(['order_status' => 'selesai']);
    } elseif ($proses > 0) {
        $this->update(['order_status' => 'dicuci']);
    } else {
        $this->update(['order_status' => 'pending']);
    }
}




}
