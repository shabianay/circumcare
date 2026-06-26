<?php

namespace Database\Factories;

use App\Models\Appointment;
use Illuminate\Database\Eloquent\Factories\Factory;

class AppointmentFactory extends Factory
{
    protected $model = Appointment::class;

    public function definition(): array
    {
        $price = fake()->numberBetween(600000, 2000000);
        return [
            'booking_code'        => Appointment::generateCode(),
            'patient_id'          => \App\Models\Patient::factory(),
            'appointment_date'    => now()->addDays(fake()->numberBetween(1, 30)),
            'appointment_time'    => fake()->randomElement(['09:00:00', '10:00:00', '11:00:00', '14:00:00']),
            'queue_number'        => fake()->numberBetween(1, 20),
            'total_price'         => $price,
            'dp_amount'           => round($price * 0.30),
            'discount_amount'     => 0,
            'status'              => 'pending',
            'method'              => 'laser',
        ];
    }
}
