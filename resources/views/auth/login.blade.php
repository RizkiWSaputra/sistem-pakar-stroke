<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Masuk - Sistem Pakar Stroke</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-emerald-50">

<div class="flex min-h-screen items-center justify-center p-5">

    <div class="w-full max-w-md">

        {{-- IDENTITAS APLIKASI --}}
        <div class="mb-8 text-center">

            <div class="mx-auto mb-5 flex h-16 w-16
            items-center justify-center
            rounded-2xl bg-emerald-700
            text-white shadow-lg">

            <svg xmlns="http://www.w3.org/2000/svg"
                width="38"
                height="38"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round">

                <path d="M12 18V5a3 3 0 0 0-5.7-1.3
                        4 4 0 0 0-3.1 6.8
                        4 4 0 0 0 .6 6.5
                        A3.5 3.5 0 0 0 7 22
                        a3.5 3.5 0 0 0 5-4Z"/>

                <path d="M12 18V5a3 3 0 0 1 5.7-1.3
                        4 4 0 0 1 3.1 6.8
                        4 4 0 0 1-.6 6.5
                        A3.5 3.5 0 0 1 17 22
                        a3.5 3.5 0 0 1-5-4Z"/>

                <path d="M6.5 10.5a4 4 0 0 0-3.3 0"/>
                <path d="M17.5 10.5a4 4 0 0 1 3.3 0"/>
                <path d="M7 17a3.5 3.5 0 0 0-3.2 0"/>
                <path d="M17 17a3.5 3.5 0 0 1 3.2 0"/>

            </svg>

           </div>

            <h1 class="text-2xl font-bold text-emerald-950">
                Sistem Pakar Stroke
            </h1>

            <p class="mt-2 text-sm text-slate-600">
                Deteksi Dini Penyakit Stroke Berbasis Web
            </p>

        </div>

        {{-- FORM LOGIN --}}
        <div class="rounded-2xl border border-emerald-100
                    bg-white p-7 shadow-xl sm:p-9">

            <h2 class="text-xl font-bold text-slate-800">
                Selamat Datang
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Masuk menggunakan akun yang sudah terdaftar.
            </p>

            
        {{-- NOTIFIKASI LOGIN DAN REGISTRASI --}}
        @if(session('status'))
            <div role="status"
                class="mt-5 flex items-start gap-3
                        rounded-xl border border-emerald-200
                        bg-emerald-50 p-4 text-sm text-emerald-800">

                <svg xmlns="http://www.w3.org/2000/svg"
                    width="20"
                    height="20"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    class="shrink-0">

                    <circle cx="12" cy="12" r="10"/>
                    <path d="m8 12 3 3 5-6"/>

                </svg>

                <div>
                    <p class="font-semibold">
                        Informasi Akun
                    </p>

                    <p class="mt-1">
                        {{ session('status') }}
                    </p>
                </div>

            </div>
        @endif


            {{-- ERROR LOGIN --}}
            @if($errors->any())
                <div class="mt-5 rounded-xl border border-red-200
                            bg-red-50 p-4 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST"
                  action="{{ route('login') }}"
                  class="mt-7 space-y-5">

                @csrf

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
                        autofocus
                        autocomplete="username"
                        placeholder="nama@email.com"
                        class="w-full rounded-xl border border-slate-200
                               px-4 py-3 focus:border-emerald-500
                               focus:ring-emerald-500">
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
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                        class="w-full rounded-xl border border-slate-200
                               px-4 py-3 focus:border-emerald-500
                               focus:ring-emerald-500">
                </div>

                {{-- INGAT SAYA --}}
                <div class="flex flex-wrap items-center
                            justify-between gap-3">

                    <label class="flex items-center gap-2
                                  text-sm text-slate-600">

                        <input type="checkbox"
                               name="remember"
                               class="rounded border-slate-300
                                      text-emerald-600
                                      focus:ring-emerald-500">

                        Ingat Saya
                    </label>

                    @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           class="text-sm font-medium text-emerald-700
                                  hover:text-emerald-900">
                            Lupa Password?
                        </a>
                    @endif

                </div>

                {{-- TOMBOL LOGIN --}}
                <button type="submit"
                        class="w-full rounded-xl bg-emerald-700
                               px-5 py-3 font-semibold text-white
                               transition hover:bg-emerald-800">

                    Masuk
                </button>

            </form>

            {{-- LINK REGISTRASI --}}
            @if(Route::has('register'))
                <div class="mt-7 border-t border-slate-100 pt-6
                            text-center text-sm text-slate-600">

                    Belum memiliki akun?

                    <a href="{{ route('register') }}"
                       class="font-bold text-emerald-700
                              hover:text-emerald-900">
                        Daftar Sekarang
                    </a>

                </div>
            @endif

        </div>

        <p class="mt-6 text-center text-xs text-slate-500">
            Hasil skrining bukan pengganti diagnosis tenaga medis.
        </p>

    </div>

</div>

</body>
</html>
