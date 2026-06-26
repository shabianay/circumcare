<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorOffDay extends Model
{
    protected $fillable = [
        'doctor_id',
        'off_date',
        'reason',
    ];

    protected $casts = [
        'off_date' => 'date',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
