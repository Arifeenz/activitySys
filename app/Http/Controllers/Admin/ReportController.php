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
                $status = match($reg->attendance_status) {
                    'present' => 'มา',
                    'absent' => 'ไม่มา',
                    'sick_leave' => 'ลาป่วย',
                    'personal_leave' => 'ลากิจ',
                    'pending' => 'รอตรวจสอบ',
                    default => $reg->attendance_status
                };

                fputcsv($file, [
                    $reg->user->citizen_id,
                    $reg->user->name,
                    $reg->user->team->name ?? 'N/A',
                    $reg->user->role,
                    $status,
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
        $users = User::with(['team', 'registrations.activity.teams', 'registrations' => function($q) use ($round) {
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

        // Updated columns to distinguish Activity Types
        $columns = array(
            'Citizen ID', 'Name', 'Team', 
            'Mandatory Presented', 'Mandatory Absent', 'Mandatory Total', 
            'Interested Presented', 
            'Sick Leave', 'Personal Leave', 
            'Participation %'
        );

        $callback = function() use ($users, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            
            foreach ($users as $user) {
                $regs = $user->registrations;
                
                $mandatoryTotal = 0;
                $mandatoryPresent = 0;
                $mandatoryAbsent = 0; // Absent or Pending
                $interestedPresent = 0;
                
                $sick = 0;
                $personal = 0;

                foreach ($regs as $reg) {
                    // Check if activity is mandatory for this user's team
                    $activity = $reg->activity;
                    // If activity is mandatory AND user's team is in target_teams
                    $isMandatory = $activity->is_mandatory && 
                                   $user->team && 
                                   $activity->teams->contains('id', $user->team->id);

                    if ($isMandatory) {
                        $mandatoryTotal++;
                        if ($reg->attendance_status === 'present' && $reg->verified_by_admin) {
                            $mandatoryPresent++;
                        } elseif ($reg->attendance_status === 'sick_leave') {
                            $sick++;
                        } elseif ($reg->attendance_status === 'personal_leave') {
                            $personal++;
                        } else {
                             // Absent, Pending
                             $mandatoryAbsent++;
                        }
                    } else {
                        // Interested / Manual Join
                        if ($reg->attendance_status === 'present' && $reg->verified_by_admin) {
                            $interestedPresent++;
                        }
                    }
                }
                
                // Score based on Mandatory only
                $percent = $mandatoryTotal > 0 ? round(($mandatoryPresent / $mandatoryTotal) * 100, 2) : 0;

                fputcsv($file, [
                    $user->citizen_id,
                    $user->name,
                    $user->team->name ?? 'N/A',
                    $mandatoryPresent,
                    $mandatoryAbsent,
                    $mandatoryTotal,
                    $interestedPresent,
                    $sick,
                    $personal,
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
        $users = User::join('teams', 'users.team_id', '=', 'teams.id')
            ->with(['team', 'registrations' => function($q) use ($round) {
                $q->whereHas('activity', function($sq) use ($round) {
                    $sq->where('assessment_round_id', $round->id);
                });
            }])
            ->select('users.*') // Avoid column collision
            ->orderBy('teams.name')
            ->get();

        $pdf = Pdf::loadView('admin.reports.pdf.round', compact('round', 'users'));
        $pdf->setPaper('a4', 'landscape'); // Landscape for better column fit

        return $pdf->download("round_stats_{$round->id}.pdf");
    }


    public function summaryByTeamGroup(Request $request)
    {
        $roundId = $request->get('assessment_round_id');
        $rounds = AssessmentRound::orderBy('start_date', 'desc')->get();
        // If not selected, use current or latest
        if (!$roundId) {
            $activeRound = AssessmentRound::whereDate('start_date', '<=', now())
                ->whereDate('end_date', '>=', now())
                ->first();
            $roundId = $activeRound ? $activeRound->id : ($rounds->first()->id ?? null);
        }

        $selectedRound = $rounds->where('id', $roundId)->first();

        // Data logic: group users by Team Group
        // We fetch all users with their stats for this round
        $users = collect();
        if ($selectedRound) {
            $users = User::with(['team', 'registrations.activity.teams', 'registrations' => function($q) use ($selectedRound) {
                $q->whereHas('activity', function($sq) use ($selectedRound) {
                    $sq->where('assessment_round_id', $selectedRound->id);
                });
            }])->get();
        }

        // Group by Team's name matching logic (Same as TeamController)
        $groupedUsers = $users->groupBy(function ($user) {
            if (!$user->team) return 'Other';
            $name = $user->team->name;
            
            if (str_contains($name, 'ผู้บริหาร') || str_contains($name, 'Executive')) return 'Executives';
            if (str_contains($name, 'สนับสนุน') || str_contains($name, 'Support')) return 'Support';
            if (str_contains($name, 'A')) return 'A';
            if (str_contains($name, 'B')) return 'B';
            
            return 'Other';
        });

        // Sort Members within each Group from A1-A8, B1-B7, Executives, Support, Others
        $groupedUsers->transform(function ($users) {
            return $users->sort(function ($a, $b) {
                $teamA = $a->team ? $a->team->name : 'ZZ';
                $teamB = $b->team ? $b->team->name : 'ZZ';

                // Helper to get weight for sorting
                $getWeight = function ($teamName) {
                    // Match A followed by number (e.g. A1, Team A1)
                    if (preg_match('/A(\d+)/i', $teamName, $matches)) return 100 + intval($matches[1]);
                    // Match B followed by number
                    if (preg_match('/B(\d+)/i', $teamName, $matches)) return 200 + intval($matches[1]);
                    
                    if (str_contains($teamName, 'ผู้บริหาร') || str_contains($teamName, 'Executive')) return 300;
                    if (str_contains($teamName, 'สนับสนุน') || str_contains($teamName, 'Support')) return 400;
                    
                    return 900; // Others
                };

                $weightA = $getWeight($teamA);
                $weightB = $getWeight($teamB);

                if ($weightA === $weightB) {
                    return strcmp($teamA, $teamB);
                }
                return $weightA <=> $weightB;
            });
        });

        return view('admin.reports.summary_team_group', compact('rounds', 'selectedRound', 'groupedUsers'));
    }

    public function summaryByWorkGroup(Request $request)
    {
        $roundId = $request->get('assessment_round_id');
        $rounds = AssessmentRound::orderBy('start_date', 'desc')->get();
        // If not selected, use current or latest
        if (!$roundId) {
            $activeRound = AssessmentRound::whereDate('start_date', '<=', now())
                ->whereDate('end_date', '>=', now())
                ->first();
            $roundId = $activeRound ? $activeRound->id : ($rounds->first()->id ?? null);
        }

        $selectedRound = $rounds->where('id', $roundId)->first();

        $users = collect();
        if ($selectedRound) {
            $users = User::with(['team', 'registrations.activity.teams', 'registrations' => function($q) use ($selectedRound) {
                $q->whereHas('activity', function($sq) use ($selectedRound) {
                    $sq->where('assessment_round_id', $selectedRound->id);
                });
            }])->get();
        }

        // Group by user's work_group
        $groupedUsers = $users->groupBy(function ($user) {
            return $user->work_group ?? 'ไม่ระบุ';
        })->sortKeys();

        // Sort Members within each Work Group from A1-A8, B1-B7, Executives, Support, Others
        $groupedUsers->transform(function ($users) {
            return $users->sort(function ($a, $b) {
                $teamA = $a->team ? $a->team->name : 'ZZ';
                $teamB = $b->team ? $b->team->name : 'ZZ';

                // Helper to get weight for sorting
                $getWeight = function ($teamName) {
                    // Check A1-A8
                    if (preg_match('/^A[1-8]$/i', $teamName)) return 100 + intval(substr($teamName, 1));
                    // Check B1-B7
                    if (preg_match('/^B[1-7]$/i', $teamName)) return 200 + intval(substr($teamName, 1));
                    
                    if (str_contains($teamName, 'ผู้บริหาร')) return 300;
                    if (str_contains($teamName, 'สนับสนุน')) return 400;
                    
                    return 900; // Others
                };

                $weightA = $getWeight($teamA);
                $weightB = $getWeight($teamB);

                if ($weightA === $weightB) {
                    return strcmp($teamA, $teamB);
                }
                return $weightA <=> $weightB;
            });
        });

        return view('admin.reports.summary_work_group', compact('rounds', 'selectedRound', 'groupedUsers'));
    }

    public function userHistory(User $user)
    {
        $registrations = $user->registrations()->with('activity.assessmentRound')->latest()->get();
        
        // Group by Round? Or just list all?
        // Let's list all but show Round info
        
        return view('admin.reports.user_history', compact('user', 'registrations'));
    }
}
