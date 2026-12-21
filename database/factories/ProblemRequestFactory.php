<?php

namespace Database\Factories;

use App\Models\ProblemRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProblemRequest>
 */
class ProblemRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'request_number' => fake()->unique()->numerify('REQ-####'),
            'issue' => fake()->sentence(4),
            'affected_asset' => fake()->bothify('IT-#### · ????????????'),
            'requester' => fake()->name(),
            'category' => fake()->word(),
            'description' => fake()->paragraph(),
            'attachment_path' => null,
            'priority' => 'medium',
            'assigned_to' => fake()->name(),
            'status' => 'open',
            'reported_at' => fake()->dateTimeBetween('-30 days', 'now')->format('Y-m-d'),
        ];
    }
}
