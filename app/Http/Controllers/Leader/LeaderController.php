<?php

namespace App\Http\Controllers\Leader;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaderController extends Controller
{
    public function myTeam()
    {
        // Ensure user is a leader
        $user = Auth::user();
        if ($user->role !== 'leader') {
            abort(403);
        }
        
        // Eager load ledTeam and members
        $user->load('ledTeam.members');
        
        return view('leader.team');
    }

    public function activities()
    {
        $user = Auth::user();
        $teamId = $user->team_id; 

        // Mandatory: Activities targeted at this team AND is_mandatory = true
        $mandatoryActivities = \App\Models\Activity::whereHas('teams', function($q) use ($teamId) {
            $q->where('teams.id', $teamId);
        })->where('is_mandatory', true)->where('status', 'open')->get();

        // General: Activities NOT mandatory OR not targeted specifically (open to all? Logic to be refined)
        // For now: All non-mandatory open activities
        $generalActivities = \App\Models\Activity::where('is_mandatory', false)->where('status', 'open')->get();

        return view('leader.activities', compact('mandatoryActivities', 'generalActivities'));
    }

    public function attendance()
    {
        $user = Auth::user();
        if (!$user->isLeader() || !$user->ledTeam) {
            abort(403, 'Unauthorized access to team management');
        }

        // Get activities that involve this team (Targeted)
        // AND have started (or are open/closed but relevant for checking)
        // Just showing all targeted activities for now
        $teamId = $user->team_id;
        $activities = \App\Models\Activity::whereHas('teams', function($q) use ($teamId) {
            $q->where('teams.id', $teamId);
        })
        ->orderBy('start_time', 'desc')
        ->get();

        return view('leader.attendance.index', compact('activities'));
    }

    public function showAttendance($activityId)
    {
        $user = Auth::user();
        $activity = \App\Models\Activity::findOrFail($activityId);
        
        // Ensure this activity is for this leader's team
        if (!$activity->teams->contains($user->team_id)) {
            abort(403);
        }

        // Get registrations for this activity that belong to this leader's team
        $registrations = \App\Models\Registration::where('activity_id', $activity->id)
            ->whereHas('user', function($q) use ($user) {
                $q->where('team_id', $user->team_id);
            })
            ->with('user')
            ->get();
            
        return view('leader.attendance.show', compact('activity', 'registrations'));
    }

    public function storeAttendance(Request $request, $activityId)
    {
        $user = Auth::user();
        $activity = \App\Models\Activity::findOrFail($activityId);
        
        // Prevent update if activity is already verified by admin (completed)
        if ($activity->status === 'completed') {
            return redirect()->back()->with('error', 'ไม่สามารถบันทึกได้เนื่องจากผู้ดูแลระบบได้ยืนยันการเช็คชื่อไปแล้ว');
        }
        
         // Validation
        $request->validate([
            'attendance' => 'array',
            'attendance.*.status' => 'required|in:present,absent,sick_leave,personal_leave,other',
            'attendance.*.note' => 'nullable|string'
        ]);

        $attendanceData = $request->attendance ?? [];

        foreach ($attendanceData as $userId => $data) {
            // Find registration
            $registration = \App\Models\Registration::where('activity_id', $activityId)
                ->where('user_id', $userId)
                ->first();
            
            if ($registration) {
                $registration->update([
                    'attendance_status' => $data['status'],
                    'attendance_note' => $data['note'] ?? null,
                    'verified_by_leader' => true,
                    // If present, mark checked_in_at? User might have scanned QR. 
                    // Let's just update the status for now.
                ]);
            }
        }

        return redirect()->route('leader.attendance.show', $activityId)->with('success', 'บันทึกการเช็คชื่อเรียบร้อยแล้ว');
    }
}
