<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reset Password - Sistem Pakar Stroke</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-emerald-50">

    <div class="flex min-h-screen items-center justify-center px-4 py-10">

        <div class="w-full max-w-md">

            <!-- Header -->
            <div class="mb-7 text-center">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-700 text-white shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="34" height="34"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M12 18V5a3 3 0 0 0-5.8-1.1A4 4 0 0 0 4 10a4 4 0 0 0 1 7.8A4 4 0 0 0 12 18Z"/>
                        <path d="M12 18V5a3 3 0 0 1 5.8-1.1A4 4 0 0 1 20 10a4 4 0 0 1-1 7.8A4 4 0 0 1 12 18Z"/>
                        <path d="M12 8h-2"/>
                        <path d="M12 13H9"/>
                        <path d="M12 8h2"/>
                        <path d="M12 13h3"/>
                    </svg>
                </div>

                <h1 class="text-2xl font-bold text-emerald-950">
                    Sistem Pakar Stroke
                </h1>

                <p class="mt-2 text-sm text-slate-600">
                    Pengaturan Ulang Password Akun
                </p>
            </div>

            <!-- Form Card -->
            <div class="rounded-2xl border border-emerald-100 bg-white p-7 shadow-xl sm:p-9">

                <h2 class="text-xl font-bold text-slate-800">
                    Buat Password Baru
                </h2>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Silakan masukkan password baru untuk mengamankan akun Anda.
                </p>

                @if ($errors->any())
                    <div class="mt-5 rounded-xl bg-red-50 p-4 text-sm text-red-700">
                        <ul class="list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST"
                      action="{{ route('password.store') }}"
                      class="mt-7 space-y-5">

                    @csrf

                    <input type="hidden"
                           name="token"
                           value="{{ $request->route('token') }}">

                    <!-- Email -->
                    <div>
                        <label for="email"
                               class="mb-2 block text-sm font-semibold text-slate-700">
                            Alamat Email
                        </label>

                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email', $request->email) }}"
                               required
                               autocomplete="email"
                               readonly
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-700">
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password"
                               class="mb-2 block text-sm font-semibold text-slate-700">
                            Password Baru
                        </label>

                        <input id="password"
                               type="password"
                               name="password"
                               required
                               minlength="8"
                               autocomplete="new-password"
                               placeholder="Minimal 8 karakter"
                               class="w-full rounded-xl border border-slate-200 px-4 py-3 focus:border-emerald-500 focus:ring-emerald-500">
                    </div>

                    <!-- Konfirmasi -->
                    <div>
                        <label for="password_confirmation"
                               class="mb-2 block text-sm font-semibold text-slate-700">
                            Konfirmasi Password Baru
                        </label>

                        <input id="password_confirmation"
                               type="password"
                               name="password_confirmation"
                               required
                               minlength="8"
                               autocomplete="new-password"
                               placeholder="Ulangi password baru"
                               class="w-full rounded-xl border border-slate-200 px-4 py-3 focus:border-emerald-500 focus:ring-emerald-500">
                    </div>

                    <button type="submit"
                            class="w-full rounded-xl bg-emerald-700 px-5 py-3 font-semibold text-white transition hover:bg-emerald-800">
                        Simpan Password Baru
                    </button>
                </form>

                <div class="mt-7 border-t border-slate-100 pt-6 text-center">
                    <a href="{{ route('login') }}"
                       class="text-sm font-semibold text-emerald-700 hover:text-emerald-900">
                        ← Kembali ke Halaman Login
                    </a>
                </div>
            </div>

            <p class="mt-6 text-center text-xs text-slate-500">
                © {{ date('Y') }} Sistem Pakar Stroke.
                Seluruh hak cipta dilindungi.
            </p>
        </div>
    </div>
</body>
</html>
