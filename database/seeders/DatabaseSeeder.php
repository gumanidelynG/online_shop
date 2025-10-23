<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Order;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        $suppliers = Supplier::factory(5)->create();
        $products = Product::factory(10)->create();

        Order::factory(20)->create([
            'product_id' => $products->random()->id,
            'supplier_id' => $suppliers->random()->id,
        ]);
    }
}