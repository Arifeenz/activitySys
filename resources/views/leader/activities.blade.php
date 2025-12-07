<x-app-layout>
    <div class="py-12" x-data="{ activeTab: 'mandatory' }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-4">
                <nav class="flex space-x-4" aria-label="Tabs">
                    <button @click="activeTab = 'mandatory'" :class="{ 'bg-indigo-100 text-indigo-700': activeTab === 'mandatory', 'text-gray-500 hover:text-gray-700': activeTab !== 'mandatory' }" class="px-3 py-2 font-medium text-sm rounded-md">
                        กิจกรรมบังคับ (Mandatory)
                    </button>
                    <button @click="activeTab = 'general'" :class="{ 'bg-indigo-100 text-indigo-700': activeTab === 'general', 'text-gray-500 hover:text-gray-700': activeTab !== 'general' }" class="px-3 py-2 font-medium text-sm rounded-md">
                        กิจกรรมทั่วไป
                    </button>
                </nav>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Mandatory Activities -->
                    <div x-show="activeTab === 'mandatory'">
                        <h2 class="text-xl font-bold mb-4">กิจกรรมที่ทีมต้องเข้าร่วม</h2>
                        @if($mandatoryActivities->isEmpty())
                            <p class="text-gray-500">ไม่มีกิจกรรมบังคับในขณะนี้</p>
                        @else
                            <ul class="divide-y divide-gray-200">
                                @foreach($mandatoryActivities as $activity)
                                <li class="py-4">
                                    <div class="flex justify-between">
                                        <div>
                                            <p class="text-lg font-semibold text-indigo-600">{{ $activity->title }}</p>
                                            <p class="text-sm text-gray-500">{{ $activity->start_time->format('d/m/Y H:i') }} - {{ $activity->location }}</p>
                                        </div>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            บังคับ
                                        </span>
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <!-- General Activities -->
                    <div x-show="activeTab === 'general'" style="display: none;">
                        <h2 class="text-xl font-bold mb-4">กิจกรรมทั่วไปที่น่าสนใจ</h2>
                        @if($generalActivities->isEmpty())
                            <p class="text-gray-500">ไม่มีกิจกรรมทั่วไปในขณะนี้</p>
                        @else
                            <ul class="divide-y divide-gray-200">
                                @foreach($generalActivities as $activity)
                                <li class="py-4">
                                    <div class="flex justify-between">
                                        <div>
                                            <p class="text-lg font-semibold text-gray-900">{{ $activity->title }}</p>
                                            <p class="text-sm text-gray-500">{{ $activity->start_time->format('d/m/Y H:i') }} - {{ $activity->location }}</p>
                                        </div>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            ทั่วไป
                                        </span>
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
