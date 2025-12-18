<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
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
        User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'admin@demo.com',
            'role' => 'admin',
            'password' => bcrypt('password'), 
        ]);

        User::factory()->create([
            'name' => 'Staff Gudang',
            'email' => 'staff@demo.com',
            'role' => 'staff',
            'password' => bcrypt('password'),
        ]);

        $customers = User::factory(10)->create();

        $categories = Category::factory()->createMany([
            ['name' => 'Elektronik', 'slug' => 'elektronik'],
            ['name' => 'Pakaian Pria', 'slug' => 'pakaian-pria'],
            ['name' => 'Pakaian Wanita', 'slug' => 'pakaian-wanita'],
            ['name' => 'Aksesoris', 'slug' => 'aksesoris'],
            ['name' => 'Sepatu', 'slug' => 'sepatu'],
        ]);

        $products = Product::factory(50)->make()->each(function ($product) use ($categories) {
            $product->category_id = $categories->random()->id;
            $product->save();
        });

        Order::factory(30)->make()->each(function ($order) use ($customers, $products) {
            $order->user_id = $customers->random()->id;
            $order->save();
            $totalPrice = 0;
            $randomProducts = $products->random(rand(1, 5));

            foreach ($randomProducts as $product) {
                $qty = rand(1, 3);
                $price = $product->price;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'price' => $price,
                ]);

                $totalPrice += ($price * $qty);
            }

            $order->update(['total_price' => $totalPrice]);
        });
    }
}
