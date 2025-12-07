<x-app-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-xl font-bold mb-4">ข้อมูลส่วนตัว</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">รหัสบัตรประชาชน</label>
                            <div class="mt-1 text-lg font-medium text-gray-900">{{ Auth::user()->citizen_id }}</div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">ชื่อ-นามสกุล</label>
                            <div class="mt-1 text-lg font-medium text-gray-900">{{ Auth::user()->name }}</div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">ตำแหน่ง</label>
                            <div class="mt-1 text-lg font-medium text-gray-900">{{ Auth::user()->position ?? '-' }}</div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">กลุ่มงาน</label>
                            <div class="mt-1 text-lg font-medium text-gray-900">{{ Auth::user()->work_group ?? '-' }}</div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">ศาสนา</label>
                            <div class="mt-1 text-lg font-medium text-gray-900">{{ Auth::user()->religion ?? '-' }}</div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">สถานะ</label>
                            <div class="mt-1 text-lg font-medium text-gray-900 capitalize">{{ ucfirst(Auth::user()->role) }}</div>
                        </div>
                        
                        <div class="md:col-span-2">
                             <label class="block text-sm font-medium text-gray-500">ทีมสังกัด</label>
                             @if(Auth::user()->team)
                                <div class="mt-1 text-lg font-medium text-indigo-600">{{ Auth::user()->team->name }} ({{ Auth::user()->team->group_name }})</div>
                                <div class="text-sm text-gray-500">หัวหน้าทีม: {{ Auth::user()->team->leader->name ?? 'ไม่ระบุ' }}</div>
                             @else
                                <div class="mt-1 text-lg text-gray-500">ไม่มีสังกัดทีม</div>
                             @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
