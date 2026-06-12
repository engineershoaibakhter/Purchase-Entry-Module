<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Item;
use App\Models\Brand;
use Illuminate\Database\Seeder;

class ItemBrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     public function run(): void
    {
        $items = ['Sugar', 'Rice', 'Oil', 'Milk'];
        foreach ($items as $item) {
            Item::firstOrCreate(['name' => $item]);
        }

        $brands = ['ABC', 'XYZ', 'Super', 'Fresh'];
        foreach ($brands as $brand) {
            Brand::firstOrCreate(['name' => $brand]);
        }
    }
}
