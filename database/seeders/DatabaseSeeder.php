<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Team;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 0. Cleanup (Optional: Be careful if running in prod, but for dev this is what user wants)
        // Disable foreign key checks to allow truncation
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        User::truncate();
        Team::truncate();
        \App\Models\Activity::truncate();
        \App\Models\Registration::truncate();
        \App\Models\AssessmentRound::truncate();
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Create a Default Admin
        User::create([
            'citizen_id' => 'admin',
            'name' => 'System Admin',
            'password' => Hash::make('password'),
            'position' => 'Administrator',
            'role' => 'admin',
        ]);
        
        // 2. Create Teams A1-A5, B1-B5
        $groups = ['A', 'B'];
        foreach ($groups as $group) {
            for ($i = 1; $i <= 5; $i++) {
                Team::create([
                    'name' => "Team {$group}{$i}",
                    'group_name' => $group
                ]);
            }
        }
        
        // 3. Create a Leader (Assign to Team A1)
        $teamA1 = Team::where('name', 'Team A1')->first();
        if ($teamA1) {
            $leader = User::create([
                'citizen_id' => 'leader1',
                'name' => 'Mr. Leader A',
                'password' => Hash::make('123456'),
                'team_id' => $teamA1->id,
                'role' => 'leader',
            ]);
            $teamA1->update(['leader_id' => $leader->id]);
        }

        // 4. Create a User (Assign to Team A1)
        User::create([
            'citizen_id' => 'user1',
            'name' => 'Somchai User',
            'password' => Hash::make('123456'),
            'team_id' => $teamA1 ? $teamA1->id : null,
            'role' => 'user',
        ]);

        // 5. Create an Assessment Round (for testing)
        \App\Models\AssessmentRound::create([
            'name' => 'รอบประเมินที่ 1/2568',
            'start_date' => now()->startOfMonth(),
            'end_date' => now()->addMonths(6),
            'min_activity_count' => 10,
        ]);
    }
}
