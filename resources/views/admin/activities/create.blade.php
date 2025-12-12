<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-2xl font-bold mb-6">สร้างกิจกรรมใหม่</h2>

                    @if($rounds->isEmpty())
                        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-6" role="alert">
                            <p class="font-bold">คำเตือน</p>
                            <p>ยังไม่มีรอบการประเมิน (Assessment Round) ในระบบ กรุณาสร้างรอบการประเมินก่อนสร้างกิจกรรม <a href="{{ route('admin.assessment_rounds.index') }}" class="underline">คลิกที่นี่เพื่อจัดการรอบการประเมิน</a></p>
                        </div>
                    @endif

                    
                    <form action="{{ route('admin.activities.store') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <!-- Title & Round -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">ชื่อกิจกรรม</label>
                                <input type="text" name="title" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">รอบการประเมิน (Assessment Round)</label>
                                <select name="assessment_round_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">-- เลือกรอบ --</option>
                                    @foreach($rounds as $round)
                                        <option value="{{ $round->id }}">{{ $round->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Description -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">รายละเอียด</label>
                            <textarea name="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                        </div>

                        <!-- Date Time Selection -->
                        <div x-data="{ hasEndTime: false }">
                            <div class="flex items-center mb-4">
                                <input type="checkbox" id="enable_end_time" x-model="hasEndTime" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                <label for="enable_end_time" class="ml-2 block text-sm text-gray-900 font-medium">ระบุเวลาสิ้นสุดกิจกรรม</label>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">เวลาเริ่มกิจกรรม</label>
                                    <input type="text" name="start_time" required 
                                        class="datetime-picker mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div x-show="hasEndTime" x-transition>
                                    <label class="block text-sm font-medium text-gray-700">เวลาสิ้นสุดกิจกรรม</label>
                                    <input type="text" name="end_time" 
                                        :required="hasEndTime"
                                        class="datetime-picker mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                            </div>
                        </div>

                        <!-- Location -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">สถานที่</label>
                            <input type="text" name="location" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <!-- Targeting -->
                        <div class="bg-gray-50 p-4 rounded-md border border-gray-200">
                            <h3 class="font-bold text-gray-700 mb-2">การระบุกลุ่มเป้าหมาย</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">เลือกทีม (ระบุหรือไม่ก็ได้ - สามารถกลับมาแก้ไขภายหลัง)</label>
                                    
                                    @php
                                        // Filter by Group Name column OR Team Name prefix
                                        $teamsA = $teams->filter(fn($t) => $t->group_name == 'A' || \Illuminate\Support\Str::startsWith($t->name, 'A'))->values();
                                        $teamsB = $teams->filter(fn($t) => $t->group_name == 'B' || \Illuminate\Support\Str::startsWith($t->name, 'B'))->values();
                                        
                                        // Others: Not in A and Not in B
                                        // Note: We need to use IDs to exclude safely if names overlap, but strict exclusion is strictly "Not (A or B)"
                                        // Simply reject if it was included in A or B
                                        $teamsOther = $teams->reject(fn($t) => 
                                            ($t->group_name == 'A' || \Illuminate\Support\Str::startsWith($t->name, 'A')) ||
                                            ($t->group_name == 'B' || \Illuminate\Support\Str::startsWith($t->name, 'B'))
                                        );
                                        
                                        $maxRows = max($teamsA->count(), $teamsB->count());
                                    @endphp

                                    <div class="border-t border-gray-200 pt-4">
                                        <!-- Headers -->
                                        <div class="grid grid-cols-2 gap-8 mb-3">
                                            <h4 class="font-bold text-lg text-indigo-700 border-b pb-1">กลุ่ม A</h4>
                                            <h4 class="font-bold text-lg text-green-700 border-b pb-1">กลุ่ม B</h4>
                                        </div>

                                        <!-- Rows -->
                                        <div class="space-y-2">
                                            @for($i = 0; $i < $maxRows; $i++)
                                                <div class="grid grid-cols-2 gap-8">
                                                    <!-- Col A -->
                                                    <div>
                                                        @if(isset($teamsA[$i]))
                                                            <div class="flex items-center">
                                                                <input id="team_{{ $teamsA[$i]->id }}" name="target_teams[]" value="{{ $teamsA[$i]->id }}" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                                                <label for="team_{{ $teamsA[$i]->id }}" class="ml-2 block text-sm text-gray-900">
                                                                    {{ $i + 1 }}. {{ $teamsA[$i]->name }}
                                                                </label>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <!-- Col B -->
                                                    <div>
                                                        @if(isset($teamsB[$i]))
                                                            <div class="flex items-center">
                                                                <input id="team_{{ $teamsB[$i]->id }}" name="target_teams[]" value="{{ $teamsB[$i]->id }}" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                                                <label for="team_{{ $teamsB[$i]->id }}" class="ml-2 block text-sm text-gray-900">
                                                                    {{ $i + 1 }}. {{ $teamsB[$i]->name }}
                                                                </label>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endfor
                                        </div>

                                        @if($teamsOther->isNotEmpty())
                                            <div class="mt-4 pt-4 border-t">
                                                <h4 class="font-bold text-gray-600 mb-2">อื่นๆ</h4>
                                                <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                                                    @foreach($teamsOther as $team)
                                                        <div class="flex items-center">
                                                            <input id="team_{{ $team->id }}" name="target_teams[]" value="{{ $team->id }}" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                                            <label for="team_{{ $team->id }}" class="ml-2 block text-sm text-gray-900">
                                                                {{ $team->name }}
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    <p class="text-xs text-gray-500 mt-2">* หากไม่เลือกเลย จะหมายถึง Public (ทุกคนเข้าร่วมได้)</p>
                                </div>
                                
                                <div class="flex items-center">
                                    <input type="checkbox" name="allow_interested" id="allow_interested" value="1" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                    <label for="allow_interested" class="ml-2 block text-sm text-gray-900">
                                        เปิดรับผู้สนใจเข้าร่วม (Interested Participants)
                                        <p class="text-xs text-gray-500">อนุญาตให้เพิ่มรายชื่อผู้อื่นนอกเหนือจากทีมที่เลือกเข้าสู่กิจกรรมนี้ได้ (โดย Admin)</p>
                                    </label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" name="is_mandatory" id="is_mandatory" value="1" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                    <label for="is_mandatory" class="ml-2 block text-sm text-gray-900">
                                        บังคับเข้าร่วม (กิจกรรมบังคับของทีมที่เลือก)
                                        <p class="text-xs text-gray-500">ระบบจะลงทะเบียนให้สมาชิกทุกคนในทีมที่เลือกโดยอัตโนมัติ</p>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.activities.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">ยกเลิก</a>
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">บันทึกกิจกรรม</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Initialize Flatpickr for Date+Time inputs
                flatpickr(".datetime-picker", {
                    enableTime: true,
                    dateFormat: "Y-m-d H:i",
                    time_24hr: true,
                    minuteIncrement: 30, // Force 30 minute steps
                    locale: "th",
                    altInput: true,
                    altFormat: "j F Y, H:i" // Display as "10 December 2025, 13:30"
                });

                // Existing Date-only picker (if used elsewhere, keep it)
                flatpickr(".thai-datepicker", {
                    locale: "th",
                    dateFormat: "Y-m-d", 
                    altInput: true,
                    onReady: function(selectedDates, dateStr, instance) {
                        // 
                    },
                    onValueUpdate: function(selectedDates, dateStr, instance) {
                        if(selectedDates[0]) {
                            const date = selectedDates[0];
                            const year = date.getFullYear() + 543;
                            const day = date.getDate();
                            const month = date.toLocaleDateString('th-TH', { month: 'long' });
                            instance.altInput.value = `${day} ${month} ${year}`;
                        }
                    }
                });
            });
        </script>
    </div>
</x-app-layout>
