<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory {
    public function definition(): array {
        return [
            'product_id' => Product::factory(),
            'supplier_id' => Supplier::factory(),
            'quantity' => $this->faker->numberBetween(1, 10),
            'order_date' => $this->faker->date(),
        ];
    }
}
