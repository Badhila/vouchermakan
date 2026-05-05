@extends('layouts.app')

@section('title', 'Edit Admin - Voucher Makan')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white dark:bg-[#161615] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-[#e3e3e0] dark:border-[#3E3E3A]">
            <h2 class="text-xl font-semibold text-[#1b1b18] dark:text-[#EDEDEC]">Edit Admin: {{ $admin->name }}</h2>
        </div>

        <form action="{{ route('admins.update', $admin) }}" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC] mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $admin->name) }}" required 
                    class="w-full px-3 py-2 bg-white dark:bg-[#0a0a0a] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 text-sm">
                @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC] mb-1">Username</label>
                <input type="text" name="username" value="{{ old('username', $admin->username) }}" required 
                    class="w-full px-3 py-2 bg-white dark:bg-[#0a0a0a] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 text-sm">
                @error('username') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC] mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $admin->email) }}" required 
                    class="w-full px-3 py-2 bg-white dark:bg-[#0a0a0a] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 text-sm">
                @error('email') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-4 border-t border-[#e3e3e0] dark:border-[#3E3E3A]">
                <p class="text-xs text-gray-500 mb-4 italic">Kosongkan jika tidak ingin mengubah password.</p>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC] mb-1">Password Baru</label>
                        <input type="password" name="password" 
                            class="w-full px-3 py-2 bg-white dark:bg-[#0a0a0a] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 text-sm">
                        @error('password') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC] mb-1">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" 
                            class="w-full px-3 py-2 bg-white dark:bg-[#0a0a0a] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 text-sm">
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <a href="{{ route('admins.index') }}" class="px-4 py-2 text-sm font-medium text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC]">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md shadow-sm transition-colors">
                    Perbarui Admin
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
