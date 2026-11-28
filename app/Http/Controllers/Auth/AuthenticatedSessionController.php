<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        $user = $request->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'user') {
            return redirect()->route('user.dashboard');
        }

        auth()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->withErrors([
                'email' => 'Role akun tidak dikenali. Hubungi administrator.',
            ]);
    }

    
    /**
     * Menghapus sesi login dan kembali ke halaman login.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Logout akun yang sedang aktif
        Auth::guard('web')->logout();

        // Hapus sesi sebelumnya
        $request->session()->invalidate();

        // Buat ulang token CSRF
        $request->session()->regenerateToken();

        // Arahkan ke halaman login
        return redirect()->route('login')
            ->with('status', 'Anda berhasil keluar dari sistem.');
    }

}
