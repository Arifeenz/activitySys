<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Team;
use App\Models\Activity;
use App\Models\Registration;

class CheckDuplicates extends Command
{
    protected $signature = 'check:duplicates';
    protected $description = 'Check for duplicate data in critical tables';

    public function handle()
    {
        $this->info('Starting Duplicate Data Check...');

        // 1. Users (Citizen ID)
        $this->checkField(User::class, 'citizen_id', 'Users with duplicate Citizen IDs');
        // 1b. Users (Name) - Warning only
        $this->checkField(User::class, 'name', 'Users with duplicate Names');

        // 2. Teams (Name)
        $this->checkField(Team::class, 'name', 'Teams with duplicate Names');

        // 3. Activities (Title + Start Time)
        $this->info('Checking Activities (Title + Start Time)...');
        $duplicateActivities = Activity::select('title', 'start_time', DB::raw('count(*) as total'))
            ->groupBy('title', 'start_time')
            ->having('total', '>', 1)
            ->get();

        if ($duplicateActivities->isEmpty()) {
            $this->info('✅ No duplicate Activities found.');
        } else {
            $this->error('❌ Duplicate Activities found:');
            foreach ($duplicateActivities as $item) {
                $this->line("  - {$item->title} at {$item->start_time} (Count: {$item->total})");
            }
        }

        // 4. Registrations (User + Activity)
        $this->info('Checking Registrations (User + Activity)...');
        $duplicateRegs = Registration::select('user_id', 'activity_id', DB::raw('count(*) as total'))
            ->groupBy('user_id', 'activity_id')
            ->having('total', '>', 1)
            ->get();

        if ($duplicateRegs->isEmpty()) {
            $this->info('✅ No duplicate Registrations found.');
        } else {
            $this->error('❌ Duplicate Registrations found:');
            foreach ($duplicateRegs as $item) {
                $this->line("  - User ID {$item->user_id} in Activity ID {$item->activity_id} (Count: {$item->total})");
            }
        }
        
        $this->info('Check Complete.');
    }

    private function checkField($model, $field, $label)
    {
        $this->info("Checking $label...");
        $duplicates = $model::select($field, DB::raw('count(*) as total'))
            ->groupBy($field)
            ->having('total', '>', 1)
            ->get();

        if ($duplicates->isEmpty()) {
            $this->info("✅ No duplicates found for $field.");
        } else {
            $this->error("❌ Duplicates found for $field:");
            foreach ($duplicates as $item) {
                $this->line("  - {$item->$field} (Count: {$item->total})");
            }
        }
    }
}
