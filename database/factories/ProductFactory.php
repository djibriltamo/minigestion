<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sku' => 'PRD-' . strtoupper(fake()->unique()->bothify('????####')),
            'name' => ucfirst(fake()->words(3, true)),
            'brand' => fake()->randomElement(['Samsung', 'Apple', 'Lenovo', 'HP', 'Xiaomi', 'Logitech', 'Philips']),
            'category' => array_rand(\App\Models\Product::CATEGORIES),
            'description' => fake()->paragraph(),
            'price' => fake()->randomFloat(2, 5, 1500),
            'stock' => fake()->numberBetween(0, 100),
        ];
    }
}
