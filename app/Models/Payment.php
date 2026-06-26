<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_id',
        'transaction_id',
        'order_id',
        'amount',
        'payment_method',
        'status',
        'midtrans_response',
        'paid_at',
    ];

    protected $casts = [
        'midtrans_response' => 'array',
        'paid_at'           => 'datetime',
        'amount'            => 'float',
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}
