@extends('layouts.app')

@section('title', 'Daftar Karyawan - Voucher Makan')

@section('content')
    <div x-data="{ 
        editingId: null, 
        newVouchers: 0,
        showResetConfirm: false,
        confirmingDeleteId: null,
        
        startEdit(id, current) {
            this.editingId = id;
            this.newVouchers = current;
            this.confirmingDeleteId = null;
        },
        
        cancelEdit() {
            this.editingId = null;
        },

        startDelete(id) {
            this.confirmingDeleteId = id;
            this.editingId = null;
        }
    }">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-2xl font-semibold text-[#1b1b18] dark:text-[#EDEDEC]">
                    Daftar Karyawan
                </h2>
                <p class="text-[#706f6c] dark:text-[#A1A09A]">
                    Kelola data karyawan Anda di sini.
                </p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('karyawans.create') }}" class="bg-[#1b1b18] dark:bg-[#EDEDEC] text-white dark:text-[#0a0a0a] px-4 py-2 rounded-md text-sm font-medium hover:bg-black dark:hover:bg-white transition-colors">
                    Tambah Karyawan
                </a>
            </div>
        </div>

        @if($errors->has('admin_password'))
            <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-md text-sm">
                {{ $errors->first('admin_password') }}
            </div>
        @endif

        <div class="bg-white dark:bg-[#161615] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-lg shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#FDFDFC] dark:bg-[#0a0a0a]">
                            <th class="px-6 py-3 text-sm font-medium text-[#706f6c] dark:text-[#A1A09A] border-b border-[#e3e3e0] dark:border-[#3E3E3A]">NIK</th>
                            <th class="px-6 py-3 text-sm font-medium text-[#706f6c] dark:text-[#A1A09A] border-b border-[#e3e3e0] dark:border-[#3E3E3A]">Nama</th>
                            <th class="px-6 py-3 text-sm font-medium text-[#706f6c] dark:text-[#A1A09A] border-b border-[#e3e3e0] dark:border-[#3E3E3A]">RFID</th>
                            <th class="px-6 py-3 text-sm font-medium text-[#706f6c] dark:text-[#A1A09A] border-b border-[#e3e3e0] dark:border-[#3E3E3A]">Voucher</th>
                            <th class="px-6 py-3 text-sm font-medium text-[#706f6c] dark:text-[#A1A09A] border-b border-[#e3e3e0] dark:border-[#3E3E3A] text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#e3e3e0] dark:divide-[#3E3E3A]">
                        @forelse ($karyawans as $karyawan)
                            <tr>
                                <td class="px-6 py-4 text-sm text-[#1b1b18] dark:text-[#EDEDEC]">{{ $karyawan->nik }}</td>
                                <td class="px-6 py-4 text-sm text-[#1b1b18] dark:text-[#EDEDEC] font-medium">{{ $karyawan->nama }}</td>
                                <td class="px-6 py-4 text-sm text-[#1b1b18] dark:text-[#EDEDEC] font-mono">{{ $karyawan->rfid }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="flex items-center space-x-2">
                                        <!-- Display Mode -->
                                        <div x-show="editingId !== {{ $karyawan->id }}" class="flex items-center">
                                            @if(auth()->user()->isSuperAdmin())
                                                <span @click="startEdit({{ $karyawan->id }}, {{ $karyawan->vouchers }})" 
                                                      class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 cursor-pointer hover:bg-blue-200 transition-colors"
                                                      title="Klik untuk ubah jumlah voucher">
                                                    {{ $karyawan->vouchers }}
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    {{ $karyawan->vouchers }}
                                                </span>
                                            @endif
                                        </div>

                                        <!-- Edit Mode -->
                                        @if(auth()->user()->isSuperAdmin())
                                            <div x-show="editingId === {{ $karyawan->id }}" class="flex flex-col space-y-1 py-1" x-cloak>
                                                <form action="{{ route('karyawans.update-vouchers', $karyawan) }}" method="POST" class="flex flex-col space-y-1">
                                                    @csrf
                                                    @method('PATCH')
                                                    <div class="flex items-center space-x-1">
                                                        <input type="number" name="vouchers" x-model="newVouchers" class="w-16 px-2 py-0.5 text-xs border border-blue-300 rounded focus:outline-none focus:ring-1 focus:ring-blue-300 dark:bg-[#0a0a0a] dark:text-[#EDEDEC]">
                                                        <button type="submit" class="text-green-600 hover:text-green-700 font-bold p-1 cursor-pointer" title="Simpan">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                        </button>
                                                        <button type="button" @click="cancelEdit()" class="text-red-600 hover:text-red-700 font-bold p-1 cursor-pointer" title="Batal">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                        </button>
                                                    </div>
                                                    <input type="password" name="admin_password" placeholder="Pass Admin" required class="w-24 px-2 py-0.5 text-[10px] border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-blue-300 dark:bg-[#0a0a0a] dark:text-[#EDEDEC]">
                                                </form>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-right">
                                    <div class="flex items-center justify-end space-x-2">
                                        @if(auth()->user()->isSuperAdmin())
                                            <div x-show="confirmingDeleteId !== {{ $karyawan->id }}" class="flex items-center space-x-2">
                                                <a href="{{ route('karyawans.edit', $karyawan) }}" class="text-blue-600 hover:underline font-medium">Edit</a>
                                                <button @click="startDelete({{ $karyawan->id }})" class="text-red-600 hover:underline font-medium cursor-pointer">Hapus</button>
                                            </div>
                                            
                                            <div x-show="confirmingDeleteId === {{ $karyawan->id }}" x-cloak class="flex items-center space-x-2 bg-red-50 dark:bg-red-950/20 p-1.5 rounded-md border border-red-100 dark:border-red-900/30">
                                                <form action="{{ route('karyawans.destroy', $karyawan) }}" method="POST" class="flex items-center space-x-2">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="password" name="admin_password" placeholder="Pass Admin" required class="w-24 px-2 py-0.5 text-[10px] border border-red-300 rounded focus:outline-none focus:ring-1 focus:ring-red-300 dark:bg-[#0a0a0a] dark:text-[#EDEDEC]">
                                                    <button type="submit" class="bg-red-600 text-white px-2 py-0.5 rounded text-[10px] font-bold hover:bg-red-700 transition-colors cursor-pointer">
                                                        Hapus
                                                    </button>
                                                    <button type="button" @click="confirmingDeleteId = null" class="text-[#706f6c] hover:text-[#1b1b18] text-[10px] font-medium cursor-pointer">
                                                        Batal
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-[#706f6c] italic text-xs">Read-only</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-[#706f6c] dark:text-[#A1A09A]">
                                    Belum ada data karyawan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($karyawans->hasPages())
                <div class="px-6 py-4 border-t border-[#e3e3e0] dark:border-[#3E3E3A]">
                    {{ $karyawans->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
