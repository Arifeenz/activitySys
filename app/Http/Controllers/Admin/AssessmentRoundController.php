<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssessmentRound;
use Illuminate\Http\Request;

class AssessmentRoundController extends Controller
{
    public function index()
    {
        $rounds = AssessmentRound::orderBy('start_date', 'desc')->get();
        return view('admin.assessment_rounds.index', compact('rounds'));
    }

    public function create()
    {
        return view('admin.assessment_rounds.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'year_be' => 'required|integer|min:2500|max:3000',
            'min_activity_count' => 'required|integer|min:0',
        ]);

        $yearBe = $request->year_be;
        $yearAd = $yearBe - 543;

        // Fiscal Year Logic:
        // FY starts Oct previous AD year.
        // Round 1: 1 Oct (Year-1) - 31 Mar (Year)
        // Round 2: 1 Apr (Year) - 30 Sep (Year)

        $prevYearAd = $yearAd - 1;

        // Round 1
        AssessmentRound::firstOrCreate(
            [
                'name' => "รอบที่ 1/{$yearBe}",
            ],
            [
                'start_date' => "{$prevYearAd}-10-01",
                'end_date' => "{$yearAd}-03-31",
                'min_activity_count' => $request->min_activity_count,
            ]
        );

        // Round 2
        AssessmentRound::firstOrCreate(
            [
                'name' => "รอบที่ 2/{$yearBe}",
            ],
            [
                'start_date' => "{$yearAd}-04-01",
                'end_date' => "{$yearAd}-09-30",
                'min_activity_count' => $request->min_activity_count,
            ]
        );

        return redirect()->route('admin.assessment_rounds.index')
                         ->with('success', "สร้างรอบการประเมินปี {$yearBe} เรียบร้อยแล้ว (2 รอบ)");
    }

    public function edit(AssessmentRound $assessmentRound)
    {
        return view('admin.assessment_rounds.edit', compact('assessmentRound'));
    }

    public function update(Request $request, AssessmentRound $assessmentRound)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'min_activity_count' => 'required|integer|min:0',
        ]);

        $assessmentRound->update($request->all());

        return redirect()->route('admin.assessment_rounds.index')
                         ->with('success', 'Assessment round updated successfully.');
    }

    public function destroy(AssessmentRound $assessmentRound)
    {
        $assessmentRound->delete();
        return redirect()->route('admin.assessment_rounds.index')
                         ->with('success', 'Assessment round deleted successfully.');
    }
}
