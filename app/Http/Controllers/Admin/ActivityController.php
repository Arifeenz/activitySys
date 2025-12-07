<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Team;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Carbon\Carbon;

class ActivityController extends Controller
{
    public function index()
    {
        // Eager load teams for display
        $activities = Activity::with('teams')->latest()->paginate(10);
        return view('admin.activities.index', compact('activities'));
    }

    public function create()
    {
        $teams = Team::all();
        $rounds = \App\Models\AssessmentRound::where('end_date', '>=', now())->get(); // Show only future/current rounds? Or all? Let's show all for now or filter.
        if($rounds->isEmpty()) $rounds = \App\Models\AssessmentRound::all();
        
        return view('admin.activities.create', compact('teams', 'rounds'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'location' => 'required|string|max:255',
            'max_participants' => 'nullable|integer|min:1',
            'target_teams' => 'nullable|array',
            'target_teams.*' => 'exists:teams,id',
            'is_mandatory' => 'boolean',
            'assessment_round_id' => 'required|exists:assessment_rounds,id', // Make it required
        ]);

        $startDate = $validated['start_date'];
        $endDate = $validated['end_date'] ?? $startDate;
        
        $startDateTime = Carbon::parse($startDate)->startOfDay();
        $endDateTime = Carbon::parse($endDate)->endOfDay();

        $data = [
            'title' => $validated['title'],
            'description' => $validated['description'],
            'start_time' => $startDateTime,
            'end_time' => $endDateTime,
            'location' => $validated['location'],
            'max_participants' => $validated['max_participants'],
            'is_mandatory' => $request->has('is_mandatory'),
            'assessment_round_id' => $validated['assessment_round_id'],
            'qr_code_secret' => \Illuminate\Support\Str::random(32),
            'status' => 'open',
        ];

        $activity = Activity::create($data);

        if (!empty($request->target_teams)) {
            $activity->teams()->sync($request->target_teams);
        }

        if ($activity->is_mandatory && !empty($request->target_teams)) {
            $this->autoRegisterMembers($activity, $request->target_teams);
        }

        return redirect()->route('admin.activities.index')
                         ->with('success', 'Activity created successfully.');
    }

    public function edit(Activity $activity)
    {
        $teams = Team::all();
        $rounds = \App\Models\AssessmentRound::all();
        $selectedTeams = $activity->teams->pluck('id')->toArray();
        return view('admin.activities.edit', compact('activity', 'teams', 'selectedTeams', 'rounds'));
    }

    public function update(Request $request, Activity $activity)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'location' => 'required|string|max:255',
            'max_participants' => 'nullable|integer|min:1',
            'target_teams' => 'nullable|array',
            'target_teams.*' => 'exists:teams,id',
            'is_mandatory' => 'boolean',
            'assessment_round_id' => 'required|exists:assessment_rounds,id',
        ]);
        
        $startDate = $validated['start_date'];
        $endDate = $validated['end_date'] ?? $startDate;
        
        $startDateTime = Carbon::parse($startDate)->startOfDay();
        $endDateTime = Carbon::parse($endDate)->endOfDay();

        $activity->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'start_time' => $startDateTime,
            'end_time' => $endDateTime,
            'location' => $validated['location'],
            'max_participants' => $validated['max_participants'],
            'is_mandatory' => $request->has('is_mandatory'),
            'assessment_round_id' => $validated['assessment_round_id'],
        ]);

        if (isset($request->target_teams)) {
             $activity->teams()->sync($request->target_teams);
        } else {
             $activity->teams()->detach();
        }
        
        if ($activity->is_mandatory && !empty($request->target_teams)) {
             $this->autoRegisterMembers($activity, $request->target_teams);
        }

        return redirect()->route('admin.activities.index')
                         ->with('success', 'Activity updated successfully.');
    }

    public function destroy(Activity $activity)
    {
        $activity->delete();
        return redirect()->route('admin.activities.index')
                         ->with('success', 'Activity deleted successfully.');
    }
    
    private function autoRegisterMembers(Activity $activity, array $teamIds)
    {
        $users = User::whereIn('team_id', $teamIds)->get(); // Use whereIn for multiple teams
        foreach ($users as $user) {
            Registration::firstOrCreate(
                ['user_id' => $user->id, 'activity_id' => $activity->id],
                ['registration_date' => now(), 'attendance_status' => 'pending']
            );
        }
    }
}
