<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Daftar Admin - Voucher Makan</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Scripts -->
        <script>
            if (localStorage.getItem('dark-mode') === 'true' || (!('dark-mode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        </script>

        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">
        <main class="w-full lg:max-w-4xl max-w-[335px]">
            <div class="bg-white dark:bg-[#161615] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-lg p-6 lg:p-8 shadow-sm">
                <!-- Logo / Header -->
                <div class="text-center mb-6">
                    <h1 class="text-2xl font-semibold text-[#1b1b18] dark:text-[#EDEDEC]">
                        Voucher Makan
                    </h1>
                    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] mt-1">
                        Daftarkan Admin Baru
                    </p>
                </div>

                <!-- Register Form -->
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Name -->
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC] mb-1">
                            Nama Lengkap
                        </label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            class="w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-md bg-white dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-blue-300 focus:ring focus:ring-blue-300/20"
                            placeholder="Nama Lengkap"
                        >
                        @error('name')
                            <p class="text-sm text-[#F53003] dark:text-[#F61500] mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Username -->
                    <div class="mb-4">
                        <label for="username" class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC] mb-1">
                            Username
                        </label>
                        <input
                            id="username"
                            name="username"
                            type="text"
                            value="{{ old('username') }}"
                            required
                            class="w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-md bg-white dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-blue-300 focus:ring focus:ring-blue-300/20"
                            placeholder="username"
                        >
                        @error('username')
                            <p class="text-sm text-[#F53003] dark:text-[#F61500] mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <label for="password" class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC] mb-1">
                            Password Admin Baru
                        </label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            class="w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-md bg-white dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-blue-300 focus:ring focus:ring-blue-300/20"
                            placeholder="••••••••"
                        >
                        @error('password')
                            <p class="text-sm text-[#F53003] dark:text-[#F61500] mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-4">
                        <label for="password_confirmation" class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC] mb-1">
                            Konfirmasi Password Admin Baru
                        </label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            required
                            class="w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-md bg-white dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-blue-300 focus:ring focus:ring-blue-300/20"
                            placeholder="••••••••"
                        >
                    </div>

                    <!-- Super Admin Password -->
                    <div class="mb-6">
                        <label for="super_admin_password" class="block text-sm font-medium text-[#F53003] dark:text-[#F61500] mb-1">
                            Password Super Admin (Untuk Konfirmasi)
                        </label>
                        <input
                            id="super_admin_password"
                            name="super_admin_password"
                            type="password"
                            required
                            class="w-full px-4 py-2 border border-[#F53003] dark:border-[#F61500] rounded-md bg-white dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-red-300 focus:ring focus:ring-red-300/20"
                            placeholder="Konfirmasi dengan password Super Admin"
                        >
                        @error('super_admin_password')
                            <p class="text-sm text-[#F53003] dark:text-[#F61500] mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="w-full bg-[#1b1b18] dark:bg-[#EDEDEC] text-white dark:text-[#0a0a0a] font-medium py-2.5 px-4 rounded-md hover:bg-black dark:hover:bg-white transition-colors duration-150"
                    >
                        Daftar
                    </button>
                </form>

                <div class="mt-4 text-center">
                    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="text-[#1b1b18] dark:text-[#EDEDEC] hover:underline underline-offset-4 font-medium">
                            Masuk
                        </a>
                    </p>
                </div>
            </div>
        </main>
    </body>
</html>
