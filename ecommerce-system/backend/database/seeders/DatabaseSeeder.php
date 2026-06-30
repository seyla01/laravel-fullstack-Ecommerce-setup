<?php

namespace Database\Seeders;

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
        // Create admin user
        \App\Models\User::query()->firstOrCreate(
            ['email' => 'admin@elixir.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('admin123'),
                'role' => 'admin',
            ]
        );

        // Create regular test user
        User::query()->firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
                'role' => 'customer',
            ]
        );

        // Categories
        $electronics = \App\Models\Category::create(['name' => 'Electronics']);
        $accessories = \App\Models\Category::create(['name' => 'Accessories']);
        $home = \App\Models\Category::create(['name' => 'Home']);

        // Products
        \App\Models\Product::create([
            'name' => 'Laptop',
            'description' => 'A powerful laptop for work and play.',
            'price' => 1200.00,
            'image' => null,
            'category_id' => $electronics->id,
        ]);
        \App\Models\Product::create([
            'name' => 'Smartphone',
            'description' => 'A modern smartphone with great camera.',
            'price' => 800.00,
            'image' => null,
            'category_id' => $electronics->id,
        ]);
        \App\Models\Product::create([
            'name' => 'Wireless Mouse',
            'description' => 'Ergonomic wireless mouse.',
            'price' => 25.99,
            'image' => null,
            'category_id' => $accessories->id,
        ]);
        \App\Models\Product::create([
            'name' => 'USB-C Cable',
            'description' => 'Durable charging and data cable.',
            'price' => 9.99,
            'image' => null,
            'category_id' => $accessories->id,
        ]);
        \App\Models\Product::create([
            'name' => 'Desk Lamp',
            'description' => 'Light up your workspace.',
            'price' => 45.50,
            'image' => null,
            'category_id' => $home->id,
        ]);

    }
}
