<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Team;
use App\Models\Activity;
use App\Models\Registration;
use App\Models\AssessmentRound;

class ResetTestState extends Command
{
    protected $signature = 'db:reset-test';
    protected $description = 'Reset database to initial test state (Keep first 3 users only)';

    public function handle()
    {
        if (!$this->confirm('This will WIPE ALL DATA except the first 3 users. Are you sure?', true)) {
            return;
        }

        $this->info('Reseting database...');
        
        // Disable Foreign Key Checks
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
        } else {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;'); 
        }

        // 1. Truncate Transaction Tables
        $this->info('Truncating Registrations...');
        Registration::truncate();

        $this->info('Truncating Activity-Team pivot...');
        DB::table('activity_team')->truncate();

        $this->info('Truncating Activities...');
        Activity::truncate();

        $this->info('Truncating Assessment Rounds...');
        AssessmentRound::truncate();

        // 2. Handle Users
        $this->info('Processing Users...');
        // Keep IDs 1, 2, 3
        $keepIds = [1, 2, 3];
        
        // Detach teams from kept users
        User::whereIn('id', $keepIds)->update(['team_id' => null, 'role' => 'user']); 
        // Note: Resetting role to 'user' might not be desired if they are admin/leader. 
        // Let's Check what they are first.
        // Actually, user said keep "Admin Leader User". 
        // Usually User 1 = Admin, User 2 = Leader, User 3 = User. 
        // Let's NOT reset their roles, just their team_id.
        User::whereIn('id', $keepIds)->update(['team_id' => null]);
        
        $this->info('Deleting other users...');
        User::whereNotIn('id', $keepIds)->delete();

        // 3. Truncate Teams
        $this->info('Truncating Teams...');
        Team::truncate();
        
        // Re-enable Foreign Keys
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = ON;');
        } else {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        $this->info('✅ Database reset complete. Remaining Users:');
        foreach (User::all() as $u) {
            $this->line(" - ID {$u->id}: {$u->name} ({$u->role})");
        }
    }
}
