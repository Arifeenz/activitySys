<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-2xl font-bold mb-6">แก้ไขกิจกรรม: {{ $activity->title }}</h2>
                    
                    <form action="{{ route('admin.activities.update', $activity) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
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
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">เวลาเริ่ม</label>
                                <input type="datetime-local" name="start_time" value="{{ old('start_time', $activity->start_time->format('Y-m-d\TH:i')) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">เวลาสิ้นสุด</label>
                                <input type="datetime-local" name="end_time" value="{{ old('end_time', $activity->end_time->format('Y-m-d\TH:i')) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                        </div>

                        <!-- Location & Max -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">สถานที่</label>
                                <input type="text" name="location" value="{{ old('location', $activity->location) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">จำนวนรับสูงสุด (คน)</label>
                                <input type="number" name="max_participants" value="{{ old('max_participants', $activity->max_participants) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="ว่างไว้หากไม่จำกัด">
                            </div>
                        </div>

                        <!-- Targeting -->
                        <div class="bg-gray-50 p-4 rounded-md border border-gray-200">
                            <h3 class="font-bold text-gray-700 mb-2">การระบุกลุ่มเป้าหมาย</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">เฉพาะทีม (Target Team)</label>
                                    <select name="target_team_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">-- ไม่ระบุ (Public ทุกคนเข้าได้) --</option>
                                        @foreach($teams as $team)
                                            <option value="{{ $team->id }}" {{ old('target_team_id', $activity->target_team_id) == $team->id ? 'selected' : '' }}>
                                                {{ $team->name }}
                                            </option>
                                        @endforeach
                                    </select>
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
</x-app-layout>
