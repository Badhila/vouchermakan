<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KaryawanController extends Controller
{
    /**
     * Verify the admin password before performing sensitive actions.
     *
     * @throws ValidationException
     */
    private function verifyAdminPassword(Request $request): void
    {
        $request->validate([
            'admin_password' => ['required', 'string'],
        ]);

        if (! Hash::check($request->admin_password, $request->user()->password)) {
            throw ValidationException::withMessages([
                'admin_password' => ['Password admin yang Anda masukkan salah.'],
            ]);
        }
    }

    /**
     * Authorize only super admins for specific actions.
     */
    private function authorizeSuperAdmin(Request $request): void
    {
        if (! $request->user()->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin yang dapat melakukan tindakan ini.');
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $karyawans = Karyawan::latest()->paginate(10);

        return view('karyawans.index', compact('karyawans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('karyawans.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'unique:karyawans,nik'],
            'rfid' => ['required', 'string', 'unique:karyawans,rfid'],
        ]);

        // Otomatis set voucher sesuai jumlah hari di bulan saat ini
        $validated['vouchers'] = now()->daysInMonth;

        Karyawan::create($validated);

        return redirect()->route('karyawans.index')->with('success', 'Karyawan berhasil ditambahkan dengan '.$validated['vouchers'].' voucher.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Karyawan $karyawan)
    {
        // Not implemented for now, redirect to index
        return redirect()->route('karyawans.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Karyawan $karyawan): View
    {
        if (! auth()->user()->isSuperAdmin()) {
            return redirect()->route('karyawans.index')->with('error', 'Hanya Super Admin yang dapat mengedit data karyawan.');
        }

        return view('karyawans.edit', compact('karyawan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Karyawan $karyawan): RedirectResponse
    {
        $this->authorizeSuperAdmin($request);
        $this->verifyAdminPassword($request);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'unique:karyawans,nik,'.$karyawan->id],
            'rfid' => ['required', 'string', 'unique:karyawans,rfid,'.$karyawan->id],
        ]);

        $karyawan->update($validated);

        return redirect()->route('karyawans.index')->with('success', 'Karyawan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Karyawan $karyawan): RedirectResponse
    {
        $this->authorizeSuperAdmin($request);
        $this->verifyAdminPassword($request);

        $karyawan->delete();

        return redirect()->route('karyawans.index')->with('success', 'Karyawan berhasil dihapus.');
    }

    /**
     * Update the voucher count for a specific employee.
     */
    public function updateVouchers(Request $request, Karyawan $karyawan): RedirectResponse
    {
        $this->authorizeSuperAdmin($request);
        $this->verifyAdminPassword($request);

        $request->validate([
            'vouchers' => ['required', 'integer', 'min:0'],
        ]);

        $karyawan->update([
            'vouchers' => $request->vouchers,
        ]);

        return redirect()->route('karyawans.index')->with('success', 'Voucher '.$karyawan->nama.' berhasil diperbarui.');
    }

    /**
     * Reset all vouchers to the number of days in the current month.
     */
    public function resetVouchers(Request $request): RedirectResponse
    {
        $this->authorizeSuperAdmin($request);
        $this->verifyAdminPassword($request);

        $daysInMonth = now()->daysInMonth;

        Karyawan::query()->update(['vouchers' => $daysInMonth]);

        return redirect()->route('karyawans.index')->with('success', 'Semua voucher karyawan telah di-reset ke '.$daysInMonth.' voucher.');
    }
}
