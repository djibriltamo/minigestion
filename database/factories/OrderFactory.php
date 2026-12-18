<?php

namespace Database\Factories;

use App\Models\Order;
use App\Enums\OrderStatus;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'product_id' => Product::factory(),
            'quantity' => fake()->numberBetween(1, 3),
            'unit_price' => fake()->randomFloat(2, 5, 500),
            'status' => fake()->randomElement(array_column(OrderStatus::cases(), 'value')),
            'address' => fake()->streetAddress() . ', ' . fake()->city(),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
