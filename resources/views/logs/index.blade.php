@extends('layouts.app')

@section('title', 'Log Aktivitas - Voucher Makan')

@section('content')
<div class="bg-white dark:bg-[#161615] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-lg shadow-sm">
    <div class="px-6 py-4 border-b border-[#e3e3e0] dark:border-[#3E3E3A]">
        <h2 class="text-xl font-semibold text-[#1b1b18] dark:text-[#EDEDEC]">Riwayat Tap RFID</h2>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#FDFDFC] dark:bg-[#0a0a0a]">
                    <th class="px-6 py-3 text-sm font-semibold text-[#1b1b18] dark:text-[#EDEDEC] border-b border-[#e3e3e0] dark:border-[#3E3E3A]">Waktu</th>
                    <th class="px-6 py-3 text-sm font-semibold text-[#1b1b18] dark:text-[#EDEDEC] border-b border-[#e3e3e0] dark:border-[#3E3E3A]">Karyawan</th>
                    <th class="px-6 py-3 text-sm font-semibold text-[#1b1b18] dark:text-[#EDEDEC] border-b border-[#e3e3e0] dark:border-[#3E3E3A]">RFID</th>
                    <th class="px-6 py-3 text-sm font-semibold text-[#1b1b18] dark:text-[#EDEDEC] border-b border-[#e3e3e0] dark:border-[#3E3E3A]">Status</th>
                    <th class="px-6 py-3 text-sm font-semibold text-[#1b1b18] dark:text-[#EDEDEC] border-b border-[#e3e3e0] dark:border-[#3E3E3A]">Pesan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e3e0] dark:border-[#3E3E3A]">
                @foreach ($logs as $log)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/10 text-sm">
                    <td class="px-6 py-4 text-[#706f6c] dark:text-[#A1A09A] whitespace-nowrap">
                        {{ $log->created_at->format('d/m/Y H:i:s') }}
                    </td>
                    <td class="px-6 py-4 text-[#1b1b18] dark:text-[#EDEDEC]">
                        {{ $log->karyawan->nama ?? '-' }}
                    </td>
                    <td class="px-6 py-4 font-mono text-xs text-[#706f6c] dark:text-[#A1A09A]">
                        {{ $log->rfid }}
                    </td>
                    <td class="px-6 py-4">
                        @if($log->status === 'success')
                            <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-700 rounded-full">Berhasil</span>
                        @elseif($log->status === 'warning')
                            <span class="px-2 py-1 text-xs font-medium bg-yellow-100 text-yellow-700 rounded-full">Peringatan</span>
                        @else
                            <span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-700 rounded-full">Gagal</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-[#706f6c] dark:text-[#A1A09A]">
                        {{ $log->message }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($logs->hasPages())
        <div class="px-6 py-4 border-t border-[#e3e3e0] dark:border-[#3E3E3A]">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection
