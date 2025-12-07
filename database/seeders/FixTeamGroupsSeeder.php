<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Team;

class FixTeamGroupsSeeder extends Seeder
{
    public function run(): void
    {
        // Fix Team A
        Team::where('name', 'like', 'Team A%')->update(['group_name' => 'A']);
        Team::where('name', 'like', 'Team B%')->update(['group_name' => 'B']);
        
        // Ensure strictly 'A' and 'B' exist if they were missing or null
        // Create if not exist (sanity check)
        for ($i = 1; $i <= 5; $i++) {
            Team::firstOrCreate(['name' => "Team A{$i}"], ['group_name' => 'A']);
            Team::firstOrCreate(['name' => "Team B{$i}"], ['group_name' => 'B']);
        }
    }
}
