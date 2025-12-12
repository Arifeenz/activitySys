<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('admin.reports.index') }}" class="text-indigo-600 hover:text-indigo-800 flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    กลับหน้ารวมรายงาน
                </a>
            </div>
            
            <h2 class="text-2xl font-bold mb-6 text-gray-800">สรุปตามกลุ่มงาน (Work Group)</h2>

            <!-- Filter -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6 mb-6">
                <form method="GET" action="{{ route('admin.reports.work_group') }}">
                    <label class="block text-sm font-medium text-gray-700 mb-2">เลือกรอบการประเมิน</label>
                    <div class="flex gap-4">
                        <select name="assessment_round_id" class="w-full md:w-1/3 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @foreach($rounds as $round)
                                <option value="{{ $round->id }}" {{ $selectedRound && $selectedRound->id == $round->id ? 'selected' : '' }}>
                                    {{ $round->name }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">ดูข้อมูล</button>
                    </div>
                </form>
            </div>

            @php
                // Pre-calculate summary stats for top cards if needed, but per-group visualization is requested.
            @endphp

            @if($groupedUsers->isEmpty())
                <div class="bg-yellow-50 p-4 rounded-md text-yellow-700">ไม่พบข้อมูลในรอบการประเมินนี้</div>
            @else
                @foreach($groupedUsers as $groupName => $users)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
                        <div class="p-6 bg-gray-50 border-b border-gray-200">
                            <h3 class="text-lg font-bold text-gray-800">กลุ่มงาน: {{ $groupName }}</h3>
                            <span class="text-sm text-gray-500">จำนวนสมาชิก: {{ $users->count() }} คน</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ชื่อ-นามสกุล</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ทีม</th>
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">บังคับ (ครั้ง)</th>
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">สนใจ (ครั้ง)</th>
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">% บังคับ</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($users as $user)
                                        @php
                                            $regs = $user->registrations;
                                            $mandatory = $regs->where('registration_type', 'mandatory')
                                                            ->where('attendance_status', 'present')
                                                            ->where('verified_by_admin', true)
                                                            ->count();
                                            $interested = $regs->where('registration_type', 'interested')
                                                            ->where('attendance_status', 'present')
                                                            ->where('verified_by_admin', true)
                                                            ->count();
                                            
                                            $target = $selectedRound->min_activity_count ?? 1;
                                            $percent = ($target > 0) ? min(100, round(($mandatory / $target) * 100)) : 0;
                                        @endphp
                                        <tr class="hover:bg-indigo-50 cursor-pointer transition" onclick="window.location='{{ route('admin.reports.user_history', $user->id) }}'">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-indigo-600">{{ $user->name }}</div>
                                                <div class="text-xs text-gray-500">{{ $user->position ?? '-' }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $user->team->name ?? '-' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-bold text-gray-900">
                                                {{ $mandatory }} / {{ $target }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-green-600 font-bold">
                                                {{ $interested }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $percent >= 100 ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                                    {{ $percent }}%
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</x-app-layout>
