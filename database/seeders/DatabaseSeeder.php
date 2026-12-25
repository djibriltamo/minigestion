<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Employee;
use App\Models\Order;
use App\Models\Product;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (Role::cases() as $role) {
            $users[$role->value] = User::factory()->role($role)->create([
                'name' => $role->label(),
                'email' => $role->value.'@gmail.com',
            ]);
        }

        Task::factory(25)->for($users['user'])->create();
        Task::factory(5)->for($users['admin'])->create();
        Product::factory(35)->create();
        Product::inRandomOrder()->take(12)->get()->each(
            fn ($product) => Order::factory()
                ->for($users['user'])
                ->for($product)
                ->create(['unit_price' => $product->price])
        );
        Employee::factory(25)->create();

    }
}
