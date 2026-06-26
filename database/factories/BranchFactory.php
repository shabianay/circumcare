<?php

namespace Database\Factories;

use App\Models\Branch;
use Illuminate\Database\Eloquent\Factories\Factory;

class BranchFactory extends Factory
{
    protected $model = Branch::class;

    public function definition(): array
    {
        return [
            'name'       => fake()->company() . ' Cabang',
            'slug'       => fake()->slug(),
            'address'    => fake()->address(),
            'city'       => fake()->city(),
            'phone'      => fake()->phoneNumber(),
            'open_time'  => '08:00:00',
            'close_time' => '17:00:00',
            'open_days'  => '1,2,3,4,5,6',
            'is_active'  => true,
        ];
    }
}
