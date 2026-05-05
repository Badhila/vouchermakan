@extends('layouts.app')

@section('title', 'Kelola Admin - Voucher Makan')

@section('content')
<div class="bg-white dark:bg-[#161615] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-lg shadow-sm">
    <div class="px-6 py-4 border-b border-[#e3e3e0] dark:border-[#3E3E3A] flex justify-between items-center">
        <h2 class="text-xl font-semibold text-[#1b1b18] dark:text-[#EDEDEC]">Daftar Admin</h2>
        <a href="{{ route('admins.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md shadow-sm transition-colors">
            + Tambah Admin
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#FDFDFC] dark:bg-[#0a0a0a]">
                    <th class="px-6 py-3 text-sm font-semibold text-[#1b1b18] dark:text-[#EDEDEC] border-b border-[#e3e3e0] dark:border-[#3E3E3A]">Nama</th>
                    <th class="px-6 py-3 text-sm font-semibold text-[#1b1b18] dark:text-[#EDEDEC] border-b border-[#e3e3e0] dark:border-[#3E3E3A]">Username</th>
                    <th class="px-6 py-3 text-sm font-semibold text-[#1b1b18] dark:text-[#EDEDEC] border-b border-[#e3e3e0] dark:border-[#3E3E3A]">Email</th>
                    <th class="px-6 py-3 text-sm font-semibold text-[#1b1b18] dark:text-[#EDEDEC] border-b border-[#e3e3e0] dark:border-[#3E3E3A] text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e3e0] dark:border-[#3E3E3A]">
                @foreach ($admins as $admin)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/10">
                    <td class="px-6 py-4 text-sm text-[#706f6c] dark:text-[#A1A09A]">{{ $admin->name }}</td>
                    <td class="px-6 py-4 text-sm text-[#706f6c] dark:text-[#A1A09A]">{{ $admin->username }}</td>
                    <td class="px-6 py-4 text-sm text-[#706f6c] dark:text-[#A1A09A]">{{ $admin->email }}</td>
                    <td class="px-6 py-4 text-sm text-right space-x-2">
                        <a href="{{ route('admins.edit', $admin) }}" class="text-blue-600 hover:text-blue-900 font-medium">Edit</a>
                        <form action="{{ route('admins.destroy', $admin) }}" method="POST" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900 font-medium" onclick="return confirm('Apakah Anda yakin ingin menghapus admin ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
