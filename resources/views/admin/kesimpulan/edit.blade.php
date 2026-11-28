<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Kesimpulan - Sistem Pakar Stroke</title>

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

            <a href="{{ route('admin.kesimpulan.index') }}"
               class="px-4 py-2 rounded-lg
                      bg-emerald-700 hover:bg-emerald-600
                      transition">
                Kembali ke Data Kesimpulan
            </a>

        </div>

    </header>

    <!-- MAIN CONTENT -->
    <main class="max-w-4xl mx-auto px-5 py-10">

        <div class="mb-8">

            <p class="text-sm font-semibold text-emerald-700 mb-2">
                Manajemen Data Kesimpulan
            </p>

            <h2 class="text-3xl font-bold text-slate-800">
                Edit Data Kesimpulan
            </h2>

            <p class="text-slate-600 mt-2">
                Perbarui informasi kesimpulan sistem pakar.
            </p>

        </div>

        <!-- FORM CARD -->
        <div class="bg-white rounded-2xl shadow-sm
                    border border-emerald-100 p-6 md:p-8">

            <div class="flex flex-wrap items-center
                        justify-between gap-3 mb-7 pb-5
                        border-b border-slate-100">

                <div>
                    <h3 class="text-xl font-bold">
                        Informasi Kesimpulan
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Ubah data kesimpulan sesuai kebutuhan.
                    </p>
                </div>

                <span class="bg-emerald-100 text-emerald-800
                             px-4 py-2 rounded-full
                             text-sm font-semibold">

                    {{ $kesimpulan->kode_kesimpulan }}

                </span>

            </div>

            @if($errors->any())
                <div class="mb-6 rounded-lg bg-red-50
                            border border-red-200 p-4 text-red-700">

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
                  action="{{ route('admin.kesimpulan.update', $kesimpulan->id) }}">

                @csrf
                @method('PUT')

                @include('admin.kesimpulan._form')

            </form>

        </div>

    </main>

</div>

</body>
</html>
