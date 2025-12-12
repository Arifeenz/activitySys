<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6 flex justify-between items-center">
                <div>
                    <a href="{{ url()->previous() }}" class="text-indigo-600 hover:text-indigo-800 flex items-center mb-2">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        ย้อนกลับ
                    </a>
                    <h2 class="text-2xl font-bold text-gray-800">ประวัติการเข้าร่วมกิจกรรม</h2>
                    <p class="text-gray-600">ของ {{ $user->name }} ({{ $user->team->name ?? 'ไม่มีทีม' }}) - {{ $user->position ?? '-' }}</p>
                </div>
                <div class="text-right">
                    <!-- Stat bubbles -->
                    <div class="flex gap-2">
                        <div class="bg-indigo-100 text-indigo-800 px-4 py-2 rounded-lg">
                            <div class="text-xs">ทั้งหมด</div>
                            <div class="font-bold text-lg">{{ $registrations->count() }}</div>
                        </div>
                        <div class="bg-green-100 text-green-800 px-4 py-2 rounded-lg">
                            <div class="text-xs">ผ่านแล้ว</div>
                            <div class="font-bold text-lg">{{ $registrations->where('attendance_status', 'present')->where('verified_by_admin', true)->count() }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">วันที่กิจกรรม</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ชื่อกิจกรรม</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ประเภท</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">รอบการประเมิน</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">สถานะ</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">หมายเหตุ</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($registrations as $reg)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $reg->activity->start_time->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $reg->activity->title }}</div>
                                        <div class="text-xs text-gray-500">{{ $reg->activity->location }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if($reg->registration_type == 'mandatory')
                                            <span class="text-indigo-600 font-semibold">บังคับ</span>
                                        @else
                                            <span class="text-green-600 font-semibold">สนใจ</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $reg->activity->assessmentRound->name ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @if($reg->attendance_status == 'present' && $reg->verified_by_admin)
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                เข้าร่วมแล้ว
                                            </span>
                                        @elseif($reg->attendance_status == 'present' && !$reg->verified_by_admin)
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                รอตรวจสอบ
                                            </span>
                                        @elseif($reg->attendance_status == 'absent')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                ขาด
                                            </span>
                                        @else
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                                {{ ucfirst($reg->attendance_status) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $reg->attendance_note ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">ไม่มีประวัติการเข้าร่วม</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
