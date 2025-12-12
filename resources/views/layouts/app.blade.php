<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Activity Manager') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Flatpickr (for Thai Date) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/th.js"></script>
</head>
<body class="font-thai antialiased bg-gray-50 text-slate-800">
    <div class="min-h-screen flex flex-col">
        <!-- Navigation (Placeholder) -->
        <!-- Navigation -->
        @auth
        <nav x-data="{ open: false }" class="bg-white border-b border-gray-200">
            <!-- Primary Navigation Menu -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <!-- Logo -->
                        <div class="shrink-0 flex items-center">
                            <a href="{{ route('dashboard') }}" class="text-xl font-bold text-indigo-600">
                                ActivitySys
                            </a>
                        </div>

                        <!-- Navigation Links -->
                        <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('dashboard') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium">
                                Dashboard
                            </a>
                            <a href="{{ route('calendar.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('calendar.*') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium">
                                ปฏิทิน
                            </a>

                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('admin.users.*') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium">
                                    จัดการสมาชิก
                                </a>
                                <a href="{{ route('admin.teams.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('admin.teams.*') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium">
                                    จัดการทีม
                                </a>
                                <a href="{{ route('admin.activities.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('admin.activities.*') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium">
                                    กิจกรรม
                                </a>
                                <a href="{{ route('admin.assessment_rounds.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('admin.assessment_rounds.*') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium">
                                    รอบการประเมิน
                                </a>
                                <a href="{{ route('admin.attendance.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('admin.attendance.*') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium">
                                    ตรวจสอบเช็คชื่อ
                                </a>
                                <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('admin.reports.*') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium">
                                    รายงาน
                                </a>
                            @endif

                            @if(Auth::user()->role === 'leader')
                                <a href="{{ route('leader.team') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('leader.team') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium">
                                    ทีมของฉัน
                                </a>
                                <a href="{{ route('leader.activities') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('leader.activities') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium">
                                    กิจกรรม
                                </a>
                                <a href="{{ route('leader.attendance') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('leader.attendance') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium">
                                    เช็คชื่อ
                                </a>
                            @endif

                            @if(Auth::user()->role === 'user')
                                <a href="{{ route('profile.show') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('profile.show') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium">
                                    โปรไฟล์
                                </a>
                                <a href="{{ route('user.activities') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('user.activities') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium">
                                    กิจกรรมของฉัน
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- Settings Dropdown (Desktop) -->
                    <div class="hidden sm:flex sm:items-center sm:ml-6">
                        <div class="flex items-center gap-4">
                            <div class="text-sm text-gray-600">
                                {{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role) }})
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-sm text-red-600 hover:text-red-900 underline">
                                    ออกจากระบบ
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Hamburger -->
                    <div class="-mr-2 flex items-center sm:hidden">
                        <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Responsive Navigation Menu -->
            <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
                <div class="pt-2 pb-3 space-y-1">
                    <a href="{{ route('dashboard') }}" class="block w-full pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('dashboard') ? 'border-indigo-400 text-indigo-700 bg-indigo-50' : 'border-transparent text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300' }} text-base font-medium">
                        Dashboard
                    </a>
                    <a href="{{ route('calendar.index') }}" class="block w-full pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('calendar.*') ? 'border-indigo-400 text-indigo-700 bg-indigo-50' : 'border-transparent text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300' }} text-base font-medium">
                        ปฏิทิน
                    </a>

                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.users.index') }}" class="block w-full pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('admin.users.*') ? 'border-indigo-400 text-indigo-700 bg-indigo-50' : 'border-transparent text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300' }} text-base font-medium">
                            จัดการสมาชิก
                        </a>
                        <a href="{{ route('admin.teams.index') }}" class="block w-full pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('admin.teams.*') ? 'border-indigo-400 text-indigo-700 bg-indigo-50' : 'border-transparent text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300' }} text-base font-medium">
                            จัดการทีม
                        </a>
                        <a href="{{ route('admin.activities.index') }}" class="block w-full pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('admin.activities.*') ? 'border-indigo-400 text-indigo-700 bg-indigo-50' : 'border-transparent text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300' }} text-base font-medium">
                            กิจกรรม
                        </a>
                        <a href="{{ route('admin.assessment_rounds.index') }}" class="block w-full pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('admin.assessment_rounds.*') ? 'border-indigo-400 text-indigo-700 bg-indigo-50' : 'border-transparent text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300' }} text-base font-medium">
                            รอบการประเมิน
                        </a>
                        <a href="{{ route('admin.attendance.index') }}" class="block w-full pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('admin.attendance.*') ? 'border-indigo-400 text-indigo-700 bg-indigo-50' : 'border-transparent text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300' }} text-base font-medium">
                            ตรวจสอบเช็คชื่อ
                        </a>
                        <a href="{{ route('admin.reports.index') }}" class="block w-full pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('admin.reports.*') ? 'border-indigo-400 text-indigo-700 bg-indigo-50' : 'border-transparent text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300' }} text-base font-medium">
                            รายงาน
                        </a>
                    @endif

                    @if(Auth::user()->role === 'leader')
                        <a href="{{ route('leader.team') }}" class="block w-full pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('leader.team') ? 'border-indigo-400 text-indigo-700 bg-indigo-50' : 'border-transparent text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300' }} text-base font-medium">
                            ทีมของฉัน
                        </a>
                        <a href="{{ route('leader.activities') }}" class="block w-full pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('leader.activities') ? 'border-indigo-400 text-indigo-700 bg-indigo-50' : 'border-transparent text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300' }} text-base font-medium">
                            กิจกรรม
                        </a>
                        <a href="{{ route('leader.attendance') }}" class="block w-full pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('leader.attendance') ? 'border-indigo-400 text-indigo-700 bg-indigo-50' : 'border-transparent text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300' }} text-base font-medium">
                            เช็คชื่อ
                        </a>
                    @endif

                    @if(Auth::user()->role === 'user')
                        <a href="{{ route('profile.show') }}" class="block w-full pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('profile.show') ? 'border-indigo-400 text-indigo-700 bg-indigo-50' : 'border-transparent text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300' }} text-base font-medium">
                            โปรไฟล์
                        </a>
                        <a href="{{ route('user.activities') }}" class="block w-full pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('user.activities') ? 'border-indigo-400 text-indigo-700 bg-indigo-50' : 'border-transparent text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300' }} text-base font-medium">
                            กิจกรรมของฉัน
                        </a>
                    @endif
                </div>

                <!-- Responsive Settings Options -->
                <div class="pt-4 pb-1 border-t border-gray-200">
                    <div class="px-4">
                        <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                        <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }} ({{ ucfirst(Auth::user()->role) }})</div>
                    </div>

                    <div class="mt-3 space-y-1">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" class="block w-full pl-3 pr-4 py-2 border-l-4 border-transparent text-left text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300">
                                ออกจากระบบ
                            </a>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
        @endauth

        <!-- Page Content -->
        <main class="flex-grow">
            {{ $slot }}
        </main>

        <footer class="bg-white border-t border-gray-200 py-4 mt-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-gray-500 text-sm">
                &copy; {{ date('Y') }} Employee Activity Management System.
            </div>
        </footer>
    </div>
</body>
</html>
