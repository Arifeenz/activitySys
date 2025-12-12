<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold">จัดการกิจกรรม (Activities)</h2>
                        <a href="{{ route('admin.activities.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700">
                            + สร้างกิจกรรมใหม่
                        </a>
                    </div>
                    
                    <!-- Search & Filter -->
                    <form method="GET" class="mb-6 bg-gray-50 p-4 rounded-lg border flex flex-col md:flex-row gap-4">
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700">ค้นหาชื่อกิจกรรม</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="ชื่อกิจกรรม..." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div class="w-full md:w-48">
                            <label class="block text-sm font-medium text-gray-700">รอบการประเมิน</label>
                            <select name="assessment_round_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">-- ทั้งหมด --</option>
                                @foreach($rounds as $round)
                                    <option value="{{ $round->id }}" {{ request('assessment_round_id') == $round->id ? 'selected' : '' }}>{{ $round->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="w-full md:w-48">
                            <label class="block text-sm font-medium text-gray-700">เดือน</label>
                            <select name="month" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">-- ทั้งหมด --</option>
                                @foreach($months as $value => $label)
                                    <option value="{{ $value }}" {{ request('month') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="w-full md:w-auto px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 shadow">
                                ค้นหา
                            </button>
                            <a href="{{ route('admin.activities.index') }}" class="ml-2 text-gray-500 text-sm hover:underline py-2">ล้างค่า</a>
                        </div>
                    </form>
                    
                    @if(session('success'))
                        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ชื่อกิจกรรม</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">วัน-เวลา</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">สถานที่</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ทีมบังคับ</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">สถานะ</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">จัดการ</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($activities as $activity)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $activity->title }}</div>
                                        <div class="text-xs text-gray-500">
                                            @if($activity->assessmentRound)
                                                <span class="text-indigo-600">{{ $activity->assessmentRound->name }}</span>
                                            @else
                                                -
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $activity->start_time->format('d/m/Y') }} 
                                        @if($activity->start_time->format('Y-m-d') != $activity->end_time->format('Y-m-d'))
                                            - {{ $activity->end_time->format('d/m/Y') }}
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $activity->location }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        @if($activity->teams->count() > 0)
                                            <div class="flex flex-wrap gap-1">
                                            @foreach($activity->teams as $team)
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-indigo-100 text-indigo-800">
                                                    {{ $team->name }}
                                                </span>
                                            @endforeach
                                            </div>
                                            @if($activity->is_mandatory)
                                                <div class="mt-1 text-red-500 text-xs font-bold">(บังคับ)</div>
                                            @endif
                                        @else
                                            <span class="text-gray-400">- Public -</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $activity->status === 'open' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ ucfirst($activity->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="{{ route('admin.activities.edit', $activity) }}" class="text-indigo-600 hover:text-indigo-900 mr-2">แก้ไข</a>
                                        <form action="{{ route('admin.activities.destroy', $activity) }}" method="POST" class="inline-block" onsubmit="return confirm('ยืนยันลบกิจกรรม?');">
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
                    <div class="mt-4">
                        {{ $activities->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
