<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
})->name('login');

Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);

Route::post('/', function () {
    $credentials = request()->validate([
        'username' => ['required'],
        'password' => ['required'],
    ]);

    if (auth()->attempt($credentials)) {
        request()->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    return back()->withErrors([
        'username' => 'Username atau password salah.',
    ])->withInput();
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/tap', [DashboardController::class, 'tap'])->name('dashboard.tap');
    Route::post('/karyawans/reset-vouchers', [KaryawanController::class, 'resetVouchers'])->name('karyawans.reset-vouchers');
    Route::patch('/karyawans/{karyawan}/vouchers', [KaryawanController::class, 'updateVouchers'])->name('karyawans.update-vouchers');
    Route::resource('karyawans', KaryawanController::class);

    Route::middleware(['can:super-admin'])->group(function () {
        Route::resource('admins', AdminController::class)->except(['show']);
        Route::get('/logs', [LogController::class, 'index'])->name('logs.index');
    });

    Route::post('/logout', function () {
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/');
    })->name('logout');
});
