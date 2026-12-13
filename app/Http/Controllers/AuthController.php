<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (! Auth::attempt([
            'username' => $credentials['username'],
            'password' => $credentials['password'],
            'aktif' => 1,
        ], $request->boolean('remember'))) {
            return back()
                ->withErrors(['username' => 'Username atau password salah, atau akun sedang nonaktif.'])
                ->onlyInput('username');
        }

        $request->session()->regenerate();

        return $this->redirectByRole(Auth::user()->role);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda berhasil keluar.');
    }

    public function dashboardDispatch(): View|RedirectResponse
    {
        return $this->redirectByRole(Auth::user()->role, true);
    }

    private function redirectByRole(string $role, bool $allowStandby = false): View|RedirectResponse
    {
        if ($role === 'owner') {
            return redirect()->route('owner.dashboard');
        }

        // Sesuaikan nama route jika Akbar (Modul 2) & Nur Ayu (Modul 3) sudah merge
        if ($role === 'kasir' && Route::has('kasir.pos')) {
            return redirect()->route('kasir.pos');
        }

        if ($role === 'dapur_barista' && Route::has('dapur.index')) {
            return redirect()->route('dapur.index');
        }

        if ($allowStandby) {
            return view('auth.standby');
        }

        return redirect()->route('dashboard');
    }
}