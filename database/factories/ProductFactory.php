<?php

namespace Database\Factories;

use App\Enums\StockLevel;
use App\Models\Manufacturer;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = mb_strtoupper(fake()->unique()->words(3, true));

        return [
            'manufacturer_id' => Manufacturer::factory(),
            'code' => (string) fake()->unique()->numberBetween(100, 99999),
            'name' => $name,
            'slug' => Str::slug($name),
            'unit' => fake()->randomElement(['BOX', 'BOTOL', 'TUBE', 'PCS']),
            'stock' => fake()->numberBetween(StockLevel::LOW_THRESHOLD + 1, 500),
            'is_non_dot' => false,
        ];
    }

    public function lowStock(): static
    {
        return $this->state(fn (): array => ['stock' => fake()->numberBetween(1, StockLevel::LOW_THRESHOLD)]);
    }

    public function outOfStock(): static
    {
        return $this->state(fn (): array => ['stock' => 0]);
    }
}
