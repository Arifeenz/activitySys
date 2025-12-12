<x-app-layout>
    <style>
        .status-cell input[type="radio"] { display: none; }
        .status-cell label {
            cursor: pointer; padding: 0.5rem; display: block; text-align: center; border-radius: 4px; transition: all 0.2s; font-size: 0.875rem; border: 1px solid transparent;
        }
        /* Present */
        .status-cell input:checked + label.status-present { background-color: #dcfce7; color: #166534; border-color: #166534; font-weight: bold; }
        .status-cell label.status-present:hover { background-color: #f0fdf4; border-color: #bbf7d0; }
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
                    @if(session('error'))
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- Filter by Team (Optional, mainly for mandatory list) -->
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
                        
                        <div class="flex justify-end mb-4 gap-2 sticky top-0 bg-white z-20 py-2 border-b">
                             <button type="button" onclick="markAllPresent()" class="text-xs bg-green-100 text-green-700 px-3 py-2 rounded hover:bg-green-200">
                                เช็ค "มา" ทั้งหมด
                            </button>
                             <button type="button" onclick="approveAllLeaderVerified()" class="text-xs bg-blue-100 text-blue-700 px-3 py-2 rounded hover:bg-blue-200">
                                ยืนยันตาม Leader
                            </button>
                            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded shadow hover:bg-indigo-700 font-bold">
                                บันทึก (Save)
                            </button>
                        </div>

                        <!-- SECTION 1: MANDATORY (Target Teams) -->
                        <div class="mb-8">
                            <h3 class="text-lg font-bold text-indigo-800 bg-indigo-50 p-2 rounded-t-lg border-b border-indigo-200">
                                📋 รายชื่อบังคับเข้าร่วม (Mandatory)
                            </h3>
                            <div class="overflow-x-auto border rounded-b-lg">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="px-3 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider w-64">ชื่อ - สกุล</th>
                                            <th class="px-1 py-3 text-center text-xs font-bold text-green-700 uppercase tracking-wider w-24">มา</th>
                                            <th class="px-1 py-3 text-center text-xs font-bold text-red-700 uppercase tracking-wider w-24">ขาด</th>
                                            <th class="px-3 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider w-40">Leader เช็ค</th>
                                            <th class="px-3 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Note</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @forelse($mandatoryRegistrations as $reg)
                                            @include('admin.attendance.partials.row', ['reg' => $reg])
                                        @empty
                                            <tr><td colspan="5" class="text-center py-4 text-gray-500">ไม่มีรายชื่อบังคับ (หรือไม่มีใครในทีมที่เลือก)</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- SECTION 2: INTERESTED (Others) -->
                        <div class="mb-8">
                            <div class="flex justify-between items-center bg-orange-50 p-2 rounded-t-lg border-b border-orange-200">
                                <h3 class="text-lg font-bold text-orange-800">
                                    🙋 รายชื่อผู้สนใจเข้าร่วม (Interested)
                                </h3>
                                <!-- Add User Button Trigger -->
                                @if($activity->allow_interested)
                                    <button type="button" onclick="document.getElementById('addUserModal').classList.remove('hidden')" class="text-sm bg-orange-200 text-orange-800 px-3 py-1 rounded hover:bg-orange-300 font-bold">
                                        + เพิ่มผู้สนใจ
                                    </button>
                                @else
                                    <span class="text-xs text-gray-400">
                                        (ไม่เปิดรับผู้สนใจเพิ่ม - <a href="{{ route('admin.activities.edit', $activity) }}" class="text-indigo-600 hover:underline">แก้ไขการตั้งค่า</a>)
                                    </span>
                                @endif
                            </div>
                            <div class="overflow-x-auto border rounded-b-lg">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="px-3 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider w-64">ชื่อ - สกุล</th>
                                            <th class="px-1 py-3 text-center text-xs font-bold text-green-700 uppercase tracking-wider w-24">มา</th>
                                            <th class="px-1 py-3 text-center text-xs font-bold text-red-700 uppercase tracking-wider w-24">ขาด</th>
                                            <th class="px-3 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider w-40">Leader เช็ค</th>
                                            <th class="px-3 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Note</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @forelse($interestedRegistrations as $reg)
                                            @include('admin.attendance.partials.row', ['reg' => $reg, 'can_delete' => true])
                                        @empty
                                            <tr><td colspan="5" class="text-center py-4 text-gray-500">ไม่มีรายชื่อผู้สนใจเพิ่มเติม</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Adding User -->
    <div id="addUserModal" class="relative z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <!-- Background backdrop -->
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="document.getElementById('addUserModal').classList.add('hidden')"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <!-- Modal panel -->
                <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                    <form action="{{ route('admin.attendance.add_user', $activity->id) }}" method="POST">
                        @csrf
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">เพิ่มผู้สนใจเข้าร่วม</h3>
                            <div class="mt-4">
                                <label for="user_id" class="block text-sm font-medium text-gray-700">ค้นหาพนักงาน</label>
                                <!-- Simple Select with Search (using browser default or basic select) -->
                                <input list="users-list" name="user_id_input" id="user_search" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="พิมพ์ชื่อ...">
                                <datalist id="users-list">
                                    @foreach($allUsers as $u)
                                        <option data-value="{{ $u->id }}" value="{{ $u->name }} ({{ $u->team ? $u->team->name : '-' }})"></option>
                                    @endforeach
                                </datalist>
                                <input type="hidden" name="user_id" id="real_user_id">
                                <p class="text-xs text-gray-500 mt-1">* พิมพ์ชื่อเพื่อค้นหาและเลือกจากรายการ</p>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                                เพิ่ม
                            </button>
                            <button type="button" onclick="document.getElementById('addUserModal').classList.add('hidden')" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                ยกเลิก
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Handle Datalist Selection
        document.getElementById('user_search').addEventListener('input', function(e) {
            var input = e.target;
            var val = input.value;
            var list = input.getAttribute('list');
            var options = document.getElementById(list).childNodes;
            for(var i = 0; i < options.length; i++) {
                if(options[i].value === val) {
                    document.getElementById('real_user_id').value = options[i].getAttribute('data-value');
                    break;
                }
            }
        });

        function markAllPresent() {
            document.querySelectorAll('input[value="present"]').forEach(r => r.checked = true);
        }
        function approveAllLeaderVerified() {
            const rows = document.querySelectorAll('tr[data-leader-status]');
            let count = 0;
            rows.forEach(row => {
                const status = row.getAttribute('data-leader-status');
                const userId = row.getAttribute('data-user-id');
                // Only map Present/Absent as per new requirement (Sick/Personal removed from UI, map to Absent or ignore?)
                // Requirement: "Remove Sick/Personal". So if Leader Check is Sick/Personal, what do we do?
                // Option A: Auto-mark as Absent? 
                // Option B: Do nothing.
                // Let's assume Present->Present, Absent->Absent. Sick/Personal -> Leave alone or treat as Absent?
                // Given standard: Sick/Personal usually excusable absent. 
                // For now, only auto-check if status matches available options (present/absent).
                if (status && userId) {
                    const radio = row.querySelector(`input[value="${status}"]`);
                     // If status is sick/leave, radio won't be found (as we removed them).
                     // So this safely ignores them, which is correct behavior (Admin must decide manually for edge cases).
                    if (radio) {
                        radio.checked = true;
                        count++;
                    }
                }
            });
            if(count > 0) alert(`ยืนยันการเลือกตาม Leader จำนวน ${count} รายการ`);
            else alert('ไม่พบรายการที่ตรงกัน (หรือ Leader เลือก ลาป่วย/ลากิจ ซึ่งถูกตัดออกแล้ว)');
        }

        function deleteUser(url, name) {
            if (confirm('ยืนยันลบ ' + name + ' ออกจากรายการ?')) {
                const form = document.getElementById('generic-delete-form');
                form.action = url;
                form.submit();
            }
        }
    </script>
    <form id="generic-delete-form" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
</x-app-layout>
