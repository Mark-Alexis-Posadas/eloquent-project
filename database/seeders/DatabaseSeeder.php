<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Categories with slug
        $electronics = Category::create([
            'name' => 'Electronics',
            'slug' => Str::slug('Electronics'),
        ]);

        $clothing = Category::create([
            'name' => 'Clothing',
            'slug' => Str::slug('Clothing'),
        ]);

        // 2. Products with slug
        Product::create([
            'category_id' => $electronics->id,
            'title'       => 'Sample Mechanical Keyboard',
            'slug'        => Str::slug('Sample Mechanical Keyboard'),
            'price'       => 2500,
            'is_active'   => true,
        ]);

        Product::create([
            'category_id' => $clothing->id,
            'title'       => 'Basic Oversized Shirt',
            'slug'        => Str::slug('Basic Oversized Shirt'),
            'price'       => 450,
            'is_active'   => true,
        ]);
    }
}
