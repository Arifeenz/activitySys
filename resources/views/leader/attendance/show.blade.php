<x-app-layout>
    <style>
        .status-cell input[type="radio"] {
            display: none;
        }
        .status-cell label {
            cursor: pointer;
            padding: 0.5rem;
            display: block;
            text-align: center;
            border-radius: 4px;
            transition: all 0.2s;
            font-size: 0.875rem;
            border: 1px solid transparent;
        }
        .status-cell input:checked + label.status-present {
            background-color: #dcfce7; /* green-100 */
            color: #166534; /* green-800 */
            border-color: #166534;
            font-weight: bold;
        }
         .status-cell label.status-present:hover {
            background-color: #f0fdf4;
            border-color: #bbf7d0;
        }
        
        .status-cell input:checked + label.status-sick {
            background-color: #dbeafe; /* blue-100 */
            color: #1e40af; /* blue-800 */
            border-color: #1e40af;
             font-weight: bold;
        }
        .status-cell label.status-sick:hover { background-color: #eff6ff; border-color: #bfdbfe; }

        .status-cell input:checked + label.status-personal {
            background-color: #fef9c3; /* yellow-100 */
            color: #854d0e; /* yellow-800 */
            border-color: #854d0e;
             font-weight: bold;
        }
        .status-cell label.status-personal:hover { background-color: #fefce8; border-color: #fde047; }

        .status-cell input:checked + label.status-absent {
            background-color: #fee2e2; /* red-100 */
            color: #991b1b; /* red-800 */
            border-color: #991b1b;
             font-weight: bold;
        }
        
        /* Default state (unchecked) - looks like a cell */
        .status-cell label {
            background-color: #f9fafb; /* gray-50 */
            color: #6b7280; /* gray-500 */
            border: 1px solid #e5e7eb; /* gray-200 */
        }
    </style>

    <div class="py-12">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h2 class="text-2xl font-bold">เช็คชื่อ: {{ $activity->title }}</h2>
                            <p class="text-gray-500 text-sm mt-1">วันที่: {{ $activity->start_time->format('d/m/Y') }} | สถานที่: {{ $activity->location }}</p>
                        </div>
                        <a href="{{ route('leader.attendance') }}" class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 px-3 py-1 rounded-md">
                            ← กลับหน้ารายการ
                        </a>
                    </div>
                    
                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($activity->status === 'completed')
                        <div class="mb-6 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4" role="alert">
                            <p class="font-bold">ตรวจสอบแล้ว</p>
                            <p>กิจกรรมนี้ได้รับการยืนยันโดยผู้ดูแลระบบแล้ว ไม่สามารถแก้ไขได้</p>
                        </div>
                    @endif

                    <form action="{{ route('leader.attendance.store', $activity->id) }}" method="POST">
                        @csrf
                        
                        <!-- Actions -->
                        <div class="flex justify-end mb-2">
                            @if($activity->status !== 'completed')
                                <button type="button" onclick="markAllPresent()" class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded hover:bg-green-200 mr-2">
                                    เช็ค "มา" ทั้งหมด
                                </button>
                                <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded shadow hover:bg-indigo-700 font-bold">
                                    บันทึกการเช็คชื่อ
                                </button>
                            @endif
                        </div>

                        <div class="overflow-x-auto border rounded-lg">
                            <table class="min-w-full divide-y divide-gray-200" id="attendanceTable">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider border-r sticky left-0 bg-gray-100 z-10 w-64">
                                            ชื่อ - สกุล
                                        </th>
                                        <th class="px-1 py-3 text-center text-xs font-bold text-green-700 uppercase tracking-wider w-24">
                                            มา (Present)
                                        </th>
                                        <th class="px-1 py-3 text-center text-xs font-bold text-blue-700 uppercase tracking-wider w-24">
                                            ลาป่วย (Sick)
                                        </th>
                                        <th class="px-1 py-3 text-center text-xs font-bold text-yellow-700 uppercase tracking-wider w-24">
                                            ลากิจ (Leave)
                                        </th>
                                        <th class="px-1 py-3 text-center text-xs font-bold text-red-700 uppercase tracking-wider w-24">
                                            ขาด (Absent)
                                        </th>
                                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                            หมายเหตุ (Note)
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($registrations as $index => $reg)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-3 py-2 whitespace-nowrap border-r sticky left-0 bg-white z-10">
                                            <div class="text-sm font-bold text-gray-900">{{ $reg->user->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $reg->user->citizen_id }}</div>
                                        </td>
                                        
                                        @php $disabled = $activity->status === 'completed' ? 'disabled' : ''; @endphp

                                        <!-- Present -->
                                        <td class="px-1 py-1 text-center status-cell">
                                            <input type="radio" id="p_{{ $reg->user_id }}" name="attendance[{{ $reg->user_id }}][status]" value="present" 
                                                {{ $reg->attendance_status === 'present' ? 'checked' : '' }} {{ $disabled }}>
                                            <label for="p_{{ $reg->user_id }}" class="status-present w-full h-full flex items-center justify-center {{ $disabled ? 'cursor-not-allowed opacity-75' : '' }}">
                                                ✓
                                            </label>
                                        </td>

                                        <!-- Sick -->
                                        <td class="px-1 py-1 text-center status-cell">
                                            <input type="radio" id="s_{{ $reg->user_id }}" name="attendance[{{ $reg->user_id }}][status]" value="sick_leave"
                                                {{ $reg->attendance_status === 'sick_leave' ? 'checked' : '' }} {{ $disabled }}>
                                            <label for="s_{{ $reg->user_id }}" class="status-sick w-full h-full flex items-center justify-center {{ $disabled ? 'cursor-not-allowed opacity-75' : '' }}">
                                                💊
                                            </label>
                                        </td>

                                        <!-- Personal Leave -->
                                        <td class="px-1 py-1 text-center status-cell">
                                            <input type="radio" id="l_{{ $reg->user_id }}" name="attendance[{{ $reg->user_id }}][status]" value="personal_leave"
                                                {{ $reg->attendance_status === 'personal_leave' ? 'checked' : '' }} {{ $disabled }}>
                                            <label for="l_{{ $reg->user_id }}" class="status-personal w-full h-full flex items-center justify-center {{ $disabled ? 'cursor-not-allowed opacity-75' : '' }}">
                                                ✉️
                                            </label>
                                        </td>

                                        <!-- Absent -->
                                        <td class="px-1 py-1 text-center status-cell">
                                            <input type="radio" id="a_{{ $reg->user_id }}" name="attendance[{{ $reg->user_id }}][status]" value="absent"
                                                {{ ($reg->attendance_status === 'absent' || $reg->attendance_status === 'pending') ? 'checked' : '' }} {{ $disabled }}>
                                            <label for="a_{{ $reg->user_id }}" class="status-absent w-full h-full flex items-center justify-center {{ $disabled ? 'cursor-not-allowed opacity-75' : '' }}">
                                                ❌
                                            </label>
                                        </td>

                                        <!-- Note -->
                                        <td class="px-2 py-1">
                                            <input type="text" name="attendance[{{ $reg->user_id }}][note]" 
                                                value="{{ $reg->attendance_note }}"
                                                class="w-full text-sm border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 {{ $disabled ? 'bg-gray-100' : '' }}"
                                                placeholder="ระบุเหตุผล..." {{ $disabled }}>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                            ไม่พบสมาชิกในทีม
                                        </td>
                                    </tr>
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
            // Select all 'present' radio buttons
            const radios = document.querySelectorAll('input[value="present"]');
            radios.forEach(radio => {
                radio.checked = true;
            });
        }
    </script>
</x-app-layout>
