<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-2xl font-bold mb-6">แก้ไขกิจกรรม: {{ $activity->title }}</h2>
                    
                    <form action="{{ route('admin.activities.update', $activity) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        @if ($errors->any())
                            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <!-- Heroicon name: solid/exclamation -->
                                        <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm text-red-700">
                                            มีข้อผิดพลาดเกิดขึ้น กรุณาตรวจสอบข้อมูลด้านล่าง
                                        </p>
                                        <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Title & Round -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">ชื่อกิจกรรม</label>
                                <input type="text" name="title" value="{{ old('title', $activity->title) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">รอบการประเมิน</label>
                                <select name="assessment_round_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">-- เลือกรอบ --</option>
                                    @foreach($rounds as $round)
                                        <option value="{{ $round->id }}" {{ old('assessment_round_id', $activity->assessment_round_id) == $round->id ? 'selected' : '' }}>
                                            {{ $round->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Description -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">รายละเอียด</label>
                            <textarea name="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $activity->description) }}</textarea>
                        </div>

                        <!-- Date Time -->
                        <div x-data="{ hasEndTime: {{ $activity->start_time->eq($activity->end_time) ? 'false' : 'true' }} }">
                             <div class="flex items-center mb-4">
                                <input type="checkbox" id="enable_end_time" x-model="hasEndTime" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                <label for="enable_end_time" class="ml-2 block text-sm text-gray-900 font-medium">ระบุเวลาสิ้นสุด (แตกต่างจากเวลาเริ่ม)</label>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">เวลาเริ่ม</label>
                                    <input type="text" name="start_time" value="{{ old('start_time', $activity->start_time->format('Y-m-d H:i')) }}" required 
                                        class="datetime-picker mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div x-show="hasEndTime" x-transition>
                                    <label class="block text-sm font-medium text-gray-700">เวลาสิ้นสุด</label>
                                    <input type="text" name="end_time" value="{{ old('end_time', $activity->end_time->format('Y-m-d H:i')) }}" 
                                        :required="hasEndTime"
                                        class="datetime-picker mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                            </div>
                        </div>



                        <!-- Location -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">สถานที่</label>
                            <input type="text" name="location" value="{{ old('location', $activity->location) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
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
                                                                <input id="team_{{ $teamsA[$i]->id }}" name="target_teams[]" value="{{ $teamsA[$i]->id }}" type="checkbox" 
                                                                    {{ in_array($teamsA[$i]->id, $selectedTeams) ? 'checked' : '' }}
                                                                    class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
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
                                                                <input id="team_{{ $teamsB[$i]->id }}" name="target_teams[]" value="{{ $teamsB[$i]->id }}" type="checkbox" 
                                                                    {{ in_array($teamsB[$i]->id, $selectedTeams) ? 'checked' : '' }}
                                                                    class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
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
                                                            <input id="team_{{ $team->id }}" name="target_teams[]" value="{{ $team->id }}" type="checkbox" 
                                                                {{ in_array($team->id, $selectedTeams) ? 'checked' : '' }}
                                                                class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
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
                                    <input type="checkbox" name="allow_interested" id="allow_interested" value="1" {{ old('allow_interested', $activity->allow_interested) ? 'checked' : '' }} class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                    <label for="allow_interested" class="ml-2 block text-sm text-gray-900">
                                        เปิดรับผู้สนใจเข้าร่วม (Interested Participants)
                                        <p class="text-xs text-gray-500">อนุญาตให้เพิ่มรายชื่อผู้อื่นนอกเหนือจากทีมที่เลือกเข้าสู่กิจกรรมนี้ได้ (โดย Admin)</p>
                                    </label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" name="is_mandatory" id="is_mandatory" value="1" {{ old('is_mandatory', $activity->is_mandatory) ? 'checked' : '' }} class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                    <label for="is_mandatory" class="ml-2 block text-sm text-gray-900">
                                        บังคับเข้าร่วม (กิจกรรมบังคับของทีมนี้)
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.activities.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">ยกเลิก</a>
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">บันทึกการแก้ไข</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Edit Page Loaded');

            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                console.log('Form submit triggered');
                // e.preventDefault(); // Uncomment to stop submission for debugging if needed
                
                // Log form data for inspection
                const formData = new FormData(form);
                for (let [key, value] of formData.entries()) { 
                    console.log(key, value); 
                }
                
                console.log('Sending request to server...');
            });

            // Initialize Flatpickr for Date+Time inputs
            flatpickr(".datetime-picker", {
                enableTime: true,
                dateFormat: "Y-m-d H:i",
                time_24hr: true,
                minuteIncrement: 30, // Force 30 minute steps
                locale: "th",
                altInput: true,
                altFormat: "j F Y, H:i"
            });
        });
    </script>
</x-app-layout>
