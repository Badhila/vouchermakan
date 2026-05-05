<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        Gate::authorize('super-admin');

        $admins = User::where('role', 'admin')->get();

        return view('admins.index', compact('admins'));
    }

    public function create(): View
    {
        Gate::authorize('super-admin');

        return view('admins.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('super-admin');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'admin',
        ]);

        return redirect()->route('admins.index')->with('success', 'Admin berhasil ditambahkan.');
    }

    public function edit(User $admin): View
    {
        Gate::authorize('super-admin');

        return view('admins.edit', compact('admin'));
    }

    public function update(Request $request, User $admin): RedirectResponse
    {
        Gate::authorize('super-admin');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,'.$admin->id,
            'email' => 'required|string|email|max:255|unique:users,email,'.$admin->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $admin->update([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
        ]);

        if ($request->filled('password')) {
            $admin->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('admins.index')->with('success', 'Admin berhasil diperbarui.');
    }

    public function destroy(User $admin): RedirectResponse
    {
        Gate::authorize('super-admin');

        if ($admin->role === 'super_admin') {
            return back()->with('error', 'Super Admin tidak bisa dihapus.');
        }

        $admin->delete();

        return redirect()->route('admins.index')->with('success', 'Admin berhasil dihapus.');
    }
}
