<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Activity Report</title>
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
            line-height: 1.2;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 5px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>รายชื่อผู้เข้าร่วมกิจกรรม (Activity Report)</h2>
        <h3>{{ $activity->title }}</h3>
        <p>วันที่: {{ $activity->start_time->format('d/m/Y H:i') }} - สถานที่: {{ $activity->location }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>รหัส</th>
                <th>ชื่อ-นามสกุล</th>
                <th>ทีม</th>
                <th>สถานะ</th>
                <th>ยืนยันโดย</th>
                <th>หมายเหตุ</th>
            </tr>
        </thead>
        <tbody>
            @foreach($registrations as $index => $reg)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $reg->user->citizen_id }}</td>
                <td>{{ $reg->user->name }}</td>
                <td>{{ $reg->user->team->name ?? '-' }}</td>
                <td>
                    @switch($reg->attendance_status)
                        @case('present') มา @break
                        @case('absent') ไม่มา @break
                        @case('sick_leave') ลาป่วย @break
                        @case('personal_leave') ลากิจ @break
                        @case('pending') รอตรวจสอบ @break
                        @default {{ $reg->attendance_status }}
                    @endswitch
                </td>
                <td>{{ $reg->verified_by_admin ? 'Admin' : '-' }}</td>
                <td>{{ $reg->attendance_note }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
