@extends('layouts.app')

@section('title', 'Tambah Karyawan - Voucher Makan')

@section('content')
    <div class="mb-8">
        <a href="{{ route('karyawans.index') }}" class="text-sm text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] flex items-center mb-4">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Kembali ke Daftar
        </a>
        <h2 class="text-2xl font-semibold text-[#1b1b18] dark:text-[#EDEDEC]">
            Tambah Karyawan Baru
        </h2>
    </div>

    <div class="max-w-2xl bg-white dark:bg-[#161615] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-lg p-6 lg:p-8 shadow-sm">
        <form method="POST" action="{{ route('karyawans.store') }}">
            @csrf

            <!-- NIK -->
            <div class="mb-6">
                <label for="nik" class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC] mb-1">
                    NIK
                </label>
                <input
                    id="nik"
                    name="nik"
                    type="text"
                    value="{{ old('nik') }}"
                    required
                    autofocus
                    class="w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-md bg-white dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-blue-300 focus:ring focus:ring-blue-300/20"
                    placeholder="Contoh: 12345678"
                >
                @error('nik')
                    <p class="text-sm text-[#F53003] dark:text-[#F61500] mt-1">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Nama -->
            <div class="mb-6">
                <label for="nama" class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC] mb-1">
                    Nama Lengkap
                </label>
                <input
                    id="nama"
                    name="nama"
                    type="text"
                    value="{{ old('nama') }}"
                    required
                    class="w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-md bg-white dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-blue-300 focus:ring focus:ring-blue-300/20"
                    placeholder="Nama lengkap karyawan"
                >
                @error('nama')
                    <p class="text-sm text-[#F53003] dark:text-[#F61500] mt-1">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- RFID -->
            <div class="mb-6">
                <label for="rfid" class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC] mb-1">
                    ID Kartu RFID
                </label>
                <input
                    id="rfid"
                    name="rfid"
                    type="text"
                    value="{{ old('rfid') }}"
                    required
                    class="w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-md bg-white dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-blue-300 focus:ring focus:ring-blue-300/20 font-mono"
                    placeholder="Contoh: A1B2C3D4"
                >
                @error('rfid')
                    <p class="text-sm text-[#F53003] dark:text-[#F61500] mt-1">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="mb-6 p-4 bg-blue-50 dark:bg-blue-900/10 rounded-md">
                <p class="text-xs text-blue-700 dark:text-blue-400">
                    * Voucher akan otomatis terisi sebanyak {{ now()->daysInMonth }} hari untuk bulan ini.
                </p>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-end space-x-4 mt-8">
                <a href="{{ route('karyawans.index') }}" class="text-sm font-medium text-[#706f6c] hover:text-[#1b1b18]">
                    Batal
                </a>
                <button
                    type="submit"
                    class="bg-[#1b1b18] dark:bg-[#EDEDEC] text-white dark:text-[#0a0a0a] font-medium py-2 px-6 rounded-md hover:bg-black dark:hover:bg-white transition-colors"
                >
                    Simpan Karyawan
                </button>
            </div>
        </form>
    </div>
@endsection
