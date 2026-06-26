<?php

namespace Database\Factories;

use App\Models\Coupon;
use Illuminate\Database\Eloquent\Factories\Factory;

class CouponFactory extends Factory
{
    protected $model = Coupon::class;

    public function definition(): array
    {
        return [
            'code'           => strtoupper(fake()->unique()->lexify('PROMO????')),
            'discount_type'  => 'percentage',
            'discount_value' => 20,
            'min_purchase'   => 0,
            'max_uses'       => 100,
            'used_count'     => 0,
            'valid_from'     => now()->subDays(10),
            'valid_until'    => now()->addDays(30),
            'is_active'      => true,
        ];
    }
}
