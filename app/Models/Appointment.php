<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'booking_code',
        'patient_id',
        'doctor_id',
        'branch_id',
        'method',
        'treatment_method_id',
        'appointment_date',
        'appointment_time',
        'queue_number',
        'total_price',
        'dp_amount',
        'status',
        'notes',
        'medical_notes',
        'coupon_id',
        'discount_amount',
        'remaining_paid',
        'remaining_paid_at',
        'remaining_payment_method',
    ];

    protected $casts = [
        'appointment_date' => 'date',
        'total_price'      => 'float',
        'dp_amount'        => 'float',
        'discount_amount'  => 'float',
        'remaining_paid'   => 'boolean',
        'remaining_paid_at' => 'datetime',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function treatmentMethod()
    {
        return $this->belongsTo(TreatmentMethod::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getMethodLabelAttribute(): string
    {
        if ($this->treatmentMethod) {
            return $this->treatmentMethod->name;
        }

        return $this->method;
    }

    public static function generateCode(): string
    {
        $date = now()->format('Ymd');
        $count = self::whereDate('created_at', today())->count() + 1;
        return 'CC-' . $date . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    public function getRemainingAmountAttribute(): float
    {
        return max(0, $this->total_price - $this->dp_amount - $this->discount_amount);
    }
}
