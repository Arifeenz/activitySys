<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Activity;
use App\Models\Team;
use App\Models\AssessmentRound;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MockDataSeeder extends Seeder
{
    public function run()
    {
        // 1. Ensure we have teams
        $teams = Team::all();
        if ($teams->isEmpty()) {
            $this->call(FixTeamGroupsSeeder::class);
            $teams = Team::all();
        }

        // 2. Create 20 Users
        echo "Creating 20 Users...\n";
        $thaiNames = [
            'สมชาย ใจดี', 'สมหญิง รักดี', 'วิชัย เก่งกล้า', 'มานี มีตา', 'ปิติ ใจสู้',
            'ชูใจ ใฝ่เรียน', 'วีระ รักชาติ', 'ดวงใจ งดงาม', 'สุดา พาเพลิน', 'ปัญญา เรืองรอง',
            'อาทิตย์ สดใส', 'จันทร์ เจ้าขา', 'อังคาร กล้าหาญ', 'พุธ สบายดี', 'พฤหัส มั่นคง',
            'ศุกร์ สุขสันต์', 'เสาร์ สนุกสนาน', 'อำนวย อวยพร', 'บุญเพ็ง เมตตา', 'กานดา น่ารัก'
        ];

        foreach ($thaiNames as $index => $name) {
            $citizenId = '1' . str_pad($index, 11, '0', STR_PAD_LEFT) . '9'; // Fake ID 13 digits
            
            User::firstOrCreate(
                ['citizen_id' => $citizenId],
                [
                    'name' => $name,
                    'password' => Hash::make('123456'), // Default password
                    'role' => 'user',
                    'team_id' => $teams->random()->id,
                    'position' => 'เจ้าหน้าที่',
                    'work_group' => 'บริหารทั่วไป',
                    'religion' => 'พุทธ',
                ]
            );
        }

        // 3. Ensure Assessment Round exists for 2569 (Current)
        // Check for round covering today
        $today = Carbon::now(); // Dec 6, 2025 -> FY2569
        
        $currentRound = AssessmentRound::whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->first();

        if (!$currentRound) {
            // Create FY2569 Round 1 if missing
            $yearBe = 2569;
            $start = Carbon::create(2025, 10, 1);
            $end = Carbon::create(2026, 3, 31);
            
            $currentRound = AssessmentRound::create([
                'name' => "รอบที่ 1/{$yearBe}",
                'start_date' => $start,
                'end_date' => $end,
                'min_activity_count' => 10
            ]);
            echo "Created Default Round 1/2569\n";
        }

        // 4. Create 10 Activities
        echo "Creating 10 Activities...\n";
        $activityTitles = [
            'อบรมการใช้งานระบบสารสนเทศ', 'กิจกรรม 5ส ประจำเดือน', 'จิตอาสาพัฒนาชุมชน',
            'อบรมความปลอดภัยในการทำงาน', 'ประชุมประจำเดือนธันวาคม', 'กิจกรรม Big Cleaning Day',
            'อบรมภาษาอังกฤษเพื่อการสื่อสาร', 'กิจกรรมปลูกป่าชายเลน', 'สัมมนาวิชาการประจำปี',
            'กิจกรรมบริจาคโลหิต'
        ];

        foreach ($activityTitles as $index => $title) {
            $isPast = $index < 4; // 4 Past activities
            $isMandatory = $index % 3 == 0; // Some mandatory
            
            $date = $isPast 
                ? Carbon::now()->subDays(rand(1, 30)) // Past
                : Carbon::now()->addDays(rand(1, 30)); // Future
            
            $status = $isPast ? 'closed' : 'open';

            $activity = Activity::create([
                'title' => $title,
                'description' => "รายละเอียดกิจกรรม {$title} ทดสอบระบบ",
                'start_time' => $date->copy()->setHour(9)->setMinute(0),
                'end_time' => $date->copy()->setHour(12)->setMinute(0),
                'location' => 'ห้องประชุม 1 อาคารอำนวยการ',
                'max_participants' => 50,
                'status' => $status,
                'is_mandatory' => $isMandatory,
                'target_team_id' => $isMandatory ? $teams->random()->id : null, // Target specific team if mandatory
                'assessment_round_id' => $currentRound->id,
            ]);

            // Sync teams if targeted (via Pivot now, previously target_team_id was direct, but we updated to pivot)
            // Wait, we used `target_team_id` in migration, but also created `activity_team` pivot?
            // Let's check Activity Model logic.
            // If the code uses Pivot, we should attach.
            
            if ($isMandatory && $activity->target_team_id) {
                // Also attach to pivot for consistency if we updated logic
                $activity->teams()->attach($activity->target_team_id);
                
                // Auto Register Logic (simulate what Controller does)
                $teamUsers = User::where('team_id', $activity->target_team_id)->get();
                foreach($teamUsers as $u) {
                    \App\Models\Registration::firstOrCreate([
                        'user_id' => $u->id,
                        'activity_id' => $activity->id
                    ], [
                        'attendance_status' => 'pending'
                    ]);
                }
            }
        }
        
        echo "Mock Data Generated Successfully!\n";
    }
}
