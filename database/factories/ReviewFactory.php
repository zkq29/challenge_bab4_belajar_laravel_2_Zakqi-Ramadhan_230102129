<?php
// database/factories/ReviewFactory.php
namespace Database\Factories;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    // Distribusi: 40% bintang 5, 30% bintang 4, 20% bintang 3, 10% bintang 1-2
    private function weightedRating(): int
    {
        $rand = $this->faker->numberBetween(1, 100);
        return match(true) {
            $rand <= 40 => 5,
            $rand <= 70 => 4,
            $rand <= 90 => 3,
            $rand <= 95 => 2,
            default     => 1,
        };
    }

    public function definition(): array
    {
        return [
            'user_id'    => User::inRandomOrder()->value('id'),
            'product_id' => Product::inRandomOrder()->value('id'),
            'rating'     => $this->weightedRating(),
            'comment'    => $this->faker->boolean(70)
                ? $this->faker->paragraph()
                : null,
        ];
    }
}
