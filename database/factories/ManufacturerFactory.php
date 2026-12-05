<?php

namespace Database\Factories;

use App\Models\Manufacturer;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Manufacturer>
 */
class ManufacturerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = mb_strtoupper(fake()->unique()->company());

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'initials' => mb_substr($name, 0, 2),
        ];
    }
}
