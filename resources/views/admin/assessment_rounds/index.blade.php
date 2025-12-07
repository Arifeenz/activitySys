<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold">จัดการรอบการประเมิน (Assessment Rounds)</h2>
                        <a href="{{ route('admin.assessment_rounds.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700">
                            + เพิ่มรอบการประเมิน
                        </a>
                    </div>
                    
                    @if(session('success'))
                        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ปีงบประมาณ</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">รอบ (Round)</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ช่วงเวลา</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">เป้าหมาย (ครั้ง/คน)</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">จัดการ</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($rounds as $round)
                                @php
                                    // Parse Name to get Round and Year (e.g. "รอบที่ 1/2568")
                                    // This assumes standard naming from our controller
                                    $parts = explode('/', $round->name);
                                    $roundNum = isset($parts[0]) ? str_replace('รอบที่ ', '', $parts[0]) : '-';
                                    $yearBe = isset($parts[1]) ? $parts[1] : '-';
                                    
                                    // Thai Date formatting
                                    $start = $round->start_date;
                                    $end = $round->end_date;
                                    $startThai = $start->day . ' ' . $start->locale('th')->monthName . ' ' . ($start->year + 543);
                                    $endThai = $end->day . ' ' . $end->locale('th')->monthName . ' ' . ($end->year + 543);
                                @endphp
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-gray-900">{{ $yearBe }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $roundNum }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <div class="font-medium">รอบ {{ $roundNum }} : {{ $round->thai_date_range }}</div>
                                        @if($roundNum == '1')
                                            <div class="text-xs text-indigo-600">(ประเมินจริง ต.ค. - ก.พ.)</div>
                                        @elseif($roundNum == '2')
                                            <div class="text-xs text-indigo-600">(ประเมินจริง เม.ย. - ส.ค.)</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                        {{ $round->min_activity_count }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="{{ route('admin.assessment_rounds.edit', $round) }}" class="text-indigo-600 hover:text-indigo-900 mr-2">แก้ไข</a>
                                        <form action="{{ route('admin.assessment_rounds.destroy', $round) }}" method="POST" class="inline-block" onsubmit="return confirm('ยืนยันลบรอบการประเมินนี้?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">ลบ</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
