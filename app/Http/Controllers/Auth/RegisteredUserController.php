<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Menampilkan halaman registrasi.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Memproses pendaftaran akun pengguna.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi input registrasi
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],
        ]);

         // 2. Membuat akun baru
        $user = new User();

        $user->name = $validated['name'];
        $user->phone = $validated['phone'] ?? null;
        $user->email = $validated['email'];
        $user->password = Hash::make($validated['password']);

        $user->role = 'user';
        $user->save();

        // 3. Menjalankan event registrasi Laravel
        event(new Registered($user));

        // 4. Tidak melakukan login otomatis

        // 5. Kembali ke halaman login
        return redirect()
            ->route('login')
            ->with(
                'status',
                'Registrasi berhasil! Silakan login menggunakan email dan password yang telah didaftarkan.'
            );
    }
}
