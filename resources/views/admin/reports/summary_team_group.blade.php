<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('admin.reports.index') }}" class="text-indigo-600 hover:text-indigo-800 flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    กลับหน้ารวมรายงาน
                </a>
            </div>
            
            <h2 class="text-2xl font-bold mb-6 text-gray-800">สรุปตามกลุ่มทีม (Team Group)</h2>

            <!-- Filter -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6 mb-6">
                <form method="GET" action="{{ route('admin.reports.team_group') }}">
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

            <div x-data="{ activeTab: 'A' }" class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <!-- Tabs Header -->
                <div class="border-b border-gray-200">
                    <nav class="-mb-px flex space-x-8 overflow-x-auto px-6" aria-label="Tabs">
                        @php
                            $tabs = [
                                'A' => 'Group A', 
                                'B' => 'Group B', 
                                'Executives' => 'กลุ่มผู้บริหาร', 
                                'Support' => 'กลุ่มสนับสนุน', 
                                'Other' => 'Group Other'
                            ];
                        @endphp
                        @foreach($tabs as $key => $label)
                            <button 
                                @click="activeTab = '{{ $key }}'"
                                :class="activeTab === '{{ $key }}' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                                class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200">
                                {{ $label }}
                            </button>
                        @endforeach
                    </nav>
                </div>

                <!-- Tabs Content -->
                <div class="p-6">
                    @foreach($tabs as $groupKey => $groupLabel)
                        <div x-show="activeTab === '{{ $groupKey }}'" style="display: none;">
                            @php
                                $users = $groupedUsers->get($groupKey, collect());
                            @endphp

                            <div class="mb-4 flex justify-between items-center">
                                <h3 class="text-lg font-bold text-gray-800">กลุ่ม: {{ $groupLabel }}</h3>
                                <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">จำนวนสมาชิก: {{ $users->count() }} คน</span>
                            </div>

                            @if($users->isEmpty())
                                <div class="text-center py-10 text-gray-400 bg-gray-50 border border-dashed rounded-lg">
                                    ไม่มีข้อมูลสมาชิกในกลุ่ม {{ $groupLabel }}
                                </div>
                            @else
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
                                                        <div class="text-xs text-gray-500">{{ $user->citizen_id }}</div>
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
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
