<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('admin.teams.index') }}" class="text-indigo-600 hover:text-indigo-800">← กลับไปหน้ารวมทีม</a>
            </div>
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex flex-col md:flex-row justify-between items-center mb-6 border-b pb-4">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">ทีม: {{ $team->name }}</h2>
                            <p class="text-gray-500 text-sm mt-1">
                                หัวหน้าทีม: 
                                @if($team->leader)
                                    <span class="font-bold text-indigo-600">{{ $team->leader->name }}</span>
                                @else
                                    <span class="text-red-500 italic">-- ยังไม่มี --</span>
                                @endif
                            </p>
                        </div>
                        
                        <!-- Add Member Form -->
                        <div class="mt-4 md:mt-0 w-full md:w-auto">
                            <form action="{{ route('admin.teams.members.add', $team) }}" method="POST" class="flex gap-2">
                                @csrf
                                <select name="user_id" required class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm w-full md:w-64">
                                    <option value="">+ เพิ่มสมาชิก (เลือกจากคนไม่มีทีม)</option>
                                    @foreach($availableUsers as $user)
                                        <option value="{{ $user->id }}">{{ $user->citizen_id }} - {{ $user->name }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded shadow hover:bg-green-700 text-sm whitespace-nowrap">
                                    เพิ่ม
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    @if(session('success'))
                        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">{{ $errors->first() }}</div>
                    @endif

                    <h3 class="text-lg font-semibold mb-3">รายชื่อสมาชิก ({{ $team->members->count() }})</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Citizen ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ชื่อ - นามสกุล</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ตำแหน่ง</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">สถานะ</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">จัดการ</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($team->members as $member)
                                <tr class="{{ $team->leader_id == $member->id ? 'bg-indigo-50' : '' }}">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $member->citizen_id }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                        {{ $member->name }}
                                        @if($team->leader_id == $member->id)
                                            <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-indigo-100 text-indigo-800">Leader</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $member->position }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $member->role }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                        @if($team->leader_id != $member->id)
                                            <form action="{{ route('admin.teams.members.promote', ['team' => $team, 'user' => $member]) }}" method="POST" class="inline-block">
                                                @csrf
                                                <button type="submit" class="text-indigo-600 hover:text-indigo-900" title="ตั้งเป็นหัวหน้าทีม">
                                                    👑 Promote
                                                </button>
                                            </form>
                                        @endif
                                        
                                        <form action="{{ route('admin.teams.members.remove', ['team' => $team, 'user' => $member]) }}" method="POST" class="inline-block" onsubmit="return confirm('นำ {{ $member->name }} ออกจากทีม?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">
                                                นำออก
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                                @if($team->members->isEmpty())
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">ยังไม่มีสมาชิกในทีม</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
