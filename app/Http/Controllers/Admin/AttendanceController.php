<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Activity;
use App\Models\Registration;
use App\Models\Team;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $tab = $request->get('tab', 'all'); // all, pending, leader_submitted, completed

        $query = Activity::withCount('registrations');

        // Search
        if ($search) {
            $query->where('title', 'like', "%{$search}%");
        }

        // Tabs
        if ($tab === 'completed') {
            // Already verified by Admin (At least one? or All? Let's say at least one for now, or use a flag)
            // Logic: Activities where verified_by_admin is present
            $query->whereHas('registrations', function($q) {
                $q->where('verified_by_admin', true);
            });
        } elseif ($tab === 'leader_submitted') {
            // Leader checked (verified_by_leader) BUT Admin hasn't finalized all?
            // Or just "Pending Admin but Leader Checked"
            $query->whereHas('registrations', function($q) {
                 $q->where('verified_by_leader', true)
                   ->where('verified_by_admin', false);
            });
        } elseif ($tab === 'pending') {
             // Not checked by anyone, or at least Admin hasn't checked
             $query->whereDoesntHave('registrations', function($q) {
                 $q->where('verified_by_admin', true);
             });
        }

        // Count registrations (Total Registered) AND present_count (Total Attended)
        $query->withCount([
            'registrations', 
            'registrations as present_count' => function ($q) {
                $q->where('attendance_status', 'present');
            }
        ]);

        $activities = $query->orderBy('start_time', 'desc')->paginate(15);
        
        return view('admin.attendance.index', compact('activities', 'tab', 'search'));
    }

    public function show(Activity $activity, Request $request)
    {
        $query = Registration::where('activity_id', $activity->id)->with(['user.team']);

        // Filter by Team
        if ($request->has('team_id') && $request->team_id != '') {
            $teamId = $request->team_id;
            $query->whereHas('user', function($q) use ($teamId) {
                $q->where('team_id', $teamId);
            });
        }

        $registrations = $query->get()->sortBy('user.team.name'); // Group by team visually
        $teams = Team::all();

        return view('admin.attendance.show', compact('activity', 'registrations', 'teams'));
    }

    public function store(Request $request, Activity $activity)
    {
        $attendanceData = $request->attendance ?? [];

        foreach ($attendanceData as $userId => $data) {
            $registration = Registration::where('activity_id', $activity->id)
                ->where('user_id', $userId)
                ->first();

            if ($registration) {
                // Admin override status
                $status = $data['status'];
                $note = $data['note'] ?? null;
                
                $registration->update([
                    'attendance_status' => $status,
                    'attendance_note' => $note,
                    'verified_by_admin' => true, // Admin action always verifies
                    'verified_by_leader' => true, // Implicitly overrides leader
                ]);
            }
        }



        // Auto-update activity status to 'completed' if admin checks attendance
        // Logic: If this method is called, it means Admin verified.
        // We can safely assume the intent is to finalize (since button says "Final Verify").
        // Optionally, check if all are verified? For now, user request implies direct change.
        if ($activity->status !== 'completed') {
            $activity->update(['status' => 'completed']);
        }

        return redirect()->back()->with('success', 'บันทึกและยืนยันการเช็คชื่อเรียบร้อยแล้ว (สถานะกิจกรรม: Completed)');
    }
}
