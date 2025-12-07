<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AssessmentRound;
use Carbon\Carbon;

class DefaultRoundSeeder extends Seeder
{
    public function run(): void
    {
        // Check if any exists
        if (AssessmentRound::count() == 0) {
            AssessmentRound::create([
                'name' => 'รอบที่ 1/2568',
                'start_date' => Carbon::now()->startOfYear(),
                'end_date' => Carbon::now()->endOfYear(),
                'min_activity_count' => 10
            ]);
        }
    }
}
