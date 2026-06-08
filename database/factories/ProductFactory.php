<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
{
    return [
        'name' => $this->faker->word(),
        'sku' => strtoupper($this->faker->unique()->bothify('SKU###')),
        'price' => $this->faker->randomFloat(2, 100, 5000),
        'quantity' => $this->faker->numberBetween(1, 500),
        'status' => $this->faker->randomElement([
            'active',
            'inactive'
        ])
    ];
}
}
