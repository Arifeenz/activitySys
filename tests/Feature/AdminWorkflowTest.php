<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Activity;
use App\Models\Team;
use App\Models\AssessmentRound;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_activity(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $round = AssessmentRound::create([
             'name' => 'Round 1',
             'start_date' => now(), 
             'end_date' => now()->addMonth(), 
             'min_activity_count' => 5
        ]);

        $response = $this->actingAs($admin)->post('/admin/activities', [
            'title' => 'New Activity',
            'description' => 'Test Description',
            'location' => 'Test Location',
            'start_time' => now()->addDay(),
            'end_time' => now()->addDay()->addHour(),
            'max_participants' => 10,
            'assessment_round_id' => $round->id,
            'status' => 'open',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('admin.activities.index'));
        $this->assertDatabaseHas('activities', ['title' => 'New Activity']);
    }

    public function test_admin_can_verify_attendance_and_complete_activity(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Team::factory()->create(['name' => 'Team A']);
        $user = User::factory()->create(['role' => 'user', 'citizen_id' => 'u1', 'name' => 'User One']);
        
        $round = AssessmentRound::create([
             'name' => 'Round 1',
             'start_date' => now(), 
             'end_date' => now()->addMonth(), 
             'min_activity_count' => 5
        ]);

        $activity = Activity::create([
            'title' => 'Test Activity',
            'start_time' => now(),
            'end_time' => now()->addHour(),
            'status' => 'open',
            'assessment_round_id' => $round->id,
        ]);

        // Register user (simulate)
        $activity->registrations()->create([
            'user_id' => $user->id,
            'attendance_status' => 'pending'
        ]);

        // Admin verifies
        $response = $this->actingAs($admin)->post(route('admin.attendance.store', $activity), [
            'attendance' => [
                $user->id => [
                    'status' => 'present',
                    'note' => 'Good job'
                ]
            ]
        ]);

        $response->assertRedirect();
        
        // Assertions
        $this->assertDatabaseHas('registrations', [
            'user_id' => $user->id,
            'activity_id' => $activity->id,
            'attendance_status' => 'present',
            'verified_by_admin' => true
        ]);

        // Assert Activity Status updated to 'completed'
        $this->assertDatabaseHas('activities', [
            'id' => $activity->id,
            'status' => 'completed'
        ]);
    }
}
