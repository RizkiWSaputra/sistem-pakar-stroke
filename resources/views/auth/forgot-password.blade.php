<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Lupa Password - Sistem Pakar Stroke</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-emerald-50">

<div class="flex min-h-screen items-center justify-center px-4 py-10">

    <div class="w-full max-w-md">

        <!-- Kartu Form -->
        <div class="rounded-2xl border border-emerald-100
                    bg-white p-7 shadow-xl sm:p-9">

            <h2 class="text-xl font-bold text-slate-800">
                Reset Password
            </h2>

            <p class="mt-3 text-sm leading-6 text-slate-500">
                Masukkan alamat email yang terdaftar.
                Kami akan mengirimkan tautan untuk
                mengatur ulang password akun Anda.
            </p>

            <!-- Pesan Berhasil -->
            @if (session('status'))
                <div class="mt-5 rounded-xl bg-emerald-50
                            px-4 py-3 text-sm text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Form Lupa Password -->
            <form method="POST"
                  action="{{ route('password.email') }}"
                  class="mt-7 space-y-5">

                @csrf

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
                        autocomplete="email"
                        placeholder="nama@email.com"
                        class="w-full rounded-xl border border-slate-200
                               px-4 py-3 text-slate-800
                               placeholder:text-slate-400
                               focus:border-emerald-500
                               focus:ring-emerald-500">

                    @error('email')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full rounded-xl bg-emerald-700
                               px-5 py-3 font-semibold text-white
                               transition hover:bg-emerald-800">

                    Kirim Link Reset Password
                </button>

            </form>

            <!-- Kembali ke Login -->
            <div class="mt-7 border-t border-slate-100
                        pt-6 text-center">

                <a href="{{ route('login') }}"
                   class="inline-flex items-center gap-2
                          text-sm font-semibold text-emerald-700
                          transition hover:text-emerald-900">

                    <span aria-hidden="true">←</span>
                    Kembali ke Halaman Login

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
