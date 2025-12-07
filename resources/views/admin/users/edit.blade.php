<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-2xl font-bold mb-6">แก้ไขข้อมูลบุคลากร: {{ $user->name }}</h2>

                    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">เลขบัตรประชาชน (Login ID)</label>
                                <input type="text" name="citizen_id" required value="{{ $user->citizen_id }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">ชื่อ-สกุล</label>
                                <input type="text" name="name" required value="{{ $user->name }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">เปลี่ยนรหัสผ่าน (ถ้าต้องการ)</label>
                                <input type="password" name="password" 
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <p class="text-xs text-gray-500 mt-1">* เว้นว่างไว้หากไม่ต้องการเปลี่ยน</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">ตำแหน่ง</label>
                                <input type="text" name="position" value="{{ $user->position }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">กลุ่มงาน</label>
                                <input type="text" name="work_group" value="{{ $user->work_group }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">ศาสนา</label>
                                <input type="text" name="religion" value="{{ $user->religion }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">ทีม/สังกัด</label>
                                <select name="team_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">-- ไม่มีทีม --</option>
                                    @foreach($teams as $team)
                                        <option value="{{ $team->id }}" {{ $user->team_id == $team->id ? 'selected' : '' }}>
                                            {{ $team->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">สิทธิ์การใช้งาน (Role)</label>
                                <select name="role" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User (ผู้ใช้งานทั่วไป)</option>
                                    <option value="leader" {{ $user->role == 'leader' ? 'selected' : '' }}>Leader (หัวหน้าทีม)</option>
                                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin (ผู้ดูแลระบบ)</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">ยกเลิก</a>
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">อัปเดตข้อมูล</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
