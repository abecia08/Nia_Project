<?php

namespace Database\Factories;

use App\Models\Software;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Software>
 */
class SoftwareFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'version' => fake()->numerify('Version ##.##'),
            'publisher' => fake()->company(),
            'category' => fake()->randomElement(Software::CATEGORIES),
            'license_type' => 'Subscription',
            'license_count' => fake()->numberBetween(5, 200),
            'seats_used' => fake()->numberBetween(0, 4),
            'renewal_date' => fake()->dateTimeBetween('now', '+2 years'),
        ];
    }
}
