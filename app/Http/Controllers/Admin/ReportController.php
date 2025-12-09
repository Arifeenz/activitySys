<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Activity;
use App\Models\AssessmentRound;
use App\Models\User;
use App\Models\Registration;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        $activities = Activity::latest()->get();
        $rounds = AssessmentRound::latest()->get();
        return view('admin.reports.index', compact('activities', 'rounds'));
    }

    public function exportActivity(Request $request)
    {
        $request->validate(['activity_id' => 'required|exists:activities,id']);
        
        $activity = Activity::findOrFail($request->activity_id);
        $registrations = Registration::with(['user.team'])->where('activity_id', $activity->id)->get();

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=activity_export_" . $activity->id . ".csv",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = array('Citizen ID', 'Name', 'Team', 'Role', 'Status', 'Verified By Admin', 'Note');

        $callback = function() use ($registrations, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($registrations as $reg) {
                fputcsv($file, [
                    $reg->user->citizen_id,
                    $reg->user->name,
                    $reg->user->team->name ?? 'N/A',
                    $reg->user->role,
                    $reg->attendance_status,
                    $reg->verified_by_admin ? 'Yes' : 'No',
                    $reg->attendance_note
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportRound(Request $request)
    {
        $request->validate(['assessment_round_id' => 'required|exists:assessment_rounds,id']);
        
        $round = AssessmentRound::findOrFail($request->assessment_round_id);
        
        // Logic to calculate stats per user for this round
        $users = User::with(['team', 'registrations' => function($q) use ($round) {
            $q->whereHas('activity', function($sq) use ($round) {
                $sq->where('assessment_round_id', $round->id);
            });
        }])->get();

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=round_stats_" . $round->id . ".csv",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = array('Citizen ID', 'Name', 'Team', 'Presented Count', 'Sick Leave', 'Personal Leave', 'Absent', 'Total Activities In Round', 'Participation %');

        $callback = function() use ($users, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            
            // Note: This logic loops all users, might be slow for huge datasets but fine for typical use.
            foreach ($users as $user) {
                $regs = $user->registrations; // Already filtered by eager load
                
                $present = $regs->where('attendance_status', 'present')->where('verified_by_admin', true)->count();
                $sick = $regs->where('attendance_status', 'sick_leave')->count();
                $personal = $regs->where('attendance_status', 'personal_leave')->count();
                $absent = $regs->where('attendance_status', 'absent')->count();
                
                // Total filtered activities logic is tricky if user wasn't registered for some.
                // Assuming "Total Activities" means "Activities they were registered for".
                $total = $regs->count();
                
                $percent = $total > 0 ? round(($present / $total) * 100, 2) : 0;

                fputcsv($file, [
                    $user->citizen_id,
                    $user->name,
                    $user->team->name ?? 'N/A',
                    $present,
                    $sick,
                    $personal,
                    $absent,
                    $total,
                    $percent . '%'
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportActivityPdf(Request $request)
    {
        $request->validate(['activity_id' => 'required|exists:activities,id']);
        
        $activity = Activity::findOrFail($request->activity_id);
        $registrations = Registration::with(['user.team'])->where('activity_id', $activity->id)->get();

        $pdf = Pdf::loadView('admin.reports.pdf.activity', compact('activity', 'registrations'));
        
        // Optional: Set paper size
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download("activity_report_{$activity->id}.pdf");
    }

    public function exportRoundPdf(Request $request)
    {
        $request->validate(['assessment_round_id' => 'required|exists:assessment_rounds,id']);
        
        $round = AssessmentRound::findOrFail($request->assessment_round_id);
        $users = User::with(['team', 'registrations' => function($q) use ($round) {
            $q->whereHas('activity', function($sq) use ($round) {
                $sq->where('assessment_round_id', $round->id);
            });
        }])->get();

        $pdf = Pdf::loadView('admin.reports.pdf.round', compact('round', 'users'));
        $pdf->setPaper('a4', 'landscape'); // Landscape for better column fit

        return $pdf->download("round_stats_{$round->id}.pdf");
    }
}
