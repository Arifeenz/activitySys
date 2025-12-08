<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AssessmentRound>
 */
class AssessmentRoundFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Round ' . fake()->word,
            'start_date' => now()->subDay(),
            'end_date' => now()->addDays(30),
            'min_activity_count' => 5,
        ];
    }
}
