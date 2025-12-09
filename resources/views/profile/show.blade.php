<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- User Info Section -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <h2 class="text-lg font-medium text-gray-900">
                        {{ __('ข้อมูลส่วนตัว') }}
                    </h2>

                    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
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

            <!-- Update Password Section -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <h2 class="text-lg font-medium text-gray-900">
                        {{ __('เปลี่ยนรหัสผ่าน') }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-600">
                        {{ __('ตรวจสอบให้แน่ใจว่ารหัสผ่านของคุณมีความปลอดภัยและยาวอย่างน้อย 8 ตัวอักษร') }}
                    </p>

                    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
                        @csrf
                        @method('put')

                        <div>
                            <label for="current_password" class="block text-sm font-medium text-gray-700">รหัสผ่านปัจจุบัน</label>
                            <input type="password" name="current_password" id="current_password" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" autocomplete="current-password">
                            @error('current_password')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">รหัสผ่านใหม่</label>
                            <input type="password" name="password" id="password" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" autocomplete="new-password">
                            @error('password')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">ยืนยันรหัสผ่านใหม่</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" autocomplete="new-password">
                            @error('password_confirmation')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                {{ __('บันทึก') }}
                            </button>

                            @if (session('status') === 'password-updated')
                                <p
                                    x-data="{ show: true }"
                                    x-show="show"
                                    x-transition
                                    x-init="setTimeout(() => show = false, 2000)"
                                    class="text-sm text-gray-600"
                                >{{ __('เรียบร้อย.') }}</p>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
