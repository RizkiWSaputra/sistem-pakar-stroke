<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Daftar Akun - Sistem Pakar Stroke</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-emerald-50">

<div class="flex min-h-screen items-center
            justify-center p-5">

    <div class="w-full max-w-lg">

        {{-- HEADER --}}
        <div class="mb-7 text-center">

            <div class="mx-auto mb-4 flex h-16 w-16
                        items-center justify-center
                        rounded-2xl bg-emerald-700
                        text-3xl font-bold text-white shadow-lg">
                +
            </div>

            <h1 class="text-2xl font-bold text-emerald-950">
                Pendaftaran Akun
            </h1>

            <p class="mt-2 text-sm text-slate-600">
                Sistem Pakar Deteksi Dini Penyakit Stroke
            </p>

        </div>

        {{-- FORM REGISTRASI --}}
        <div class="rounded-2xl border border-emerald-100
                    bg-white p-7 shadow-xl sm:p-9">

            <h2 class="text-xl font-bold text-slate-800">
                Buat Akun Pengguna
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Lengkapi informasi berikut untuk mulai menggunakan sistem.
            </p>

            <form method="POST"
                  action="{{ route('register') }}"
                  class="mt-7 space-y-5">

                @csrf

                {{-- NAMA LENGKAP --}}
                <div>
                    <label for="name"
                           class="mb-2 block text-sm font-semibold
                                  text-slate-700">
                        Nama Lengkap
                    </label>

                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        maxlength="255"
                        autocomplete="name"
                        placeholder="Masukkan nama lengkap"
                        class="w-full rounded-xl border border-slate-200
                               px-4 py-3 focus:border-emerald-500
                               focus:ring-emerald-500">

                    @error('name')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- NOMOR HANDPHONE --}}
                <div>
                    <label for="phone"
                           class="mb-2 block text-sm font-semibold
                                  text-slate-700">
                        Nomor Handphone
                    </label>

                    <input
                        id="phone"
                        type="tel"
                        name="phone"
                        value="{{ old('phone') }}"
                        autocomplete="tel"
                        placeholder="Contoh: 081234567890"
                        class="w-full rounded-xl border border-slate-200
                               px-4 py-3 focus:border-emerald-500
                               focus:ring-emerald-500">

                    @error('phone')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- EMAIL --}}
                <div>
                    <label for="email"
                           class="mb-2 block text-sm font-semibold
                                  text-slate-700">
                        Alamat Email
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        placeholder="nama@email.com"
                        class="w-full rounded-xl border border-slate-200
                               px-4 py-3 focus:border-emerald-500
                               focus:ring-emerald-500">

                    @error('email')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- PASSWORD --}}
                <div>
                    <label for="password"
                           class="mb-2 block text-sm font-semibold
                                  text-slate-700">
                        Password
                    </label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        placeholder="Minimal 8 karakter"
                        class="w-full rounded-xl border border-slate-200
                               px-4 py-3 focus:border-emerald-500
                               focus:ring-emerald-500">

                    @error('password')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- KONFIRMASI PASSWORD --}}
                <div>
                    <label for="password_confirmation"
                           class="mb-2 block text-sm font-semibold
                                  text-slate-700">
                        Konfirmasi Password
                    </label>

                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="Ulangi password"
                        class="w-full rounded-xl border border-slate-200
                               px-4 py-3 focus:border-emerald-500
                               focus:ring-emerald-500">
                </div>

                {{-- TOMBOL DAFTAR --}}
                <button type="submit"
                        class="w-full rounded-xl bg-emerald-700
                               px-5 py-3 font-semibold text-white
                               transition hover:bg-emerald-800">

                    Daftar Sebagai Pengguna
                </button>

            </form>

            <div class="mt-7 border-t border-slate-100
                        pt-6 text-center text-sm text-slate-600">

                Sudah memiliki akun?

                <a href="{{ route('login') }}"
                   class="font-bold text-emerald-700
                          hover:text-emerald-900">
                    Masuk Sekarang
                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>
