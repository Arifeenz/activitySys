<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold mb-6 text-gray-800">รายงานและการส่งออกข้อมูล (Reports & Export)</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Activity Report Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4 text-indigo-700 flex items-center">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        รายงานรายกิจกรรม (Activity Attendance)
                    </h3>
                    <p class="text-sm text-gray-600 mb-6">
                        ส่งออกรายชื่อผู้เข้าร่วม, สถานะการเช็คชื่อ, และหมายเหตุ ของกิจกรรมที่เลือกเป็นไฟล์ CSV
                    </p>
                    
                    <form action="{{ route('admin.reports.activity') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">เลือกกิจกรรม</label>
                            <select name="activity_id" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @foreach($activities as $activity)
                                    <option value="{{ $activity->id }}">
                                        {{ $activity->title }} ({{ $activity->start_time->format('d/m/Y') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex gap-4">
                            <button type="submit" class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition flex justify-center items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                CSV
                            </button>
                            <button type="submit" formaction="{{ route('admin.reports.activity.pdf') }}" class="flex-1 bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition flex justify-center items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                PDF
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Round Stats Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4 text-green-700 flex items-center">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        สรุปผลงานตามรอบ (Performance Stats)
                    </h3>
                    <p class="text-sm text-gray-600 mb-6">
                        ส่งออกสถิติการเข้าร่วมกิจกรรมของพนักงานทุกคนในรอบการประเมินที่เลือก (คิดเป็น %)
                    </p>
                    
                    <form action="{{ route('admin.reports.round') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">เลือกรอบการประเมิน</label>
                            <select name="assessment_round_id" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @foreach($rounds as $round)
                                    <option value="{{ $round->id }}">
                                        {{ $round->round_name }} ({{ $round->start_date->format('d/m/Y') }} - {{ $round->end_date->format('d/m/Y') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex gap-4">
                            <button type="submit" class="flex-1 bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition flex justify-center items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                CSV
                            </button>
                            <button type="submit" formaction="{{ route('admin.reports.round.pdf') }}" class="flex-1 bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition flex justify-center items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                PDF
                            </button>
                        </div>
                    </form>
                </div>
                </div>

                <!-- New Reports Row -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mt-6">
                    <h3 class="text-lg font-semibold mb-6 text-gray-800 border-b pb-2">รายงานเชิงวิเคราะห์ (Analytical Reports)</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- By Team Group -->
                        <a href="{{ route('admin.reports.team_group') }}" class="block p-6 border rounded-lg hover:shadow-md hover:bg-indigo-50 transition group">
                            <h4 class="text-lg font-bold text-indigo-700 group-hover:text-indigo-900 mb-2 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                สรุปตามกลุ่มทีม (Team Group)
                            </h4>
                            <p class="text-gray-600 text-sm">
                                ดูภาพรวมการเข้าร่วมกิจกรรมแยกตามกลุ่มทีม (เช่น กลุ่ม A, กลุ่ม B) เปรียบเทียบ % การเข้าร่วม
                            </p>
                        </a>

                        <!-- By Work Group -->
                        <a href="{{ route('admin.reports.work_group') }}" class="block p-6 border rounded-lg hover:shadow-md hover:bg-indigo-50 transition group">
                            <h4 class="text-lg font-bold text-indigo-700 group-hover:text-indigo-900 mb-2 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                สรุปตามกลุ่มงาน (Work Group)
                            </h4>
                            <p class="text-gray-600 text-sm">
                                ดูภาพรวมแยกตามสายงาน/กลุ่มงาน เพื่อวิเคราะห์การมีส่วนร่วมในแต่ละฝ่าย
                            </p>
                        </a>
                    </div>
                </div>
            </div>
</x-app-layout>
