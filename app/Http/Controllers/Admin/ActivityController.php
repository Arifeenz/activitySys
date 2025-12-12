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
    public function index(Request $request)
    {
        $search = $request->get('search');
        $roundId = $request->get('assessment_round_id');
        $month = $request->get('month');

        $query = Activity::with(['teams', 'assessmentRound'])->latest();

        if ($search) {
            $query->where('title', 'like', "%{$search}%");
        }

        if ($roundId) {
            $query->where('assessment_round_id', $roundId);
        }

        if ($month) {
            // month input is usually Y-m
            $query->whereRaw("DATE_FORMAT(start_time, '%Y-%m') = ?", [$month]);
        }

        $activities = $query->paginate(10)->appends($request->all());

        $rounds = \App\Models\AssessmentRound::orderBy('start_date', 'desc')->get();
        // Generate last 12 months for filter list
        $months = [];
        for ($i = 0; $i < 12; $i++) {
            $m = Carbon::today()->startOfMonth()->subMonths($i);
            $months[$m->format('Y-m')] = $m->locale('th')->translatedFormat('F Y');
        }

        return view('admin.activities.index', compact('activities', 'rounds', 'months'));
    }

    public function create()
    {
        $teams = Team::orderBy('name', 'asc')->get();
        $rounds = \App\Models\AssessmentRound::orderBy('start_date', 'desc')->get();
        
        return view('admin.activities.create', compact('teams', 'rounds'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_time' => 'required|date',
            'end_time' => 'nullable|date|after_or_equal:start_time',
            'location' => 'required|string|max:255',
            'target_teams' => 'nullable|array',
            'target_teams.*' => 'exists:teams,id',
            'is_mandatory' => 'boolean',
            'assessment_round_id' => 'required|exists:assessment_rounds,id', 
            'allow_interested' => 'boolean',
        ]);

        $startDateTime = Carbon::parse($validated['start_time']);
        $endDateTime = $validated['end_time'] ? Carbon::parse($validated['end_time']) : $startDateTime->copy()->endOfDay(); // Default to End of Start Day if not set? Or just allow null/same? User said "Select End Time?" -> if no, maybe it's a point-in-time event or same duration. Let's default to start_time + 1 hour or End Of Day?
        // Let's stick to old logic: if null, use start date (which implies start of activity?). 
        // Old logic: `$endDate = $validated['end_date'] ?? $startDate;` then `endOfDay()`.
        // If I disable end time, usually means "This runs until..." ??
        // Let's default to $startDateTime if not provided, or maybe strict same time.
        // Actually, for "Attendance", usually we need an end time to close the window.
        // Let's assume if not specified, it ends at the end of that day.
        
        $data = [
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'start_time' => $startDateTime,
            'end_time' => $endDateTime,
            'location' => $validated['location'],
            'is_mandatory' => $request->has('is_mandatory'),
            'assessment_round_id' => $validated['assessment_round_id'],
            'qr_code_secret' => \Illuminate\Support\Str::random(32),
            'status' => 'open',
            'allow_interested' => $request->has('allow_interested'),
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
        $teams = Team::orderBy('name', 'asc')->get();
        $rounds = \App\Models\AssessmentRound::orderBy('start_date', 'desc')->get();
        $selectedTeams = $activity->teams->pluck('id')->toArray();
        return view('admin.activities.edit', compact('activity', 'teams', 'selectedTeams', 'rounds'));
    }

    public function update(Request $request, Activity $activity)
    {
        \Illuminate\Support\Facades\Log::info('Activity Update Request:', $request->all());
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_time' => 'required|date',
            'end_time' => 'nullable|date|after_or_equal:start_time',
            'location' => 'required|string|max:255',
            'target_teams' => 'nullable|array',
            'target_teams.*' => 'exists:teams,id',
            'is_mandatory' => 'boolean',
            'assessment_round_id' => 'required|exists:assessment_rounds,id',
            'allow_interested' => 'boolean',
        ]);
        
        $startDateTime = Carbon::parse($validated['start_time']);
        $endDateTime = $validated['end_time'] ? Carbon::parse($validated['end_time']) : $startDateTime->copy()->endOfDay();

        $activity->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'start_time' => $startDateTime,
            'end_time' => $endDateTime,
            'location' => $validated['location'],
            'is_mandatory' => $request->has('is_mandatory'),
            'assessment_round_id' => $validated['assessment_round_id'],
            'allow_interested' => $request->has('allow_interested'),
        ]);

        if (isset($request->target_teams)) {
             $activity->teams()->sync($request->target_teams);
        } else {
             $activity->teams()->detach();
        }
        
        if ($activity->is_mandatory) {
             if (!empty($request->target_teams)) {
                 $this->autoRegisterMembers($activity, $request->target_teams);
                 
                 // Cleanup
                 $validUserIds = User::whereIn('team_id', $request->target_teams)->pluck('id');
                 Registration::where('activity_id', $activity->id)
                    ->where('attendance_status', 'pending')
                    ->whereNotIn('user_id', $validUserIds)
                    ->delete();
             } else {
                 Registration::where('activity_id', $activity->id)
                    ->where('attendance_status', 'pending')
                    ->delete();
             }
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
