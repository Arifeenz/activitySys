<x-app-layout>
    <div class="py-12" x-data="{ activeTab: 'A' }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Search & Create Header -->
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                        <h2 class="text-2xl font-bold whitespace-nowrap">จัดการทีม (Teams)</h2>
                        
                        <div class="flex flex-col md:flex-row gap-4 w-full md:w-auto">
                            <!-- Search Form -->
                            <form action="{{ route('admin.teams.index') }}" method="GET" class="flex gap-2 w-full md:w-auto">
                                <input type="text" name="search" value="{{ $search }}" placeholder="ค้นหาทีม หรือ ชื่อคน..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <button type="submit" class="bg-gray-600 text-white px-4 py-2 rounded shadow hover:bg-gray-700 text-sm whitespace-nowrap">
                                    🔍 ค้นหา
                                </button>
                                @if($search)
                                    <a href="{{ route('admin.teams.index') }}" class="bg-gray-200 text-gray-700 px-3 py-2 rounded shadow hover:bg-gray-300 text-sm flex items-center">Reset</a>
                                @endif
                            </form>

                            <!-- Create Form -->
                            <form action="{{ route('admin.teams.store') }}" method="POST" class="flex gap-2 w-full md:w-auto border-l pl-4 md:pl-4 border-gray-300">
                                @csrf
                                <input type="text" name="name" placeholder="ชื่อทีมใหม่..." required class="w-full md:w-48 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700 text-sm whitespace-nowrap">
                                    + สร้าง
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    @if(session('success'))
                        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
                    @endif

                    <!-- Search Results (Users) -->
                    @if($search && $foundUsers->isNotEmpty())
                        <div class="mb-8 border border-indigo-200 rounded-lg p-4 bg-indigo-50">
                            <h3 class="font-bold text-indigo-800 mb-2">ผลการค้นหาบุคลากร: "{{ $search }}"</h3>
                            <ul class="space-y-2">
                                @foreach($foundUsers as $user)
                                    <li class="flex justify-between items-center bg-white p-2 rounded shadow-sm">
                                        <span>
                                            <span class="font-semibold">{{ $user->name }}</span> ({{ $user->citizen_id }})
                                        </span>
                                        @if($user->team)
                                            <span class="text-sm text-green-600">
                                                อยู่ทีม: <a href="{{ route('admin.teams.show', $user->team) }}" class="underline font-bold">{{ $user->team->name }}</a>
                                                (Group {{ $user->team->group_name }})
                                            </span>
                                        @else
                                            <span class="text-sm text-red-500 font-bold">ยังไม่มีทีมสังกัด</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Tabs -->
                    <div class="border-b border-gray-200 mb-4">
                        <nav class="-mb-px flex space-x-8 overflow-x-auto" aria-label="Tabs">
                            @php
                                $tabs = [
                                    'A' => 'Group A', 
                                    'B' => 'Group B', 
                                    'Executives' => 'กลุ่มผู้บริหาร', 
                                    'Support' => 'กลุ่มสนับสนุน', 
                                    'Other' => 'Group Other'
                                ];
                            @endphp
                            @foreach($tabs as $key => $label)
                                <button 
                                    @click="activeTab = '{{ $key }}'"
                                    :class="activeTab === '{{ $key }}' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                                    class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                                    {{ $label }}
                                </button>
                            @endforeach
                        </nav>
                    </div>

                    <!-- Teams Grid -->
                    @foreach($tabs as $groupKey => $groupLabel)
                        <div x-show="activeTab === '{{ $groupKey }}'" style="display: none;">
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                @php
                                    $teamsInGroup = $groupedTeams->get($groupKey, collect());
                                @endphp
                                
                                @foreach($teamsInGroup as $team)
                                    <div class="border rounded-lg p-5 shadow-sm hover:shadow-md transition bg-gray-50">
                                        <div class="flex justify-between items-start mb-4">
                                            <h3 class="text-xl font-bold text-gray-800">{{ $team->name }}</h3>
                                            <span class="text-xs font-semibold bg-gray-200 text-gray-700 px-2 py-1 rounded-full">
                                                {{ $team->members_count }} คน
                                            </span>
                                        </div>
                                        
                                        <div class="mb-4 text-sm text-gray-600">
                                            <span class="font-semibold">หัวหน้าทีม:</span>
                                            @if($team->leader)
                                                <span class="text-indigo-600">{{ $team->leader->name }}</span>
                                            @else
                                                <span class="text-red-400 italic">-- ยังไม่ระบุ --</span>
                                            @endif
                                        </div>

                                        <div class="flex justify-end gap-2 mt-auto">
                                            <a href="{{ route('admin.teams.show', $team) }}" class="text-sm bg-white border border-gray-300 text-gray-700 px-3 py-1 rounded hover:bg-gray-100">
                                                จัดการสมาชิก
                                            </a>
                                            <a href="{{ route('admin.teams.edit', $team) }}" class="text-sm text-indigo-600 hover:text-indigo-900 px-2 py-1">
                                                แก้ไข
                                            </a>
                                            <form action="{{ route('admin.teams.destroy', $team) }}" method="POST" onsubmit="return confirm('ยืนยันลบทีม {{ $team->name }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-sm text-red-600 hover:text-red-900 px-2 py-1">
                                                    ลบ
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                                
                                @if($teamsInGroup->isEmpty())
                                    <div class="col-span-1 md:col-span-2 lg:col-span-3 text-center py-10 text-gray-400 bg-gray-50 border border-dashed rounded-lg">
                                        ไม่มีข้อมูลทีมในกลุ่ม {{ $groupKey }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                    
                    @if($groupedTeams->isEmpty())
                        <div class="text-center py-10 text-gray-500">
                            ไม่พบข้อมูลทีม
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
