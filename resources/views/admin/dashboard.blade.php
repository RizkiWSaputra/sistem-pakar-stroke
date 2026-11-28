@extends('layouts.admin')

@section('title', 'Dashboard Admin - Sistem Pakar Stroke')

@section('content')

{{-- HEADER DASHBOARD --}}
<section class="mb-7 sm:mb-9">

    <p class="mb-2 text-xs font-semibold text-emerald-700 sm:text-sm">
        Beranda / Dashboard Administrator
    </p>

    <h2 class="text-2xl font-extrabold tracking-tight
               text-slate-800 sm:text-3xl">
        Dashboard Admin
    </h2>

    <p class="mt-3 text-sm leading-7 text-slate-600 sm:text-base">
        Selamat datang,
        <span class="font-semibold">
            {{ auth()->user()->name }}
        </span>!
        Kelola sistem pakar deteksi dini penyakit stroke.
    </p>

</section>


{{-- RINGKASAN STATISTIK --}}
<section class="mb-9">

    <div class="mb-5">
        <h3 class="text-lg font-bold text-slate-800 sm:text-xl">
            Ringkasan Sistem
        </h3>

        <p class="mt-1 text-sm text-slate-500">
            Informasi jumlah data yang tersimpan dalam sistem.
        </p>
    </div>

    @php
        $statistik = [
            [
                'judul' => 'Total Gejala',
                'nilai' => $totalGejala ?? 0,
                'keterangan' => 'Gejala terdaftar',
                'ikon' => 'G',
            ],
            [
                'judul' => 'Total Kesimpulan',
                'nilai' => $totalKesimpulan ?? 0,
                'keterangan' => 'Kesimpulan sistem',
                'ikon' => 'K',
            ],
            [
                'judul' => 'Aturan Aktif',
                'nilai' => $totalAturan ?? 0,
                'keterangan' => 'Aturan sistem pakar',
                'ikon' => 'A',
            ],
            [
                'judul' => 'Total Konsultasi',
                'nilai' => $totalKonsultasi ?? 0,
                'keterangan' => 'Konsultasi tercatat',
                'ikon' => 'C',
            ],
            [
                'judul' => 'Total Pengguna',
                'nilai' => $totalPengguna ?? 0,
                'keterangan' => 'Akun pengguna',
                'ikon' => 'P',
            ],
        ];
    @endphp

    <div class="grid grid-cols-2 gap-3
                sm:gap-5 lg:grid-cols-3">

        @foreach($statistik as $item)

            <div class="rounded-2xl border border-emerald-100
                        bg-white p-4 shadow-sm transition
                        hover:shadow-md sm:p-6">

                <div class="flex items-start justify-between gap-2">

                    <p class="text-xs font-semibold leading-5
                              text-slate-500 sm:text-sm">
                        {{ $item['judul'] }}
                    </p>

                    <span class="flex h-9 w-9 shrink-0
                                 items-center justify-center
                                 rounded-xl bg-emerald-50
                                 text-sm font-bold text-emerald-700
                                 sm:h-11 sm:w-11">

                        {{ $item['ikon'] }}

                    </span>

                </div>

                <h4 class="mt-4 text-3xl font-extrabold
                           text-emerald-700 sm:text-4xl">
                    {{ number_format($item['nilai'], 0, ',', '.') }}
                </h4>

                <p class="mt-2 text-xs text-slate-500 sm:text-sm">
                    {{ $item['keterangan'] }}
                </p>

            </div>

        @endforeach

    </div>

</section>


{{-- PENGELOLAAN SISTEM --}}
<section class="mb-9">

    <div class="mb-5">

        <h3 class="text-lg font-bold text-slate-800 sm:text-xl">
            Pengelolaan Sistem
        </h3>

        <p class="mt-1 text-sm text-slate-500">
            Pilih menu untuk mengelola data sistem pakar.
        </p>

    </div>

    @php
        $menuPengelolaan = [
            [
                'judul' => 'Data Gejala',
                'deskripsi' => 'Kelola daftar gejala yang digunakan dalam proses skrining awal.',
                'route' => 'admin.gejala.index',
                'tombol' => 'Kelola Gejala',
                'nomor' => '01',
            ],
            [
                'judul' => 'Data Kesimpulan',
                'deskripsi' => 'Kelola kesimpulan dan informasi hasil inferensi sistem pakar.',
                'route' => 'admin.kesimpulan.index',
                'tombol' => 'Kelola Kesimpulan',
                'nomor' => '02',
            ],
            [
                'judul' => 'Data Aturan',
                'deskripsi' => 'Kelola aturan Forward Chaining dan bobot Certainty Factor pakar.',
                'route' => 'admin.aturan.index',
                'tombol' => 'Kelola Aturan',
                'nomor' => '03',
            ],
            [
                'judul' => 'Data Konsultasi',
                'deskripsi' => 'Lihat hasil konsultasi dan riwayat skrining yang dilakukan pengguna.',
                'route' => 'admin.konsultasi.index',
                'tombol' => 'Lihat Konsultasi',
                'nomor' => '04',
            ],
            [
                'judul' => 'Manajemen Pengguna',
                'deskripsi' => 'Kelola informasi akun pengguna dan hak akses yang tersedia.',
                'route' => 'admin.users.index',
                'tombol' => 'Kelola Pengguna',
                'nomor' => '05',
            ],
        ];
    @endphp

    <div class="grid grid-cols-1 gap-4
                sm:grid-cols-2 lg:grid-cols-3">

        @foreach($menuPengelolaan as $menu)

            <a href="{{ route($menu['route']) }}"
               class="group flex h-full flex-col rounded-2xl
                      border border-emerald-100 bg-white
                      p-5 shadow-sm transition-all
                      hover:-translate-y-1 hover:border-emerald-300
                      hover:shadow-md sm:p-6">

                <div class="mb-5 flex items-center justify-between">

                    <span class="flex h-12 w-12 items-center
                                 justify-center rounded-xl
                                 bg-emerald-100 text-lg font-bold
                                 text-emerald-700">

                        {{ $menu['nomor'] }}

                    </span>

                    <span class="text-emerald-600 transition-transform
                                 group-hover:translate-x-1">

                        &rarr;

                    </span>

                </div>

                <h4 class="text-base font-bold text-slate-800
                           sm:text-lg">
                    {{ $menu['judul'] }}
                </h4>

                <p class="mt-3 flex-1 text-sm leading-7 text-slate-500">
                    {{ $menu['deskripsi'] }}
                </p>

                <div class="mt-6 border-t border-slate-100 pt-4">

                    <span class="text-sm font-semibold text-emerald-700">
                        {{ $menu['tombol'] }}
                        &rarr;
                    </span>

                </div>

            </a>

        @endforeach

    </div>

</section>


{{-- INFORMASI SISTEM --}}
<section class="rounded-2xl border border-emerald-100
                bg-white p-5 shadow-sm sm:p-7">

    <div class="mb-5">

        <h3 class="text-lg font-bold text-slate-800 sm:text-xl">
            Informasi Sistem
        </h3>

        <p class="mt-1 text-sm text-slate-500">
            Mengenal metode yang digunakan dalam sistem pakar.
        </p>

    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

        {{-- FORWARD CHAINING --}}
        <div class="rounded-xl border border-emerald-100
                    bg-emerald-50 p-5 sm:p-6">

            <div class="mb-4 flex h-11 w-11 items-center
                        justify-center rounded-xl bg-white
                        text-emerald-700">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="23"
                     height="23"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <circle cx="6" cy="5" r="2"/>
                    <circle cx="6" cy="19" r="2"/>
                    <circle cx="18" cy="12" r="2"/>
                    <path d="M6 7v10"/>
                    <path d="M8 5h5a5 5 0 0 1 5 5"/>
                    <path d="M8 19h5a5 5 0 0 0 5-5"/>

                </svg>

            </div>

            <h4 class="text-base font-bold text-emerald-900">
                Forward Chaining
            </h4>

            <p class="mt-3 text-sm leading-7 text-slate-600">
                Forward Chaining merupakan metode penalaran
                yang dimulai dari fakta berupa gejala yang
                dilaporkan pengguna, kemudian mencocokkannya
                dengan aturan IF-THEN untuk menghasilkan
                kesimpulan awal.
            </p>

        </div>


        {{-- CERTAINTY FACTOR --}}
        <div class="rounded-xl border border-emerald-100
                    bg-emerald-50 p-5 sm:p-6">

            <div class="mb-4 flex h-11 w-11 items-center
                        justify-center rounded-xl bg-white
                        text-emerald-700">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="23"
                     height="23"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <path d="M4 4v16h16"/>
                    <path d="m7 15 4-4 3 2 5-7"/>

                </svg>

            </div>

            <h4 class="text-base font-bold text-emerald-900">
                Certainty Factor
            </h4>

            <p class="mt-3 text-sm leading-7 text-slate-600">
                Certainty Factor digunakan untuk menghitung
                tingkat keyakinan kesimpulan berdasarkan
                bobot pakar dan jawaban pengguna.
                Persentase yang dihasilkan menunjukkan
                keyakinan berdasarkan aturan sistem,
                bukan probabilitas medis terjadinya stroke.
            </p>

        </div>

    </div>


    {{-- PERINGATAN SISTEM --}}
    <div class="mt-5 flex items-start gap-3 rounded-xl
                border border-amber-200 bg-amber-50 p-4">

        <svg xmlns="http://www.w3.org/2000/svg"
             width="21"
             height="21"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="2"
             stroke-linecap="round"
             stroke-linejoin="round"
             class="mt-0.5 shrink-0 text-amber-700"
             aria-hidden="true">

            <circle cx="12" cy="12" r="10"/>
            <path d="M12 8v4"/>
            <path d="M12 16h.01"/>

        </svg>

        <p class="text-sm leading-6 text-amber-900">
            Sistem ini merupakan alat bantu skrining awal,
            bukan pengganti diagnosis dokter.
            Basis aturan dan bobot Certainty Factor harus
            divalidasi oleh pakar sebelum digunakan untuk
            penilaian klinis. Gejala stroke yang muncul
            mendadak memerlukan pertolongan medis darurat,
            tanpa menunggu hasil sistem.
        </p>

    </div>

</section>

@endsection
