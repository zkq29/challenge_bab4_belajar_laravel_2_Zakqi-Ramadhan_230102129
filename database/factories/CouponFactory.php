<?php
// database/factories/CouponFactory.php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CouponFactory extends Factory
{
    public function definition(): array
    {
        $type = $this->faker->randomElement(['percent', 'fixed']);
        return [
            'code'           => strtoupper($this->faker->unique()->bothify('??##??')),
            'discount_type'  => $type,
            'discount_value' => $type === 'percent'
                ? $this->faker->numberBetween(5, 50)
                : $this->faker->randomElement([5000, 10000, 25000, 50000]),
            'min_order'      => $this->faker->randomElement([0, 50000, 100000, 200000]),
            'expires_at'     => $this->faker->boolean(70)
                ? $this->faker->dateTimeBetween('-1 month', '+6 months')
                : null,
            'usage_limit'    => $this->faker->numberBetween(1, 500),
            'used_count'     => 0,
        ];
    }

    public function active(): static
    {
        return $this->state(fn($a) => [
            'expires_at' => $this->faker->dateTimeBetween('+1 day', '+6 months'),
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn($a) => [
            'expires_at' => $this->faker->dateTimeBetween('-6 months', '-1 day'),
        ]);
    }
}
