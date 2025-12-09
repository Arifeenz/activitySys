<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Activity;

class CalendarTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_calendar_page()
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get(route('calendar.index'));
        $response->assertStatus(200);
        $response->assertSee('ปฏิทินกิจกรรม');
    }

    public function test_calendar_events_api_returns_json()
    {
        $user = User::factory()->create();
        
        // Activity within range
        $activity = Activity::factory()->create([
            'start_time' => now()->startOfMonth()->addDays(5),
            'end_time' => now()->startOfMonth()->addDays(5)->addHours(2),
            'title' => 'Test Event'
        ]);

        // Activity outside range
        Activity::factory()->create([
            'start_time' => now()->subMonth(),
            'end_time' => now()->subMonth()->addHours(2),
        ]);

        $start = now()->startOfMonth()->toIso8601String();
        $end = now()->endOfMonth()->toIso8601String();

        $response = $this->actingAs($user)->getJson(route('calendar.events', ['start' => $start, 'end' => $end]));

        $response->assertStatus(200);
        $response->assertJsonCount(1); // Only 1 event
        $response->assertJsonFragment(['title' => $activity->title . ' (' . $activity->start_time->format('H:i') . ')']);
    }
}
