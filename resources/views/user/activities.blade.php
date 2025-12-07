<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-xl font-bold mb-4">กิจกรรมของฉัน</h2>
                    <div class="mb-4">
                        <p class="text-gray-600">ประวัติการเข้าร่วมกิจกรรมทั้งหมดของคุณ</p>
                    </div>

                    @php
                        // Mock data for now, controller logic to be added
                        $registrations = Auth::user()->registrations()->with('activity.assessmentRound')->orderByDesc('created_at')->get();
                    @endphp

                    @if($registrations->isEmpty())
                        <div class="text-center py-8 bg-gray-50 rounded-lg">
                            <p class="text-gray-500">คุณยังไม่ได้เข้าร่วมกิจกรรมใดๆ</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ชื่อกิจกรรม</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">วันเวลา</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">รอบการประเมิน</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">สถานะ</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($registrations as $reg)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $reg->activity->title }}</div>
                                            <div class="text-xs text-gray-500">{{ $reg->activity->location }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $reg->activity->start_time->format('d/m/Y H:i') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $reg->activity->assessmentRound->name ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($reg->attendance_status === 'present' && $reg->verified_by_admin)
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                    เข้าร่วมสำเร็จ (Admin Approved)
                                                </span>
                                            @elseif($reg->attendance_status === 'present' && $reg->verified_by_leader)
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                                    รอ Admin ยืนยัน (Leader Checked)
                                                </span>
                                            @elseif($reg->attendance_status === 'present')
                                                 <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                    รอการตรวจสอบ
                                                </span>
                                            @else
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                                    {{ ucfirst($reg->attendance_status) }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
