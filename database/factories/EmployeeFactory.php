<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'position' => array_rand(\App\Models\Employee::POSITIONS),
            'salary' => fake()->randomFloat(2, 800, 5000),
            // environ 1 employé sur 5 n'a pas de compte : le paiement échouera, c'est voulu
            'payment_account' => fake()->boolean(80) ? 'ACC-' . fake()->numerify('##########') : null,
            'is_active' => fake()->boolean(90),
        ];
    }
}