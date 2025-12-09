<?php

namespace Database\Factories;

use App\Models\Activity;
use App\Models\AssessmentRound;
use Illuminate\Database\Eloquent\Factories\Factory;

class ActivityFactory extends Factory
{
    protected $model = Activity::class;

    public function definition()
    {
        return [
            'title' => $this->faker->sentence,
            'description' => $this->faker->paragraph,
            'start_time' => now(),
            'end_time' => now()->addHours(2),
            'location' => $this->faker->address,
            'max_participants' => 50,
            'is_mandatory' => false,
            'assessment_round_id' => AssessmentRound::factory(),
            'qr_code_secret' => \Illuminate\Support\Str::random(32),
            'status' => 'open',
        ];
    }
}
