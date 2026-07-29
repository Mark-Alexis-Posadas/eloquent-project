<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create 5 main categories
        $categories = Category::factory()->count(5)->create();

        // 2. Create 30 products distributed across those categories
        $products = Product::factory()->count(30)->make()->each(function ($product) use ($categories) {
            $product->category_id = $categories->random()->id;
            $product->save();
        });

        // 3. Create 10 customers with 2 orders each
        User::factory()->count(10)->create()->each(function ($user) use ($products) {

            // Create 2 orders per user
            Order::factory()->count(2)->create(['user_id' => $user->id])->each(function ($order) use ($products) {

                // Pick 1 to 4 random products for this order
                $selectedProducts = $products->random(rand(1, 4));
                $orderTotal = 0;

                foreach ($selectedProducts as $product) {
                    $quantity = rand(1, 3);
                    $unitPrice = $product->price;

                    // Attach products to the pivot table (order_items)
                    $order->products()->attach($product->id, [
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                    ]);

                    $orderTotal += ($unitPrice * $quantity);
                }

                // Update the order's total amount
                $order->update(['total_amount' => $orderTotal]);
            });
        });
    }
}
