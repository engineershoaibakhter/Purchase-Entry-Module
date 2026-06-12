<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Item;
use App\Models\Brand;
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
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        // Create regular user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'role' => 'user',
        ]);

        // Create sample items
        Item::create(['name' => 'Sugar']);
        Item::create(['name' => 'Salt']);
        Item::create(['name' => 'Rice']);
        Item::create(['name' => 'Flour']);
        Item::create(['name' => 'Oil']);

        // Create sample brands
        Brand::create(['name' => 'ABC']);
        Brand::create(['name' => 'CBA']);
        Brand::create(['name' => 'Premium']);
        Brand::create(['name' => 'Budget']);
        Brand::create(['name' => 'Elite']);
    }
}

