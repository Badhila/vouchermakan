<?php

namespace App\Console\Commands;

use App\Models\Karyawan;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ResetMonthlyVouchers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:reset-vouchers-monthly';

    /**
     * The description of the console command.
     *
     * @var string
     */
    protected $description = 'Reset voucher semua karyawan sesuai jumlah hari pada bulan yang aktif';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $daysInMonth = now()->daysInMonth;

        $count = Karyawan::count();
        Karyawan::query()->update(['vouchers' => $daysInMonth]);

        Log::info("Otomatis Reset Voucher: Berhasil meriset {$count} karyawan ke {$daysInMonth} voucher.");
        $this->info("Berhasil meriset {$count} karyawan ke {$daysInMonth} voucher.");
    }
}
