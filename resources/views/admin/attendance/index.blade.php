<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-2xl font-bold mb-6">ตรวจสอบและยืนยันการเช็คชื่อ (Admin Verification)</h2>

                    <!-- Search & Tabs -->
                    <div class="mb-6 flex flex-col md:flex-row justify-between items-center gap-4">
                        <!-- Tabs -->
                        <div class="flex space-x-1 bg-gray-100 p-1 rounded-lg">
                            <a href="{{ route('admin.attendance.index', ['tab' => 'all', 'search' => request('search')]) }}" 
                               class="px-4 py-2 rounded-md text-sm font-medium {{ $tab == 'all' ? 'bg-white shadow text-indigo-600' : 'text-gray-500 hover:text-gray-700' }}">
                                ทั้งหมด
                            </a>
                            <a href="{{ route('admin.attendance.index', ['tab' => 'leader_submitted', 'search' => request('search')]) }}" 
                               class="px-4 py-2 rounded-md text-sm font-medium {{ $tab == 'leader_submitted' ? 'bg-white shadow text-indigo-600' : 'text-gray-500 hover:text-gray-700' }}">
                                Leader ส่งมาแล้ว  (รอตรวจ)
                            </a>
                            <a href="{{ route('admin.attendance.index', ['tab' => 'pending', 'search' => request('search')]) }}" 
                               class="px-4 py-2 rounded-md text-sm font-medium {{ $tab == 'pending' ? 'bg-white shadow text-indigo-600' : 'text-gray-500 hover:text-gray-700' }}">
                                ยังไม่ตรวจ
                            </a>
                             <a href="{{ route('admin.attendance.index', ['tab' => 'completed', 'search' => request('search')]) }}" 
                               class="px-4 py-2 rounded-md text-sm font-medium {{ $tab == 'completed' ? 'bg-white shadow text-indigo-600' : 'text-gray-500 hover:text-gray-700' }}">
                                ตรวจแล้ว (Completed)
                            </a>
                        </div>

                        <!-- Search -->
                        <form method="GET" action="{{ route('admin.attendance.index') }}" class="w-full md:w-auto">
                            <input type="hidden" name="tab" value="{{ $tab }}">
                            <div class="relative">
                                <input type="text" name="search" value="{{ $search }}" placeholder="ค้นหาชื่อกิจกรรม..." 
                                       class="w-full md:w-64 pl-10 pr-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ชื่อกิจกรรม</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">วัน-เวลา</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ผู้ลงทะเบียน</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">สถานะการตรวจ</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">จัดการ</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($activities as $activity)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $activity->title }}</div>
                                        <div class="text-xs text-gray-500">{{ $activity->assessmentRound->name ?? '-' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $activity->start_time->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <div class="flex flex-col">
                                            <div class="flex items-center">
                                                <div class="text-sm">
                                                    <span class="text-green-600 font-bold text-lg">{{ $activity->present_count ?? 0 }}</span>
                                                    <span class="text-gray-400 mx-1">/</span>
                                                    <span class="text-gray-600 font-medium">{{ $activity->registrations_count ?? 0 }}</span>
                                                    <span class="text-xs text-gray-400 ml-1">(ลงทะเบียน)</span>
                                                </div>
                                            </div>
                                            
                                            {{-- Only show progress bar if there are registrations --}}
                                            @if($activity->registrations_count > 0)
                                                @php 
                                                    $percent = min(100, (($activity->present_count ?? 0) / $activity->registrations_count) * 100); 
                                                @endphp
                                                <div class="w-24 h-1.5 bg-gray-200 rounded-full mt-1">
                                                    <div class="h-1.5 bg-green-500 rounded-full" style="width: {{ $percent }}%"></div>
                                                </div>
                                            @endif

                                            {{-- Max Capacity Info --}}
                                            @if($activity->max_participants > 0)
                                                 <div class="text-xs text-gray-400 mt-1">
                                                    รับได้สูงสุด: {{ $activity->max_participants }}
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{-- Check Verification Status Aggregation (Ideally should be eager loaded or calculated attribute) --}}
                                        @php
                                            // Quick check for display badge (Caution: N+1 query potentially if not eager loaded properly, but okay for paginated 15 items)
                                            $adminVerifiedCount = $activity->registrations()->where('verified_by_admin', true)->count();
                                            $leaderVerifiedCount = $activity->registrations()->where('verified_by_leader', true)->count();
                                        @endphp

                                        @if($adminVerifiedCount > 0)
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                ตรวจแล้ว ({{ $adminVerifiedCount }})
                                            </span>
                                        @elseif($leaderVerifiedCount > 0)
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                                Leader ส่งมา ({{ $leaderVerifiedCount }})
                                            </span>
                                        @else
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                                รอตรวจสอบ
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="{{ route('admin.attendance.show', $activity->id) }}" class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 px-3 py-1 rounded">
                                            ตรวจสอบ / เช็คชื่อ
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">ไม่พบกิจกรรม...</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $activities->appends(['search' => $search, 'tab' => $tab])->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
