<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', 'Voucher Makan')</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Alpine.js -->
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <!-- Scripts / Scripts -->
        <script>
            if (localStorage.getItem('dark-mode') === 'true' || (!('dark-mode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        </script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] min-h-screen flex flex-col transition-colors duration-300">
        <!-- Navigation Bar -->
        <nav class="bg-white dark:bg-[#161615] border-b border-[#e3e3e0] dark:border-[#3E3E3A] px-6 py-4">
            <div class="max-w-7xl mx-auto flex justify-between items-center">
                <div class="flex items-center space-x-6">
                    <a href="{{ route('dashboard') }}" class="text-xl font-semibold text-[#1b1b18] dark:text-[#EDEDEC]">
                        Voucher Makan
                    </a>
                </div>
                
                <div class="flex items-center space-x-4">
                    <!-- Dropdown Admin -->
                    <div class="relative" x-data="{ 
                        open: false, 
                        darkMode: localStorage.getItem('dark-mode') === 'true',
                        toggleDarkMode() {
                            this.darkMode = !this.darkMode;
                            localStorage.setItem('dark-mode', this.darkMode);
                            if (this.darkMode) {
                                document.documentElement.classList.add('dark');
                            } else {
                                document.documentElement.classList.remove('dark');
                            }
                        }
                    }">
                        <button @click="open = !open" @click.away="open = false" class="flex items-center space-x-1 text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC] hover:text-blue-600 focus:outline-none cursor-pointer">
                            <span>Admin</span>
                            <svg class="w-4 h-4 transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-56 bg-white dark:bg-[#161615] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-md shadow-lg py-1 z-50">
                            
                            <!-- Dark Mode Toggle Inside Dropdown -->
                            <div class="px-4 py-2 flex items-center justify-between border-b border-[#e3e3e0] dark:border-[#3E3E3A] mb-1">
                                <span class="text-sm text-[#706f6c] dark:text-[#A1A09A]">Mode Gelap</span>
                                <button @click="toggleDarkMode()" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" :class="darkMode ? 'bg-blue-600' : 'bg-gray-200 dark:bg-gray-700'">
                                    <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform" :class="darkMode ? 'translate-x-6' : 'translate-x-1'"></span>
                                </button>
                            </div>

                            <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-[#706f6c] dark:text-[#A1A09A] hover:bg-[#FDFDFC] dark:hover:bg-[#0a0a0a] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC]">
                                Dashboard
                            </a>

                            <a href="{{ route('karyawans.index') }}" class="block px-4 py-2 text-sm text-[#706f6c] dark:text-[#A1A09A] hover:bg-[#FDFDFC] dark:hover:bg-[#0a0a0a] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC]">
                                Kelola Karyawan
                            </a>

                            @can('super-admin')
                                <a href="{{ route('admins.index') }}" class="block px-4 py-2 text-sm text-[#706f6c] dark:text-[#A1A09A] hover:bg-[#FDFDFC] dark:hover:bg-[#0a0a0a] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC]">
                                    Kelola Admin
                                </a>

                                <a href="{{ route('logs.index') }}" class="block px-4 py-2 text-sm text-[#706f6c] dark:text-[#A1A09A] hover:bg-[#FDFDFC] dark:hover:bg-[#0a0a0a] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC]">
                                    Log Aktivitas
                                </a>
                            @endcan

                            <div class="border-t border-[#e3e3e0] dark:border-[#3E3E3A] my-1"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/10 cursor-pointer">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <main class="flex-1 max-w-7xl w-full mx-auto p-6 lg:p-8">
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-md shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-md shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="p-6 text-center text-sm text-[#706f6c] dark:text-[#A1A09A]">
            &copy; {{ date('Y') }} Voucher Makan. Semua hak dilindungi.
        </footer>
    </body>
</html>
