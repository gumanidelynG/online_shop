<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SupplierFactory extends Factory {
    public function definition(): array {
        return [
            'name' => $this->faker->name(),
            'contact_number' => $this->faker->phoneNumber(),
            'company' => $this->faker->company(),
        ];
    }
}
