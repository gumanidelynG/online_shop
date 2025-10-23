<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\Product;
use App\Models\Supplier;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        $suppliers = Supplier::all();

        if ($products->count() === 0 || $suppliers->count() === 0) {
            $this->command->info('⚠️ No products or suppliers found. Run ProductSeeder and SupplierSeeder first.');
            return;
        }

        foreach (range(1, 20) as $i) {
            Order::factory()->create([
                'product_id' => $products->random()->id,
                'supplier_id' => $suppliers->random()->id,
            ]);
        }
    }
}