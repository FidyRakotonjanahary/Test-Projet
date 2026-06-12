<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\User;
use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockMovement>
 */
class StockMovementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'user_id' => User::factory(),
            'type' => $this->faker->randomElement(['in', 'out', 'adjustment']),
            'quantity' => $this->faker->numberBetween(1, 50),
            'reason' => $this->faker->sentence(),
            'unit_price' => $this->faker->randomFloat(2, 5, 200),
        ];
    }
}
