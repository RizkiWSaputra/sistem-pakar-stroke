<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Tambah Aturan - Sistem Pakar Stroke</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-emerald-50 text-slate-800">

<div class="min-h-screen">

    <!-- NAVBAR -->
    <header class="bg-[#003D2B] text-white shadow-md">
        <div class="max-w-7xl mx-auto px-6 py-5
                    flex items-center justify-between gap-4">

            <div>
                <h1 class="text-xl font-bold">
                    Sistem Pakar Stroke
                </h1>

                <p class="text-xs text-emerald-200">
                    Panel Administrator
                </p>
            </div>

            <a href="{{ route('admin.aturan.index') }}"
               class="bg-emerald-700 hover:bg-emerald-600
                      px-4 py-2 rounded-lg transition">
                Kembali ke Basis Aturan
            </a>

        </div>
    </header>

    <!-- KONTEN -->
    <main class="max-w-5xl mx-auto px-5 py-10">

        <div class="mb-8">
            <p class="text-sm font-semibold
                      text-emerald-700 mb-2">
                Manajemen Basis Pengetahuan
            </p>

            <h2 class="text-3xl font-bold text-slate-800">
                Tambah Aturan
            </h2>

            <p class="text-slate-600 mt-2">
                Tambahkan aturan Forward Chaining
                dan nilai Certainty Factor pakar.
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm
                    border border-emerald-100 p-6 md:p-8">

            <div class="border-b border-slate-100 pb-5 mb-7">
                <h3 class="text-xl font-bold">
                    Informasi Basis Aturan
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    Lengkapi informasi aturan sistem pakar.
                </p>
            </div>

            @if($errors->any())
                <div class="bg-red-50 border border-red-200
                            rounded-lg p-4 mb-6 text-red-700">
                    <p class="font-semibold mb-2">
                        Periksa kembali data yang dimasukkan.
                    </p>

                    <ul class="list-disc pl-5 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('admin.aturan.store') }}">

                @csrf

                @include('admin.aturan._form')

            </form>

        </div>

    </main>

</div>

</body>
</html>
