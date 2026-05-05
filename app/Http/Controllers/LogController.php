<?php

namespace App\Http\Controllers;

use App\Models\TapLog;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class LogController extends Controller
{
    public function index(): View
    {
        Gate::authorize('super-admin');

        $logs = TapLog::with('karyawan')->latest()->paginate(50);

        return view('logs.index', compact('logs'));
    }
}
