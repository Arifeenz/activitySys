<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
             <!-- Filter Section -->
             <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-8">
                <form method="GET" action="{{ route('dashboard') }}" class="flex flex-col md:flex-row gap-4 items-end">
                    <div class="w-full md:w-1/3">
                        <label class="block text-sm font-medium text-gray-700 mb-1">เลือกรอบการประเมิน</label>
                        <select name="round_id" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @foreach($rounds as $round)
                                <option value="{{ $round->id }}" {{ isset($selectedRound) && $selectedRound->id == $round->id ? 'selected' : '' }}>
                                    {{ $round->name }} ({{ $round->start_date->format('d/m/Y') }} - {{ $round->end_date->format('d/m/Y') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="w-full md:w-1/3">
                        <label class="block text-sm font-medium text-gray-700 mb-1">เลือกเดือน (ในรอบ)</label>
                        <select name="month" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">-- ทั้งหมดในรอบ --</option>
                            @php
                                // Generate last 12 months dynamically or based on round
                                // Simplified approach: List last 12 months for selection relevant to activity
                                $start = now()->startOfMonth();
                            @endphp
                            @for($i=0; $i<12; $i++)
                                @php 
                                    $d = now()->subMonths($i); 
                                    $val = $d->format('Y-m');
                                    $label = $d->locale('th')->isoFormat('MMMM YYYY'); // Thai Month
                                @endphp
                                <option value="{{ $val }}" {{ $selectedMonth == $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endfor
                        </select>
                    </div>
                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700">
                        ดูรายงาน
                    </button>
                </form>
            </div>

            <div class="mb-6">
                <h3 class="text-xl font-bold text-gray-800">
                     ภาพรวม: {{ $selectedRound->name ?? 'ทั้งหมด' }} 
                     @if($selectedMonth) (เดือน {{ \Carbon\Carbon::parse($selectedMonth)->locale('th')->isoFormat('MMMM YYYY') }}) @endif
                </h3>
            </div>

            <!-- Contextual Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <!-- Activities Context -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-indigo-500">
                    <div class="text-gray-500 text-sm font-medium uppercase">กิจกรรมในรอบนี้</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $stats['activities_count'] }}</div>
                </div>
                <!-- Attendees Context -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <div class="text-gray-500 text-sm font-medium uppercase">ผู้เข้าร่วม (Verified)</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $stats['total_attendees'] }}</div>
                     <div class="text-xs text-gray-500">คน-ครั้ง</div>
                </div>
                 <!-- Avg Context -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-yellow-500">
                    <div class="text-gray-500 text-sm font-medium uppercase">เฉลี่ยต่อกิจกรรม</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $stats['avg_attendance'] }}</div>
                    <div class="text-xs text-gray-500">คน</div>
                </div>
                 <!-- Overall Users (Ref) -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 text-sm font-medium uppercase">บุคลากรทั้งหมด</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $stats['users_count'] }}</div>
                </div>
            </div>

            <!-- Detailed Activity List -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-bold text-gray-900">รายละเอียดกิจกรรม</h3>
                </div>
                <div class="p-6 overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">วัน-เวลา</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ชื่อกิจกรรม</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">สถานที่</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">เข้าร่วม (Verified)</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">สถานะ</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($filteredActivities as $activity)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $activity->start_time->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $activity->title }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $activity->location }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <span class="text-lg font-bold text-green-600 mr-2">{{ $activity->attendees_count }}</span>
                                        <span class="text-xs text-gray-400">
                                            @if($activity->max_participants > 0)
                                                / {{ $activity->max_participants }}
                                            @endif
                                        </span>
                                    </div>
                                    <!-- Simple Progress Bar -->
                                    @if($activity->max_participants > 0)
                                        @php $percent = min(100, ($activity->attendees_count / $activity->max_participants) * 100); @endphp
                                        <div class="w-24 h-1.5 bg-gray-200 rounded-full mt-1">
                                            <div class="h-1.5 bg-green-500 rounded-full" style="width: {{ $percent }}%"></div>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                     <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $activity->status === 'open' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($activity->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">ไม่พบกิจกรรมในช่วงเวลานี้</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
