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

    <table>
        <thead>
            <tr>
                <th>รหัส</th>
                <th>ชื่อ-นามสกุล</th>
                <th>ทีม</th>
                <th>เข้าร่วม</th>
                <th>ลาป่วย</th>
                <th>ลากิจ</th>
                <th>ขาด</th>
                <th>ทั้งหมด</th>
                <th>% เข้าร่วม</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                @php
                    $regs = $user->registrations;
                    $present = $regs->where('attendance_status', 'present')->where('verified_by_admin', true)->count();
                    $sick = $regs->where('attendance_status', 'sick_leave')->count();
                    $personal = $regs->where('attendance_status', 'personal_leave')->count();
                    $absent = $regs->where('attendance_status', 'absent')->count();
                    $total = $regs->count();
                    $percent = $total > 0 ? round(($present / $total) * 100, 2) : 0;
                @endphp
            <tr>
                <td>{{ $user->citizen_id }}</td>
                <td class="text-left">{{ $user->name }}</td>
                <td class="text-left">{{ $user->team->name ?? '-' }}</td>
                <td>{{ $present }}</td>
                <td>{{ $sick }}</td>
                <td>{{ $personal }}</td>
                <td>{{ $absent }}</td>
                <td>{{ $total }}</td>
                <td>{{ $percent }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
