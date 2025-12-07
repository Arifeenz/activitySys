<x-app-layout>
    <style>
        .status-cell input[type="radio"] { display: none; }
        .status-cell label {
            cursor: pointer; padding: 0.5rem; display: block; text-align: center; border-radius: 4px; transition: all 0.2s; font-size: 0.875rem; border: 1px solid transparent;
        }
        /* Present */
        .status-cell input:checked + label.status-present { background-color: #dcfce7; color: #166534; border-color: #166534; font-weight: bold; }
        .status-cell label.status-present:hover { background-color: #f0fdf4; border-color: #bbf7d0; }
        /* Sick */
        .status-cell input:checked + label.status-sick { background-color: #dbeafe; color: #1e40af; border-color: #1e40af; font-weight: bold; }
        .status-cell label.status-sick:hover { background-color: #eff6ff; border-color: #bfdbfe; }
        /* Personal */
        .status-cell input:checked + label.status-personal { background-color: #fef9c3; color: #854d0e; border-color: #854d0e; font-weight: bold; }
        .status-cell label.status-personal:hover { background-color: #fefce8; border-color: #fde047; }
        /* Absent */
        .status-cell input:checked + label.status-absent { background-color: #fee2e2; color: #991b1b; border-color: #991b1b; font-weight: bold; }
        
        .status-cell label { background-color: #f9fafb; color: #6b7280; border: 1px solid #e5e7eb; }
    </style>

    <div class="py-12">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h2 class="text-2xl font-bold">Admin Verification: {{ $activity->title }}</h2>
                            <p class="text-gray-500 text-sm mt-1">วันที่: {{ $activity->start_time->format('d/m/Y') }}</p>
                        </div>
                        <a href="{{ route('admin.attendance.index') }}" class="text-gray-500 hover:text-gray-700">← ย้อนกลับ</a>
                    </div>
                    
                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Filter by Team -->
                    <form method="GET" class="mb-6 flex gap-2 items-center bg-gray-50 p-3 rounded">
                        <label class="text-sm font-medium text-gray-700">กรองตามทีม:</label>
                        <select name="team_id" onchange="this.form.submit()" class="text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">ทั้งหมด</option>
                            @foreach($teams as $team)
                                <option value="{{ $team->id }}" {{ request('team_id') == $team->id ? 'selected' : '' }}>{{ $team->name }}</option>
                            @endforeach
                        </select>
                    </form>

                    <form action="{{ route('admin.attendance.store', $activity->id) }}" method="POST">
                        @csrf
                        
                        <div class="flex justify-end mb-2 gap-2">
                             <button type="button" onclick="markAllPresent()" class="text-xs bg-green-100 text-green-700 px-3 py-2 rounded hover:bg-green-200">
                                เช็ค "มา" ทั้งหมด (หน้านี้)
                            </button>
                             <button type="button" onclick="approveAllLeaderVerified()" class="text-xs bg-blue-100 text-blue-700 px-3 py-2 rounded hover:bg-blue-200">
                                ยืนยันตามที่ Leader เช็คมา
                            </button>
                            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded shadow hover:bg-indigo-700 font-bold">
                                บันทึกและยืนยัน (Final Verify)
                            </button>
                        </div>

                        <div class="overflow-x-auto border rounded-lg">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider border-r sticky left-0 bg-gray-100 z-10 w-64">
                                            ชื่อ - สกุล
                                        </th>
                                        <th class="px-1 py-3 text-center text-xs font-bold text-green-700 uppercase tracking-wider w-20">มา</th>
                                        <th class="px-1 py-3 text-center text-xs font-bold text-blue-700 uppercase tracking-wider w-20">ป่วย</th>
                                        <th class="px-1 py-3 text-center text-xs font-bold text-yellow-700 uppercase tracking-wider w-20">กิจ</th>
                                        <th class="px-1 py-3 text-center text-xs font-bold text-red-700 uppercase tracking-wider w-20">ขาด</th>
                                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider w-40">Leader เช็ค</th>
                                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Admin Note</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($registrations as $reg)
                                    <tr class="hover:bg-gray-50" data-leader-status="{{ $reg->verified_by_leader ? $reg->attendance_status : '' }}" data-user-id="{{ $reg->user_id }}">
                                        <td class="px-3 py-2 whitespace-nowrap border-r sticky left-0 bg-white z-10">
                                            <div class="text-sm font-bold text-gray-900">{{ $reg->user->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $reg->user->team ? $reg->user->team->name : '-' }}</div>
                                            @if($reg->verified_by_admin)
                                                 <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xxs font-medium bg-green-100 text-green-800">Verified</span>
                                            @endif
                                        </td>
                                        
                                        <!-- Present -->
                                        <td class="px-1 py-1 text-center status-cell">
                                            <input type="radio" id="p_{{ $reg->user_id }}" name="attendance[{{ $reg->user_id }}][status]" value="present" 
                                                {{ $reg->attendance_status === 'present' ? 'checked' : '' }}>
                                            <label for="p_{{ $reg->user_id }}" class="status-present">✓</label>
                                        </td>

                                        <!-- Sick -->
                                        <td class="px-1 py-1 text-center status-cell">
                                            <input type="radio" id="s_{{ $reg->user_id }}" name="attendance[{{ $reg->user_id }}][status]" value="sick_leave"
                                                {{ $reg->attendance_status === 'sick_leave' ? 'checked' : '' }}>
                                            <label for="s_{{ $reg->user_id }}" class="status-sick">💊</label>
                                        </td>

                                        <!-- Personal -->
                                        <td class="px-1 py-1 text-center status-cell">
                                            <input type="radio" id="l_{{ $reg->user_id }}" name="attendance[{{ $reg->user_id }}][status]" value="personal_leave"
                                                {{ $reg->attendance_status === 'personal_leave' ? 'checked' : '' }}>
                                            <label for="l_{{ $reg->user_id }}" class="status-personal">✉️</label>
                                        </td>

                                        <!-- Absent -->
                                        <td class="px-1 py-1 text-center status-cell">
                                            <input type="radio" id="a_{{ $reg->user_id }}" name="attendance[{{ $reg->user_id }}][status]" value="absent"
                                                {{ ($reg->attendance_status === 'absent' || $reg->attendance_status === 'pending') ? 'checked' : '' }}>
                                            <label for="a_{{ $reg->user_id }}" class="status-absent">❌</label>
                                        </td>

                                        <!-- Leader Status Info -->
                                        <td class="px-3 py-2 text-xs text-gray-500">
                                            @if($reg->verified_by_leader)
                                                <div class="font-semibold text-gray-700">
                                                    @if($reg->attendance_status == 'present') มา
                                                    @elseif($reg->attendance_status == 'sick_leave') ลาป่วย
                                                    @elseif($reg->attendance_status == 'personal_leave') ลากิจ
                                                    @elseif($reg->attendance_status == 'absent') ขาด
                                                    @else {{ $reg->attendance_status }}
                                                    @endif
                                                </div>
                                                @if($reg->attendance_note)
                                                    <div class="italic text-gray-400">"{{ $reg->attendance_note }}"</div>
                                                @endif
                                            @else
                                                <span class="text-gray-300">-</span>
                                            @endif
                                        </td>

                                        <!-- Admin Note (Editable) -->
                                        <td class="px-3 py-2">
                                            <textarea name="attendance[{{ $reg->user_id }}][note]" rows="1" 
                                                class="w-full text-sm border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" 
                                                placeholder="Admin Note...">{{ $reg->attendance_note }}</textarea>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="7" class="text-center py-4">ไม่พบข้อมูล</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function markAllPresent() {
            document.querySelectorAll('input[value="present"]').forEach(r => r.checked = true);
        }
        function approveAllLeaderVerified() {
            // Loop through all rows with data-leader-status
            const rows = document.querySelectorAll('tr[data-leader-status]');
            let count = 0;
            rows.forEach(row => {
                const status = row.getAttribute('data-leader-status');
                const userId = row.getAttribute('data-user-id');
                
                if (status && userId) {
                    // Find the radio button with this status for this user
                    const radio = row.querySelector(`input[value="${status}"]`);
                    if (radio) {
                        radio.checked = true;
                        count++;
                    }
                }
            });
            
            if(count > 0) {
                alert(`ยืนยันการเลือกตาม Leader จำนวน ${count} รายการ`);
            } else {
                alert('ไม่พบรายการที่ Leader เช็คมาแล้วในหน้านี้');
            }
        }
    </script>
</x-app-layout>
