<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Round Performance Report</title>
    <style>
        @font-face {
            font-family: 'Sarabun';
            font-style: normal;
            font-weight: normal;
            src: url("{{ public_path('fonts/Sarabun-Regular.ttf') }}") format('truetype');
        }
        @font-face {
            font-family: 'Sarabun';
            font-style: normal;
            font-weight: bold;
            src: url("{{ public_path('fonts/Sarabun-Bold.ttf') }}") format('truetype');
        }
        body {
            font-family: "Sarabun", sans-serif;
            font-size: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 5px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        .text-left { text-align: left; }
    </style>
</head>
<body>
    <div style="text-align: center; margin-bottom: 20px;">
        <h2>สรุปผลงานรายบุคคล (Performance Report)</h2>
        <h3>รอบ: {{ $round->round_name }} ({{ $round->start_date->format('d/m/Y') }} - {{ $round->end_date->format('d/m/Y') }})</h3>
    </div>

    @php
        // Group users by team group (A, B) or Other
        $groupedUsers = $users->groupBy(function($user) {
            if (!$user->team) return 'Others';
            
            $group = $user->team->group_name;
            if (!$group) {
                // Fallback to first letter if A or B
                $first = strtoupper(substr($user->team->name, 0, 1));
                if (in_array($first, ['A', 'B'])) {
                    $group = $first;
                } else {
                    $group = 'Others';
                }
            }
            return $group;
        })->sortBy(function($users, $key) {
             return $key; // Sort groups A, B, Others
        });
    @endphp

    @foreach($groupedUsers as $group => $groupUsers)
        <div style="margin-top: 20px; page-break-inside: avoid;">
            <h3 style="background-color: #e5e7eb; padding: 10px; border: 1px solid #000; margin-bottom: 0;">กลุ่ม {{ $group }}</h3>
            <table style="margin-top: 0;">
                <thead>
                    <tr>
                        <th style="width: 15%;">รหัส</th>
                        <th style="width: 25%;">ชื่อ-นามสกุล</th>
                        <th style="width: 10%;">ทีม</th>
                        <th style="width: 8%;">มา (บังคับ)</th>
                        <th style="width: 8%;">ขาด (บังคับ)</th>
                        <th style="width: 8%;">ทั้งหมด (บังคับ)</th>
                        <th style="width: 8%;">มา (สนใจ)</th>
                        <th style="width: 6%;">ป่วย</th>
                        <th style="width: 6%;">กิจ</th>
                        <th style="width: 6%;">%</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($groupUsers as $user)
                        @php
                            $regs = $user->registrations;
                            $mandatoryTotal = 0;
                            $mandatoryPresent = 0;
                            $mandatoryAbsent = 0;
                            $interestedPresent = 0;
                            $sick = 0;
                            $personal = 0;

                            foreach ($regs as $reg) {
                                $activity = $reg->activity;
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
                                        $mandatoryAbsent++;
                                    }
                                } else {
                                    if ($reg->attendance_status === 'present' && $reg->verified_by_admin) {
                                        $interestedPresent++;
                                    }
                                }
                            }
                            $percent = $mandatoryTotal > 0 ? round(($mandatoryPresent / $mandatoryTotal) * 100, 2) : 0;
                        @endphp
                    <tr>
                        <td>{{ $user->citizen_id }}</td>
                        <td class="text-left">{{ $user->name }}</td>
                        <td class="text-left">{{ $user->team->name ?? '-' }}</td>
                        <td>{{ $mandatoryPresent }}</td>
                        <td>{{ $mandatoryAbsent }}</td>
                        <td>{{ $mandatoryTotal }}</td>
                        <td>{{ $interestedPresent }}</td>
                        <td>{{ $sick }}</td>
                        <td>{{ $personal }}</td>
                        <td>{{ $percent }}%</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach
</body>
</html>
