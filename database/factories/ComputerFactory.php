<?php

namespace Database\Factories;

use App\Models\Computer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Computer>
 */
class ComputerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'asset_id' => fake()->unique()->bothify('IT-####'),
            'serial_number' => fake()->unique()->bothify('SN########'),
            'manufacturer' => fake()->randomElement(Computer::MANUFACTURERS),
            'model' => fake()->words(3, true),
            'processor' => fake()->optional()->words(3, true),
            'memory' => fake()->optional()->randomElement(['8 GB', '16 GB', '32 GB']),
            'storage' => fake()->optional()->randomElement(['256 GB SSD', '512 GB SSD', '1 TB SSD']),
            'operating_system' => fake()->optional()->randomElement(Computer::OPERATING_SYSTEMS),
            'location' => fake()->randomElement(Computer::LOCATIONS),
            'status' => 'available',
            'user_id' => null,
            'assigned_at' => null,
            'warranty_expires' => fake()->optional()->dateTimeBetween('now', '+5 years'),
        ];
    }
}
