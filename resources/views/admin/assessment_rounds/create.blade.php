<x-app-layout>
    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-xl font-bold mb-4">สร้างรอบการประเมิน</h2>
                    <form action="{{ route('admin.assessment_rounds.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700">ปีงบประมาณ (พ.ศ.)</label>
                            <input type="number" name="year_be" value="{{ date('Y') + 543 }}" min="2500" max="3000" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <p class="text-xs text-gray-500 mt-1">ระบบจะสร้าง 2 รอบอัตโนมัติ: รอบที่ 1 (ต.ค.-มี.ค.) และ รอบที่ 2 (เม.ย.-ก.ย.)</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">เกณฑ์จำนวนกิจกรรมขั้นต่ำ (ต่อรอบ)</label>
                            <input type="number" name="min_activity_count" value="10" min="0" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.assessment_rounds.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">ยกเลิก</a>
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">บันทึก</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
