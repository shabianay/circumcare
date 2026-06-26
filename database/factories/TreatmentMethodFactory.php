<?php

namespace Database\Factories;

use App\Models\TreatmentMethod;
use Illuminate\Database\Eloquent\Factories\Factory;

class TreatmentMethodFactory extends Factory
{
    protected $model = TreatmentMethod::class;

    public function definition(): array
    {
        return [
            'code'       => fake()->unique()->word(),
            'name'       => fake()->word() . ' Sunat',
            'price'      => fake()->numberBetween(600000, 2000000),
            'icon'       => '🩺',
            'is_active'  => true,
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }
}
