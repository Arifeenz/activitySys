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

                        <!-- Date Selection -->
                        <div class="bg-blue-50 p-4 rounded-md border border-blue-200" x-data="{ multiDay: false }">
                            <div class="flex items-center mb-4">
                                <label class="flex items-center space-x-2 cursor-pointer">
                                    <input type="checkbox" x-model="multiDay" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <span class="text-sm font-medium text-gray-700">กิจกรรมมีหลายวัน? (ระบุวันสิ้นสุด)</span>
                                </label>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">วันที่เริ่มกิจกรรม</label>
                                    <input type="text" name="start_date" id="start_date" required 
                                        class="thai-datepicker mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        placeholder="เลือกวัน (วว/ดด/ปปปป)">
                                </div>
                                <div x-show="multiDay" style="display: none;">
                                    <label class="block text-sm font-medium text-gray-700">วันที่สิ้นสุดกิจกรรม</label>
                                    <input type="text" name="end_date" id="end_date"
                                        class="thai-datepicker mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        placeholder="เลือกวัน (วว/ดด/ปปปป)">
                                </div>
                            </div>
                        </div>

                        <!-- Location & Max -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">สถานที่</label>
                                <input type="text" name="location" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">จำนวนรับสูงสุด (คน)</label>
                                <input type="number" name="max_participants" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="ว่างไว้หากไม่จำกัด">
                            </div>
                        </div>

                        <!-- Targeting -->
                        <div class="bg-gray-50 p-4 rounded-md border border-gray-200">
                            <h3 class="font-bold text-gray-700 mb-2">การระบุกลุ่มเป้าหมาย</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">เลือกทีม (Target Teams)</label>
                                    <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                                        @foreach($teams as $team)
                                            <div class="flex items-center">
                                                <input id="team_{{ $team->id }}" name="target_teams[]" value="{{ $team->id }}" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                                <label for="team_{{ $team->id }}" class="ml-2 block text-sm text-gray-900">
                                                    {{ $team->name }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">* หากไม่เลือกเลย จะหมายถึง Public (ทุกคนเข้าร่วมได้)</p>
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
                flatpickr(".thai-datepicker", {
                    locale: "th",
                    dateFormat: "Y-m-d", 
                    altInput: true,
                    // altFormat: "j F Y", 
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
