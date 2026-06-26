<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'specialization',
        'photo',
        'daily_quota',
        'rating',
        'total_patients',
        'branch_ids',
        'work_days',
        'work_start',
        'work_end',
        'is_active',
    ];

    protected $casts = [
        'branch_ids' => 'array',
        'work_days'  => 'array',
        'is_active'  => 'boolean',
        'rating'     => 'float',
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function offDays()
    {
        return $this->hasMany(DoctorOffDay::class);
    }

    // Hitung slot penuh pada tanggal tertentu
    public function bookedCountOn(string $date): int
    {
        return $this->appointments()
            ->where('appointment_date', $date)
            ->whereNotIn('status', ['cancelled'])
            ->count();
    }
}
