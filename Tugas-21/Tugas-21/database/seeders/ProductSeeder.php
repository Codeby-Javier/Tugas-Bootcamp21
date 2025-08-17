<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
    'category_id' => 1,
    'name' => 'Headphone',
    'image' => 'headphone.jpg',
    'price' => 750000,
]);

Product::create([
    'category_id' => 2,
    'name' => 'Kemeja Pria',
    'image' => 'kemeja-pria.jpg',
    'price' => 250000,
]);

Product::create([
    'category_id' => 3,
    'name' => 'Jam Tangan',
    'image' => 'jam-tangan.jpg',
    'price' => 1200000,
]);

Product::create([
    'category_id' => 3,
    'name' => 'Tas Kulit',
    'image' => 'tas-kulit.jpg',
    'price' => 850000,
]);

Product::create([
    'category_id' => 2,
    'name' => 'Sepatu Sneakers',
    'image' => 'sepatu-sneakers.jpg',
    'price' => 950000,
]);

    }
}
