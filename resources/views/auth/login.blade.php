<x-app-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-100 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-xl shadow-lg">
            <div>
                <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                    เข้าสู่ระบบ
                </h2>
                <div class="mt-4 flex justify-center gap-2">
                    <button onclick="quickLogin('admin', 'password')" type="button" class="px-3 py-1 bg-red-100 text-red-800 text-xs rounded hover:bg-red-200">Admin</button>
                    <button onclick="quickLogin('leader1', '123456')" type="button" class="px-3 py-1 bg-blue-100 text-blue-800 text-xs rounded hover:bg-blue-200">Leader</button>
                    <button onclick="quickLogin('user1', '123456')" type="button" class="px-3 py-1 bg-green-100 text-green-800 text-xs rounded hover:bg-green-200">User</button>
                </div>
                <script>
                    function quickLogin(id, pass) {
                        document.getElementById('citizen_id').value = id;
                        document.getElementById('password').value = pass;
                    }
                </script>
            </div>
            <form class="mt-8 space-y-6" action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="rounded-md shadow-sm -space-y-px">
                    <div class="mb-4">
                        <label for="citizen_id" class="block text-sm font-medium text-gray-700">เลขบัตรประชาชน</label>
                        <input id="citizen_id" name="citizen_id" type="text" autocomplete="username" required 
                            class="appearance-none rounded-md relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 sm:text-sm" 
                            placeholder="กรอกเลขบัตร 13 หลัก">
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">รหัสผ่าน</label>
                        <input id="password" name="password" type="password" autocomplete="current-password" required 
                            class="appearance-none rounded-md relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 sm:text-sm" 
                            placeholder="รหัสผ่าน (ค่าเริ่มต้น 123456)">
                    </div>
                </div>

                @if ($errors->any())
                    <div class="text-red-500 text-sm text-center">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="remember" class="ml-2 block text-sm text-gray-900">
                            จำการเข้าสู่ระบบ
                        </label>
                    </div>
                </div>

                <div>
                    <button type="submit" class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out transform hover:-translate-y-1">
                        เข้าสู่ระบบ
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
