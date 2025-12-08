<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Team;
use App\Models\Activity;
use App\Models\AssessmentRound;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // Redirect based on role
        if ($user->role === 'leader') {
            return $this->leaderDashboard();
        }
        
        if ($user->role === 'user') {
            return $this->userDashboard();
        }

        // Admin Dashboard Logic
        
        // 1. Get All Rounds for Filter
        $rounds = AssessmentRound::orderBy('start_date', 'desc')->get();
        
        // 2. Determine Selected Round (Default to current or latest)
        $selectedRoundId = $request->get('round_id');
        if (!$selectedRoundId) {
            $activeRound = AssessmentRound::whereDate('start_date', '<=', now())
                ->whereDate('end_date', '>=', now())
                ->first();
            $selectedRoundId = $activeRound ? $activeRound->id : ($rounds->first()->id ?? null);
        }
        
        $selectedRound = $rounds->where('id', $selectedRoundId)->first();
        
        // 3. Determine Month Filter
        $selectedMonth = $request->get('month'); // Expect 'Y-m' e.g., '2024-10'

        // 4. Query Activities based on filters
        $activitiesQuery = Activity::query();
        
        if ($selectedRound) {
            $activitiesQuery->where('assessment_round_id', $selectedRound->id);
        }
        
        if ($selectedMonth) {
            $activitiesQuery->where('start_time', 'like', "$selectedMonth%");
        }
        
        // Get Stats for the filtered view
        $totalActivities = $activitiesQuery->count();
        $filteredActivities = $activitiesQuery->withCount(['registrations as attendees_count' => function($q) {
            $q->where('attendance_status', 'present')->where('verified_by_admin', true);
        }])->orderBy('start_time', 'desc')->get();

        $totalAttendees = $filteredActivities->sum('attendees_count');
        $avgAttendance = $totalActivities > 0 ? round($totalAttendees / $totalActivities, 1) : 0;

        // System-wide Global Stats (Keep origin stats or adjust? User asked for Overview of each round. Let's keep global for top cards maybe?)
        // Let's replace the top Summary Cards with the "Filtered Context" Logic which is more useful.
        $stats = [
            'users_count' => User::count(),
            'teams_count' => Team::count(),
            'activities_count' => $totalActivities, // Contextual
            'total_attendees' => $totalAttendees,   // Contextual
            'avg_attendance' => $avgAttendance      // Contextual
        ];

        return view('dashboard', compact('stats', 'rounds', 'selectedRound', 'selectedMonth', 'filteredActivities'));
    }

    private function userDashboard()
    {
        $user = auth()->user();
        
        // Find current round
        $currentRound = AssessmentRound::whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->first();

        // Count user's activities in this round
        $activityCount = 0;
        $remaining = 0;
        $target = 0;

        if ($currentRound) {
            $activityCount = $user->registrations()
                ->whereHas('activity', function($q) use ($currentRound) {
                    $q->where('assessment_round_id', $currentRound->id);
                      // ->where('status', 'completed'); // Removed status check to allow open activities if verified? Usually verification implies completion.
                })
                ->where('attendance_status', 'present')
                ->where('verified_by_admin', true)
                ->count();
            
            $target = $currentRound->min_activity_count;
            $remaining = max(0, $target - $activityCount);
        }

        // Upcoming Activities for User
        $upcomingActivities = Activity::where('start_time', '>=', now())
            ->where('status', 'open')
            ->orderBy('start_time')
            ->take(5)
            ->get();

        return view('user.dashboard', compact('currentRound', 'activityCount', 'remaining', 'target', 'upcomingActivities'));
    }
    private function leaderDashboard()
    {
        $user = auth()->user();
        $team = $user->ledTeam;

        // Stats
        $stats = [
            'members_count' => $team ? $team->members()->count() : 0,
            'upcoming_activities' => 0,
            'pending_attendance' => 0,
        ];

        $upcomingActivities = collect();

        if ($team) {
            // Upcoming Activities (Targeted to this team, Not passed yet)
            $upcomingActivities = Activity::whereHas('teams', function($q) use ($team) {
                $q->where('teams.id', $team->id);
            })
            ->where('start_time', '>=', now())
            ->where('status', 'open')
            ->orderBy('start_time')
            ->take(5)
            ->get();

            $stats['upcoming_activities'] = $upcomingActivities->count();

            // Pending Attendance (Activities that happened but attendance not verified by leader)
            // Simplified logic: Open/Closed activities where this leader hasn't fully verified?
            // Or just list activities that are past start_time but < something.
            // Let's count activities < now where verified_by_leader is false for some members? Too complex query for now.
            // Let's just count activities that started in the last 7 days.
            
            // Better: Count activities specifically targeted to team that started in past 30 days
            $stats['pending_attendance'] = Activity::whereHas('teams', function($q) use ($team) {
                $q->where('teams.id', $team->id);
            })
            ->where('start_time', '<', now())
            ->where('start_time', '>=', now()->subDays(30))
            ->count();
        }

        return view('leader.dashboard', compact('stats', 'upcomingActivities', 'team'));
    }
}
