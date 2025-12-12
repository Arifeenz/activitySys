<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats -->
            @if($currentRound)
            <div class="bg-indigo-600 rounded-lg shadow-lg p-6 mb-6 text-white text-center">
                <h3 class="text-xl font-bold mb-1">รอบการประเมินปัจจุบัน</h3>
                <h2 class="text-3xl font-extrabold mb-2">{{ $currentRound->name }}</h2>
                <p class="text-indigo-200 text-sm">{{ $currentRound->thai_date_range }}</p>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-6">
                    <div class="bg-indigo-700 bg-opacity-50 p-4 rounded-lg">
                        <div class="text-sm opacity-75">เป้าหมาย (บังคับ)</div>
                        <div class="text-3xl font-bold">{{ $target }}</div>
                        <div class="text-xs">กิจกรรม</div>
                    </div>
                    <div class="bg-indigo-700 bg-opacity-50 p-4 rounded-lg">
                        <div class="text-sm opacity-75">กิจกรรมบังคับที่ทำแล้ว</div>
                        <div class="text-3xl font-bold">{{ $mandatoryCount }}</div>
                        <div class="text-xs">กิจกรรม</div>
                    </div>
                    <div class="bg-green-600 bg-opacity-50 p-4 rounded-lg">
                        <div class="text-sm opacity-75">กิจกรรมสนใจที่เข้าร่วม</div>
                        <div class="text-3xl font-bold">{{ $interestedCount }}</div>
                        <div class="text-xs">กิจกรรม</div>
                    </div>
                    <div class="bg-white text-indigo-600 p-4 rounded-lg">
                        <div class="text-sm opacity-75 font-semibold text-gray-500">เหลืออีก (บังคับ)</div>
                        <div class="text-3xl font-bold">{{ $remaining }}</div>
                        <div class="text-xs text-gray-500">กิจกรรม</div>
                    </div>
                </div>
            </div>
            @else
            <div class="bg-gray-100 rounded-lg p-6 mb-6 text-center text-gray-500">
                ไม่อยู่ในรอบการประเมิน
            </div>
            @endif

            <!-- Upcoming Activities -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">กิจกรรมที่กำลังจะมาถึง</h3>
                    @if($upcomingActivities->isEmpty())
                        <p class="text-gray-500 text-center py-4">ไม่มีกิจกรรมเร็วๆ นี้</p>
                    @else
                        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                            @foreach($upcomingActivities as $activity)
                            <div class="border rounded-lg p-4 hover:shadow-md transition">
                                <div class="flex justify-between items-start">
                                    <h4 class="font-bold text-lg text-indigo-600 truncate">{{ $activity->title }}</h4>
                                    @if($activity->is_mandatory)
                                        <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full">บังคับ</span>
                                    @endif
                                </div>
                                <p class="text-gray-600 text-sm mt-1">{{ $activity->start_time->format('d/m/Y H:i') }}</p>
                                <p class="text-gray-500 text-sm mt-1 truncate">{{ $activity->location }}</p>
                                <div class="mt-4">
                                     <!-- Check if already joined? (To be implemented) -->
                                     <button class="w-full bg-indigo-50 text-indigo-700 hover:bg-indigo-100 py-2 rounded text-sm font-medium">ดูรายละเอียด</button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
