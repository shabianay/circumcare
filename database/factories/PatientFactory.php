<?php

namespace Database\Factories;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

class PatientFactory extends Factory
{
    protected $model = Patient::class;

    public function definition(): array
    {
        return [
            'parent_name'  => fake()->name(),
            'whatsapp'     => fake()->phoneNumber(),
            'email'        => fake()->email(),
            'patient_name' => fake()->firstName('male'),
            'birth_date'   => fake()->date(),
            'weight'       => fake()->randomFloat(1, 10, 50),
        ];
    }
}
