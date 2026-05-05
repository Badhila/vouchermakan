<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\TapLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index(): View
    {
        return view('dashboard');
    }

    /**
     * Handle the RFID tap.
     */
    public function tap(Request $request): RedirectResponse
    {
        $request->validate([
            'rfid' => 'required|string',
        ]);

        $rfid = $request->rfid;
        $karyawan = Karyawan::where('rfid', $rfid)->first();

        if (! $karyawan) {
            TapLog::create([
                'rfid' => $rfid,
                'status' => 'error',
                'message' => 'Kartu tidak terdaftar',
            ]);

            return back()->with('error', 'Kartu tidak terdaftar');
        }

        if ($karyawan->last_tapped_at && $karyawan->last_tapped_at->isToday()) {
            TapLog::create([
                'karyawan_id' => $karyawan->id,
                'rfid' => $rfid,
                'status' => 'warning',
                'message' => 'Sudah melakukan tap hari ini',
            ]);

            return back()->with('warning', 'Sudah melakukan tap hari ini');
        }

        if ($karyawan->vouchers <= 0) {
            TapLog::create([
                'karyawan_id' => $karyawan->id,
                'rfid' => $rfid,
                'status' => 'error',
                'message' => 'Voucher habis',
            ]);

            return back()->with('error', "Voucher habis. Sisa voucher: {$karyawan->vouchers}");
        }

        // Deduct voucher and update last_tapped_at
        $karyawan->vouchers -= 1;
        $karyawan->last_tapped_at = now();
        $karyawan->save();

        TapLog::create([
            'karyawan_id' => $karyawan->id,
            'rfid' => $rfid,
            'status' => 'success',
            'message' => 'Tap kartu berhasil',
        ]);

        return back()->with('success', "Hei '{$karyawan->nama}', tap kartu berhasil sisa voucher '{$karyawan->vouchers}'");
    }
}
