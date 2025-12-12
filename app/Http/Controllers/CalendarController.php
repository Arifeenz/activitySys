<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;

class CalendarController extends Controller
{
    public function index()
    {
        return view('calendar.index');
    }

    public function events(Request $request)
    {
        // FullCalendar passes 'start' and 'end' parameters (ISO8601 strings)
        $start = $request->get('start');
        $end = $request->get('end');

        $activities = Activity::whereBetween('start_time', [$start, $end])
            ->orWhereBetween('end_time', [$start, $end])
            ->get();

        $events = $activities->map(function ($activity) {
            $color = '#3b82f6'; // Blue default
            if ($activity->status === 'completed') $color = '#9ca3af'; // Gray
            if ($activity->status === 'cancelled') $color = '#ef4444'; // Red
            if ($activity->start_time->gt(now()) && $activity->status === 'open') $color = '#10b981'; // Green for upcoming

            return [
                'id' => $activity->id,
                'title' => $activity->title . ' (' . $activity->start_time->format('H:i') . ')',
                'start' => $activity->start_time->format('Y-m-d\TH:i:s'),
                'end' => $activity->end_time->format('Y-m-d\TH:i:s'),
                'backgroundColor' => $color,
                'borderColor' => $color,
                // 'url' => route('activities.show', $activity->id) // If we have a public show page
            ];
        });

        return response()->json($events);
    }
}
