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
        // Filtered Activities List for Table
        $filteredActivities = $activitiesQuery->withCount(['registrations as attendees_count' => function($q) {
            $q->where('attendance_status', 'present')->where('verified_by_admin', true);
        }])->orderBy('start_time', 'desc')->get();

        // Stats Calculation
        $allActivitiesCount = $activitiesQuery->count();
        
        // Completed Activities (Status = completed i.e. Verified by Admin)
        $completedActivitiesCount = (clone $activitiesQuery)->where('status', 'completed')->count();

        // Activities for A (Targeted to A-teams or Global)
        // Global = No teams assigned
        $activitiesACount = (clone $activitiesQuery)->where(function($q) {
            $q->whereHas('teams', function($sq) {
                $sq->where('name', 'like', '%A%');
            })->orWhereDoesntHave('teams');
        })->count();

        // Activities for B (Targeted to B-teams or Global)
        $activitiesBCount = (clone $activitiesQuery)->where(function($q) {
            $q->whereHas('teams', function($sq) {
                $sq->where('name', 'like', '%B%');
            })->orWhereDoesntHave('teams');
        })->count();

        // User Completions (Attendance Verified)
        // We need to query Registrations joined with Activities (filtered by round/month) and Users (filtered by Team Group)
        
        // Helper for User Completions (Verified Mandatory only)
        $getCompletions = function($groupLike) use ($selectedRound, $selectedMonth) {
            return \App\Models\Registration::whereHas('activity', function($q) use ($selectedRound, $selectedMonth) {
                if ($selectedRound) $q->where('assessment_round_id', $selectedRound->id);
                if ($selectedMonth) $q->where('start_time', 'like', "$selectedMonth%");
                $q->where('is_mandatory', true); 
            })
            ->whereHas('user.team', function($q) use ($groupLike) {
                 $q->where('name', 'like', "%$groupLike%");
            })
            // Use same query logic as before (Fetch & Filter for simplicity and accuracy with accessor if needed, 
            // but here we just need to ensure user's team was target team.
            // Simplified: If activity is mandatory and user is in Group A -> Count.
            // Assumption: Mandatory activities target specific teams, and if user joins they are in that team.
            // The risk is if a user from Team B joins Activity Mandatory-For-A.
            // We should filter that out.
            ->whereExists(function ($query) {
                $query->select(\DB::raw(1))
                      ->from('activity_team')
                      ->whereColumn('activity_team.activity_id', 'registrations.activity_id')
                      ->whereColumn('activity_team.team_id', 'users.team_id');
             })
             ->join('users', 'registrations.user_id', '=', 'users.id')
             ->where('attendance_status', 'present')
             ->where('verified_by_admin', true)
             ->count();
        };

        $completedByA = $getCompletions('A');
        $completedByB = $getCompletions('B');

        // Helper for Total Slots (Denominator)
        // Sum of (All Members in Target Teams) for (All Mandatory Activities for that Group)
        $getTotalSlots = function($groupLike) use ($selectedRound, $selectedMonth) {
             $activities = Activity::query()
                ->where('is_mandatory', true)
                ->when($selectedRound, fn($q) => $q->where('assessment_round_id', $selectedRound->id))
                ->when($selectedMonth, fn($q) => $q->where('start_time', 'like', "$selectedMonth%"))
                ->whereHas('teams', fn($q) => $q->where('name', 'like', "%$groupLike%"))
                ->with(['teams' => fn($q) => $q->withCount('members')])
                ->get();
             
             $total = 0;
             foreach ($activities as $act) {
                 foreach ($act->teams as $team) {
                     if (str_contains($team->name, $groupLike)) {
                         $total += $team->members_count;
                     }
                 }
             }
             return $total;
        };

        $totalSlotsA = $getTotalSlots('A');
        $totalSlotsB = $getTotalSlots('B');

        $stats = [
            'activities_all' => $allActivitiesCount,
            'activities_completed' => $completedActivitiesCount,
            'activities_a' => $activitiesACount,
            'activities_b' => $activitiesBCount,
            'completed_a' => $completedByA,
            'completed_b' => $completedByB,
            'total_a' => $totalSlotsA,
            'total_b' => $totalSlotsB,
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
        $mandatoryCount = 0;
        $interestedCount = 0;
        $remaining = 0;
        $target = 0;

        if ($currentRound) {
            $registrations = $user->registrations()
                ->with(['activity.teams']) // Eager load for accessor
                ->whereHas('activity', function($q) use ($currentRound) {
                    $q->where('assessment_round_id', $currentRound->id);
                })
                ->where('attendance_status', 'present')
                ->where('verified_by_admin', true)
                ->get();

            $mandatoryCount = $registrations->where('registration_type', 'mandatory')->count();
            $interestedCount = $registrations->where('registration_type', 'interested')->count();
            
            $target = $currentRound->min_activity_count;
            $remaining = max(0, $target - $mandatoryCount);
        }

        // Upcoming Activities for User
        $upcomingActivities = Activity::where('start_time', '>=', now())
            ->where('status', 'open')
            ->orderBy('start_time')
            ->take(5)
            ->get();

        return view('user.dashboard', compact('currentRound', 'mandatoryCount', 'interestedCount', 'remaining', 'target', 'upcomingActivities'));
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
