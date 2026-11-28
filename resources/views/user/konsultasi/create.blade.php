@extends('layouts.user')

@section('title', 'Konsultasi - Sistem Pakar Deteksi Dini Penyakit Stroke')

@section('content')

<div class="space-y-7">

    {{-- HEADER HALAMAN --}}
    <div>
        <p class="text-sm font-medium text-emerald-700 mb-2">
            Beranda / Konsultasi
        </p>

        <h1 class="text-3xl font-bold text-slate-800">
            Konsultasi Gejala Stroke
        </h1>

        <p class="mt-2 text-slate-600">
            Jawab pertanyaan mengenai gejala yang dialami untuk
            mendapatkan hasil skrining awal menggunakan metode
            Forward Chaining dan Certainty Factor.
        </p>
    </div>

    {{-- PERINGATAN DARURAT --}}
    <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
        <div class="flex items-start gap-4">

            <div class="flex h-12 w-12 shrink-0 items-center
                        justify-center rounded-xl bg-amber-100
                        text-amber-700">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="24" height="24"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <path d="m10.3 3.9-8.1 14A2 2 0 0 0 3.9 21h16.2a2 2 0 0 0 1.7-3l-8.1-14a2 2 0 0 0-3.4-.1Z"/>
                    <path d="M12 9v4"/>
                    <path d="M12 17h.01"/>
                </svg>

            </div>

            <div>
                <h2 class="text-lg font-bold text-amber-900">
                    Informasi Penting
                </h2>

                <p class="mt-2 text-sm leading-7 text-amber-900">
                    Apabila mengalami wajah menurun sebelah,
                    kelemahan satu sisi tubuh, gangguan bicara,
                    atau gangguan penglihatan secara mendadak,
                    segera cari pertolongan medis darurat.
                    Jangan menunggu hasil konsultasi sistem.
                </p>
            </div>

        </div>
    </div>

    {{-- PETUNJUK --}}
    <div class="rounded-2xl border border-emerald-100
                bg-white p-6 shadow-sm">

        <div class="flex items-start gap-4">

            <div class="flex h-12 w-12 shrink-0 items-center
                        justify-center rounded-xl bg-emerald-100
                        text-emerald-700">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="24" height="24"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M12 16v-4"/>
                    <path d="M12 8h.01"/>
                </svg>

            </div>

            <div>
                <h2 class="text-lg font-bold text-slate-800">
                    Petunjuk Konsultasi
                </h2>

                <p class="mt-2 text-sm leading-7 text-slate-600">
                    Bacalah setiap gejala dengan teliti.
                    Pilih tingkat keyakinan sesuai kondisi yang
                    benar-benar dialami. Apabila tidak mengalami
                    suatu gejala, pilih "Tidak".
                </p>

                <p class="mt-2 text-sm leading-7 text-slate-600">
                    Sistem akan memproses jawaban berdasarkan
                    basis aturan dan nilai keyakinan pakar.
                    Hasil yang diperoleh merupakan informasi
                    skrining awal, bukan diagnosis medis.
                </p>
            </div>

        </div>
    </div>

    {{-- VALIDASI --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-200
                    bg-red-50 p-4 text-red-700">

            <p class="font-semibold mb-2">
                Periksa kembali jawaban konsultasi:
            </p>

            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    {{-- FORM KONSULTASI --}}
    <form method="POST"
          action="{{ route('user.konsultasi.store') }}"
          class="overflow-hidden rounded-2xl border
                 border-emerald-100 bg-white shadow-sm">

        @csrf

        {{-- HEADER FORM --}}
        <div class="border-b border-slate-100 px-6 py-6">

            <div class="flex flex-col gap-3 sm:flex-row
                        sm:items-center sm:justify-between">

                <div>
                    <h2 class="text-xl font-bold text-slate-800">
                        Daftar Gejala
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Pilih tingkat keyakinan untuk setiap gejala.
                    </p>
                </div>

                <span class="inline-flex w-fit items-center
                             rounded-full bg-emerald-100
                             px-4 py-2 text-sm font-semibold
                             text-emerald-800">

                    {{ $gejalas->count() }} Gejala Aktif

                </span>

            </div>

        </div>

        {{-- DAFTAR GEJALA --}}
        <div class="divide-y divide-slate-100">

            @forelse($gejalas as $gejala)

                <div class="px-6 py-6 transition-colors
                            hover:bg-emerald-50/40">

                    <div class="flex flex-col gap-5
                                lg:flex-row lg:items-center
                                lg:justify-between">

                        {{-- INFORMASI GEJALA --}}
                        <div class="flex flex-1 items-start gap-4">

                            <div class="flex h-11 w-11 shrink-0
                                        items-center justify-center
                                        rounded-xl bg-emerald-100
                                        text-emerald-700">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     width="22" height="22"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <path d="M9 12h6"/>
                                    <path d="M12 9v6"/>
                                    <circle cx="12" cy="12" r="9"/>
                                </svg>

                            </div>

                            <div>
                                <span class="inline-block rounded-md
                                             bg-emerald-50 px-2 py-1
                                             text-xs font-semibold
                                             text-emerald-700">
                                    {{ $gejala->kode_gejala }}
                                </span>

                                <h3 class="mt-2 font-semibold
                                           text-slate-800">
                                    {{ $gejala->nama_gejala }}
                                </h3>

                                @if($gejala->deskripsi)
                                    <p class="mt-1 text-sm
                                              leading-6 text-slate-500">
                                        {{ $gejala->deskripsi }}
                                    </p>
                                @endif

                            </div>

                        </div>

                        {{-- PILIHAN CF --}}
                        <div class="w-full lg:w-72">

                            <label for="jawaban-{{ $gejala->id }}"
                                   class="mb-2 block text-sm
                                          font-medium text-slate-700">
                                Tingkat Keyakinan
                            </label>

                            <select
                                id="jawaban-{{ $gejala->id }}"
                                name="jawaban[{{ $gejala->id }}]"
                                required
                                class="w-full rounded-xl border
                                       border-slate-300 bg-white
                                       px-4 py-3 text-sm
                                       text-slate-700
                                       focus:border-emerald-500
                                       focus:outline-none
                                       focus:ring-2
                                       focus:ring-emerald-200">

                                @foreach([
                                    '0' => 'Tidak',
                                    '0.2' => 'Tidak Yakin',
                                    '0.4' => 'Kurang Yakin',
                                    '0.6' => 'Cukup Yakin',
                                    '0.8' => 'Yakin',
                                    '1' => 'Sangat Yakin'
                                ] as $nilai => $label)

                                    <option value="{{ $nilai }}"
                                        @selected(
                                            (string) old(
                                                'jawaban.'.$gejala->id,
                                                '0'
                                            ) === (string) $nilai
                                        )>
                                        {{ $label }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </div>

                </div>

            @empty

                <div class="px-6 py-12 text-center">

                    <p class="font-medium text-slate-700">
                        Belum ada gejala aktif.
                    </p>

                    <p class="mt-2 text-sm text-slate-500">
                        Konsultasi belum dapat dilakukan.
                        Silakan coba kembali nanti.
                    </p>

                </div>

            @endforelse

        </div>

        
    {{-- FOOTER FORM --}}
    <div class="border-t border-emerald-100 bg-emerald-50/50 px-6 py-6">

    <div class="flex flex-col gap-4 sm:flex-row
                sm:items-center sm:justify-between">

        <p class="text-sm text-slate-600">
            Pastikan seluruh jawaban telah sesuai
            dengan kondisi yang dialami.
        </p>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">

            {{-- TOMBOL KEMBALI KE DASHBOARD --}}
            <a href="{{ route('user.dashboard') }}"
                        class="inline-flex items-center gap-2
                                rounded-xl border border-slate-200
                                bg-white px-5 py-3 font-semibold
                                text-slate-700 hover:bg-slate-100">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="20" height="20"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <path d="m12 19-7-7 7-7"/>
                    <path d="M19 12H5"/>
                </svg>

                Kembali ke Dashboard
            </a>

            {{-- TOMBOL PROSES KONSULTASI --}}
            @if($gejalas->isNotEmpty())
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2
                               rounded-xl bg-emerald-600
                               px-6 py-3 font-semibold
                               text-white transition-colors
                               hover:bg-emerald-700">

                    Proses Konsultasi

                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="20" height="20"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M5 12h14"/>
                        <path d="m12 5 7 7-7 7"/>
                    </svg>

                </button>
            @endif

        </div>
    </div>
    </div>

    </form>

</div>

@endsection
