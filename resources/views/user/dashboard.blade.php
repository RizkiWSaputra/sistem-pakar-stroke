@extends('layouts.user')

@section('title', 'Dashboard Pengguna - Sistem Pakar Stroke')

@section('content')

{{-- HEADER DASHBOARD --}}
<section class="mb-8">

    <p class="mb-2 text-sm font-semibold text-emerald-700">
        Beranda / Dashboard Pengguna
    </p>

    <h1 class="text-3xl font-bold text-slate-800">
        Dashboard Pengguna
    </h1>

    <p class="mt-3 leading-7 text-slate-600">
        Selamat datang,
        <span class="font-semibold">{{ auth()->user()->name }}</span>!
        Gunakan sistem untuk melakukan skrining awal penyakit stroke.
    </p>

</section>


{{-- 1. INFORMASI UTAMA SISTEM --}}
<section class="mb-6 rounded-2xl border border-emerald-100 bg-white p-7 shadow-sm">

    <div class="flex flex-col items-start gap-5 sm:flex-row">

        {{-- ICON BRAIN --}}
        <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700">

            <svg xmlns="http://www.w3.org/2000/svg"
                 width="32"
                 height="32"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <path d="M12 18V5"/>
                <path d="M15 13a4.17 4.17 0 0 1-3-4 4.17 4.17 0 0 1-3 4"/>
                <path d="M17.6 6.5A3 3 0 0 0 12 5a3 3 0 0 0-5.6 1.5A4 4 0 0 0 5 13a4 4 0 0 0 7 3 4 4 0 0 0 7-3 4 4 0 0 0-1.4-6.5Z"/>

            </svg>

        </div>

        <div class="flex-1">

            <h2 class="text-xl font-bold text-slate-800">
                Sistem Pakar Deteksi Dini Penyakit Stroke
            </h2>

            <p class="mt-3 leading-7 text-slate-600">
                Sistem ini membantu pengguna melakukan skrining awal
                berdasarkan gejala yang dilaporkan menggunakan metode

                <span class="font-semibold text-emerald-700">
                    Forward Chaining
                </span>

                dan

                <span class="font-semibold text-emerald-700">
                    Certainty Factor
                </span>.

                Hasil yang diberikan berupa informasi awal berdasarkan
                basis pengetahuan sistem pakar, bukan diagnosis medis.
            </p>

            <div class="mt-4 flex flex-wrap gap-2">

                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">
                    Berbasis Web
                </span>

                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">
                    Forward Chaining
                </span>

                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">
                    Certainty Factor
                </span>

            </div>

        </div>

    </div>

</section>


{{-- 2. INFORMASI SISTEM --}}
<section class="mb-6 rounded-2xl border border-emerald-100 bg-white p-7 shadow-sm">

    <div class="mb-6">

        <h2 class="text-xl font-bold text-slate-800">
            Informasi Sistem
        </h2>

        <p class="mt-2 text-sm leading-6 text-slate-500">
            Mengenal metode yang digunakan dalam proses
            skrining awal penyakit stroke.
        </p>

    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

        {{-- FORWARD CHAINING --}}
        <div class="rounded-xl border border-emerald-100 bg-emerald-50 p-6">

            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-white text-emerald-700">

                {{-- ICON GIT BRANCH --}}
                <svg xmlns="http://www.w3.org/2000/svg"
                     width="25"
                     height="25"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <circle cx="6" cy="3" r="2"/>
                    <path d="M6 5v12"/>
                    <circle cx="6" cy="19" r="2"/>
                    <circle cx="18" cy="6" r="2"/>
                    <path d="M18 8a6 6 0 0 1-6 6H6"/>

                </svg>

            </div>

            <h3 class="text-lg font-bold text-emerald-900">
                Forward Chaining
            </h3>

            <p class="mt-3 text-sm leading-7 text-slate-600">
                Forward Chaining merupakan metode penalaran
                yang dimulai dari fakta berupa gejala yang
                dilaporkan pengguna, kemudian mencocokkannya
                dengan aturan IF-THEN untuk menghasilkan
                kesimpulan awal.
            </p>

        </div>


        {{-- CERTAINTY FACTOR --}}
        <div class="rounded-xl border border-emerald-100 bg-emerald-50 p-6">

            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-white text-emerald-700">

                {{-- ICON CHART --}}
                <svg xmlns="http://www.w3.org/2000/svg"
                     width="25"
                     height="25"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M3 3v18h18"/>
                    <path d="m7 16 4-5 4 3 5-7"/>

                </svg>

            </div>

            <h3 class="text-lg font-bold text-emerald-900">
                Certainty Factor
            </h3>

            <p class="mt-3 text-sm leading-7 text-slate-600">
                Certainty Factor digunakan untuk menghitung
                tingkat keyakinan kesimpulan berdasarkan
                bobot keyakinan pakar dan jawaban pengguna.

                Persentase yang dihasilkan menunjukkan
                keyakinan berdasarkan aturan sistem,
                bukan probabilitas medis terjadinya stroke.
            </p>

        </div>

    </div>

</section>


{{-- 3. CARA MENGGUNAKAN SISTEM --}}
<section class="mb-6 rounded-2xl border border-emerald-100 bg-white p-7 shadow-sm">

    <div class="mb-6">

        <h2 class="text-xl font-bold text-slate-800">
            Cara Menggunakan Sistem
        </h2>

        <p class="mt-2 text-sm text-slate-500">
            Ikuti langkah berikut untuk melakukan konsultasi penyakit.
        </p>

    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-4">

        {{-- LANGKAH 1 --}}
        <div class="rounded-xl bg-emerald-50 p-5">

            <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-full bg-emerald-600 font-bold text-white">
                1
            </div>

            <h3 class="font-bold text-slate-800">
                Mulai Konsultasi
            </h3>

            <p class="mt-2 text-sm leading-6 text-slate-600">
                Klik menu Mulai Konsultasi untuk membuka
                formulir pertanyaan gejala.
            </p>

        </div>


        {{-- LANGKAH 2 --}}
        <div class="rounded-xl bg-emerald-50 p-5">

            <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-full bg-emerald-600 font-bold text-white">
                2
            </div>

            <h3 class="font-bold text-slate-800">
                Isi Gejala
            </h3>

            <p class="mt-2 text-sm leading-6 text-slate-600">
                Jawab setiap pertanyaan sesuai gejala
                yang benar-benar dialami.
            </p>

        </div>


        {{-- LANGKAH 3 --}}
        <div class="rounded-xl bg-emerald-50 p-5">

            <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-full bg-emerald-600 font-bold text-white">
                3
            </div>

            <h3 class="font-bold text-slate-800">
                Lihat Hasil
            </h3>

            <p class="mt-2 text-sm leading-6 text-slate-600">
                Sistem memproses jawaban menggunakan
                Forward Chaining dan Certainty Factor.
            </p>

        </div>


        {{-- LANGKAH 4 --}}
        <div class="rounded-xl bg-emerald-50 p-5">

            <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-full bg-emerald-600 font-bold text-white">
                4
            </div>

            <h3 class="font-bold text-slate-800">
                Riwayat Konsultasi
            </h3>

            <p class="mt-2 text-sm leading-6 text-slate-600">
                Lihat kembali hasil konsultasi
                sebelumnya melalui menu Riwayat.
            </p>

        </div>

    </div>

</section>


{{-- 4. MENU UTAMA --}}
<section class="grid grid-cols-1 gap-6 md:grid-cols-2">

    {{-- KONSULTASI GEJALA --}}
    <article class="flex flex-col rounded-2xl border border-emerald-100 bg-white p-7 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">

        {{-- ICON CLIPBOARD --}}
        <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">

            <svg xmlns="http://www.w3.org/2000/svg"
                 width="28"
                 height="28"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <rect x="8" y="3" width="8" height="4" rx="1"/>
                <path d="M8 5H6a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/>
                <path d="M8 12h8"/>
                <path d="M8 16h8"/>

            </svg>

        </div>

        <h2 class="text-xl font-bold text-slate-800">
            Konsultasi Gejala
        </h2>

        <p class="mt-4 flex-1 leading-7 text-slate-600">
            Jawab pertanyaan mengenai gejala yang dialami untuk
            memperoleh informasi skrining awal berdasarkan aturan
            sistem pakar dan tingkat keyakinan yang diberikan.
        </p>

        <div class="mt-7">

            <a href="{{ route('user.konsultasi.create') }}"
               class="inline-flex items-center gap-3 rounded-lg bg-emerald-600 px-5 py-3 font-medium text-white transition hover:bg-emerald-700">

                Mulai Konsultasi

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="18"
                     height="18"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M5 12h14"/>
                    <path d="m12 5 7 7-7 7"/>

                </svg>

            </a>

        </div>

    </article>


    {{-- RIWAYAT KONSULTASI --}}
    <article class="flex flex-col rounded-2xl border border-emerald-100 bg-white p-7 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">

        {{-- ICON HISTORY --}}
        <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">

            <svg xmlns="http://www.w3.org/2000/svg"
                 width="28"
                 height="28"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <path d="M3 12a9 9 0 1 0 3-6.7"/>
                <path d="M3 3v6h6"/>
                <path d="M12 7v5l3 2"/>

            </svg>

        </div>

        <h2 class="text-xl font-bold text-slate-800">
            Riwayat Konsultasi
        </h2>

        <p class="mt-4 flex-1 leading-7 text-slate-600">
            Lihat kembali hasil konsultasi sebelumnya, termasuk
            gejala yang dilaporkan, nilai Certainty Factor,
            kesimpulan awal, dan rekomendasi yang diberikan sistem.
        </p>

        <div class="mt-7">

            <a href="{{ route('user.konsultasi.riwayat') }}"
               class="inline-flex items-center gap-3 rounded-lg bg-emerald-600 px-5 py-3 font-medium text-white transition hover:bg-emerald-700">

                Lihat Riwayat

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="18"
                     height="18"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M5 12h14"/>
                    <path d="m12 5 7 7-7 7"/>

                </svg>

            </a>

        </div>

    </article>

</section>


{{-- 5. INFORMASI PENTING --}}
<section class="mt-8 rounded-2xl border border-amber-200 bg-amber-50 p-6">

    <div class="flex items-start gap-4">

        {{-- ICON WARNING --}}
        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">

            <svg xmlns="http://www.w3.org/2000/svg"
                 width="26"
                 height="26"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <path d="m10.3 3.9-8.1 14A2 2 0 0 0 3.9 21h16.2a2 2 0 0 0 1.7-3.1l-8.1-14a2 2 0 0 0-3.4 0z"/>
                <path d="M12 9v4"/>
                <path d="M12 17h.01"/>

            </svg>

        </div>

        <div>

            <h3 class="text-lg font-bold text-amber-900">
                Informasi Penting
            </h3>

            <p class="mt-3 leading-7 text-amber-900">
                Sistem Pakar Deteksi Dini Penyakit Stroke hanya
                digunakan sebagai alat bantu skrining awal
                dan tidak menggantikan pemeriksaan dokter.

                Jika mengalami gejala stroke mendadak seperti
                wajah menurun sebelah, kelemahan satu sisi tubuh,
                atau gangguan bicara, segera cari pertolongan
                medis darurat.

                Jangan menunggu hasil konsultasi dari sistem.
            </p>

        </div>

    </div>

</section>

@endsection
