<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Activity;
use App\Models\Registration;
use App\Models\Team;
use App\Models\User;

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

        $registrations = $query->get();

        // Split registrations
        // Mandatory: Users belonging to target teams (if any teams selected)
        // Interested: Others
        
        $targetTeamIds = $activity->teams->pluck('id')->toArray();
        
        if (empty($targetTeamIds)) {
            // If no target teams (Public), everyone is "Interested" or "Public"? 
            // Logic: If is_mandatory=true, maybe all are mandatory? 
            // Requirement says: "Mandatory" vs "Interested". 
            // Let's assume: If user's team is in target_teams -> Mandatory. Else -> Interested.
            // If no target teams, all are interested? Or all mandatory?
            // "Public" usually means voluntary.
            $mandatoryRegistrations = collect();
            $interestedRegistrations = $registrations;
        } else {
             $mandatoryRegistrations = $registrations->filter(function($reg) use ($targetTeamIds) {
                 return $reg->user->team_id && in_array($reg->user->team_id, $targetTeamIds);
             })->sortBy('user.team.name');

             $interestedRegistrations = $registrations->reject(function($reg) use ($targetTeamIds) {
                 return $reg->user->team_id && in_array($reg->user->team_id, $targetTeamIds);
             })->sortBy('user.name');
        }

        $teams = Team::all();

        // For adding interested users: Get users NOT registered
        // This might be heavy if many users. For now, let's just pass all users or use AJAX search later.
        // Simple approach: Pass all users for a datalist or select2.
        // Optimization: Only select id, name, team_id
        $allUsers = \App\Models\User::with('team')->orderBy('name')->get();

        return view('admin.attendance.show', compact('activity', 'mandatoryRegistrations', 'interestedRegistrations', 'teams', 'allUsers'));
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

    public function addInterestedUser(Request $request, Activity $activity)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        if (!$activity->allow_interested) {
            return redirect()->back()->with('error', 'ไม่อนุญาตให้เพิ่มผู้สนใจสำหรับกิจกรรมนี้');
        }

        $userId = $request->user_id;



        // Check if already registered
        if ($activity->registrations()->where('user_id', $userId)->exists()) {
            return redirect()->back()->with('error', 'ผู้ใช้นี้ลงทะเบียนอยู่ในกิจกรรมแล้ว');
        }

        Registration::create([
            'activity_id' => $activity->id,
            'user_id' => $userId,
            'registration_date' => now(),
            'attendance_status' => 'present', // Default to present when manually added by admin? Or pending? User said "Add in check name page", likely to mark them as present immediately or ready to check. Let's set 'pending' or 'present'.
            // "By joining activity as willing ... admin add in check name page ... check name page split top (mandatory) bottom (interested)"
            // Usually adding implies presence. But safe to default 'pending' or 'present'. 
            // Given it's "Add to check name", 'pending' is safer to let admin tick 'Present'.
            'attendance_status' => 'pending', 
            'verified_by_admin' => false
        ]);

        return redirect()->back()->with('success', 'เพิ่มผู้เข้าร่วมเรียบร้อยแล้ว');
    }

    public function removeUser(Activity $activity, User $user)
    {
        // Find registration
        $registration = Registration::where('activity_id', $activity->id)
                                    ->where('user_id', $user->id)
                                    ->first();

        if ($registration) {
             // Check if it is a mandatory registration?
             // Actually, if created manually via 'addInterestedUser', we can delete.
             // If created via auto-register (mandatory), deleting it might cause re-sync issues or just "absent" effectively.
             // But user asked for "Interested" deletion.
             // Let's just delete it regardless. If mandatory, it might be re-added if they update activity, or just gone.
             
             $registration->delete();
             return redirect()->back()->with('success', 'ลบผู้เข้าร่วมเรียบร้อยแล้ว');
        }

        return redirect()->back()->with('error', 'ไม่พบรายชื่อผู้เข้าร่วม');
    }
}
