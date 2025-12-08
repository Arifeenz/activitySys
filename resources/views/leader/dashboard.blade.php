<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Leader Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Welcome Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-900">สวัสดี, {{ Auth::user()->name }}</h3>
                <p class="text-gray-600">ตำแหน่ง: {{ Auth::user()->role === 'leader' ? 'หัวหน้าทีม' : 'สมาชิก' }} | ทีม: {{ $team->name ?? 'ยังไม่มีทีม' }}</p>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Members -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <div class="text-gray-500 text-sm font-medium uppercase">สมาชิกในทีม</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $stats['members_count'] }}</div>
                    <div class="text-xs text-gray-500">คน</div>
                </div>
                
                <!-- Upcoming -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-indigo-500">
                    <div class="text-gray-500 text-sm font-medium uppercase">กิจกรรมเร็วๆ นี้</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $stats['upcoming_activities'] }}</div>
                    <div class="text-xs text-gray-500">รายการ</div>
                </div>

                <!-- Action Needed -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-yellow-500">
                    <div class="text-gray-500 text-sm font-medium uppercase">รอการเช็คชื่อ</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $stats['pending_attendance'] }}</div>
                    <div class="text-xs text-gray-500">กิจกรรม (30 วันล่าสุด)</div>
                    <a href="{{ route('leader.attendance') }}" class="text-sm text-indigo-600 hover:text-indigo-900 mt-2 inline-block">ไปที่หน้าเช็คชื่อ &rarr;</a>
                </div>
            </div>

            <!-- Upcoming Activities List -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900">กิจกรรมที่กำลังจะมาถึง</h3>
                    <a href="{{ route('leader.activities') }}" class="text-sm text-indigo-600 hover:text-indigo-900">ดูทั้งหมด</a>
                </div>
                <div class="p-6">
                    @if($upcomingActivities->isEmpty())
                        <p class="text-gray-500 text-center py-4">ไม่มีกิจกรรมเร็วๆ นี้</p>
                    @else
                        <ul class="divide-y divide-gray-200">
                            @foreach($upcomingActivities as $activity)
                                <li class="py-4 flex justify-between items-center">
                                    <div>
                                        <p class="text-sm font-medium text-indigo-600">{{ $activity->start_time->format('d/m/Y H:i') }}</p>
                                        <p class="text-gray-900 font-semibold">{{ $activity->title }}</p>
                                        <p class="text-sm text-gray-500">{{ $activity->location }}</p>
                                    </div>
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $activity->is_mandatory ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                        {{ $activity->is_mandatory ? 'บังคับ' : 'ทั่วไป' }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
