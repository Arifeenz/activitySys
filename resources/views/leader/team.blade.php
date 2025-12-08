<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-2xl font-bold mb-4">ทีมของฉัน</h2>
                    @if(Auth::user()->ledTeam)
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold text-indigo-600 mb-2">ชื่อทีม: {{ Auth::user()->ledTeam->name }}</h3>
                            <p class="text-gray-500">กลุ่ม: {{ Auth::user()->ledTeam->group_name }}</p>
                        </div>

                        <!-- Leader Info -->
                        <div class="bg-indigo-50 border border-indigo-100 rounded-lg p-4 mb-6 flex items-center gap-4">
                            <div class="bg-indigo-100 p-3 rounded-full text-indigo-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-900">{{ Auth::user()->name }}</h4>
                                <p class="text-sm text-indigo-700 font-semibold">หัวหน้าทีม (Leader)</p>
                                <p class="text-xs text-gray-500">{{ Auth::user()->position ?? 'ไม่ระบุตำแหน่ง' }}</p>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ชื่อ-นามสกุล</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ตำแหน่ง</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">กลุ่มงาน</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse(Auth::user()->ledTeam->members as $member)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $member->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $member->citizen_id }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $member->position ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $member->work_group ?? '-' }}
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-4 text-center text-gray-500">ไม่มีสมาชิกในทีม</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="bg-yellow-50 text-yellow-700 p-4 rounded">
                            คุณไม่ได้เป็นหัวหน้าทีมใดๆ ในขณะนี้
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
