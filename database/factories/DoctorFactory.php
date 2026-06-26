<?php

namespace Database\Factories;

use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\Factory;

class DoctorFactory extends Factory
{
    protected $model = Doctor::class;

    public function definition(): array
    {
        return [
            'name'            => fake()->name(),
            'specialization'  => fake()->jobTitle(),
            'daily_quota'     => 10,
            'rating'          => 5.0,
            'total_patients'  => 100,
            'branch_ids'      => [1],
            'work_days'       => [1,2,3,4,5,6],
            'work_start'      => '08:00:00',
            'work_end'        => '17:00:00',
            'is_active'       => true,
        ];
    }
}
