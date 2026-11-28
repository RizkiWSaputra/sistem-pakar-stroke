@extends('layouts.user')

@section('title', 'Hasil Konsultasi - Sistem Pakar Deteksi Dini Penyakit Stroke')

@section('content')

@php
    // Hasil telah diurutkan berdasarkan CF terbesar oleh service.
    $daftarHasil = collect($hasil ?? []);
    $hasilUtama = $daftarHasil->first();

    $persentaseUtama = $hasilUtama
        ? max(0, min(100, (float) ($hasilUtama['persentase_cf'] ?? 0)))
        : 0;

    // Label jawaban sesuai pilihan pada form konsultasi.
    $pilihanCF = [
        '0.0' => 'Tidak',
        '0.2' => 'Tidak Yakin',
        '0.4' => 'Kurang Yakin',
        '0.6' => 'Cukup Yakin',
        '0.8' => 'Yakin',
        '1.0' => 'Sangat Yakin',
    ];

    // Mengambil gejala yang dilaporkan pengguna.
    $gejalaDilaporkan = collect($jawaban ?? [])
        ->filter(fn ($cf) => (float) $cf > 0);

    $namaGejala = \App\Models\Gejala::whereIn(
        'id',
        $gejalaDilaporkan->keys()->all()
    )->get()->keyBy('id');
@endphp

<div class="space-y-7">

    {{-- ================================================= --}}
    {{-- HEADER HALAMAN --}}
    {{-- ================================================= --}}

    <div>
        <p class="mb-2 text-sm font-medium text-emerald-700">
            <a href="{{ route('user.dashboard') }}"
               class="hover:underline">
                Beranda
            </a>
            <span class="mx-1 text-slate-400">/</span>
            <a href="{{ route('user.konsultasi.create') }}"
               class="hover:underline">
                Konsultasi
            </a>
            <span class="mx-1 text-slate-400">/</span>
            Hasil
        </p>

        <h1 class="text-3xl font-bold text-slate-800">
            Hasil Konsultasi
        </h1>

        <p class="mt-2 leading-7 text-slate-600">
            Berikut hasil skrining awal berdasarkan jawaban
            yang telah diproses menggunakan metode
            Forward Chaining dan Certainty Factor.
        </p>
    </div>

    {{-- ================================================= --}}
    {{-- PERINGATAN MEDIS --}}
    {{-- ================================================= --}}

    <div class="rounded-2xl border border-amber-200
                bg-amber-50 p-5">

        <div class="flex items-start gap-4">

            <div class="flex h-12 w-12 shrink-0
                        items-center justify-center
                        rounded-xl bg-amber-100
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
                    Hasil konsultasi ini merupakan skrining awal,
                    bukan diagnosis medis dan tidak dapat
                    menyingkirkan kemungkinan stroke.

                    Jika mengalami wajah menurun sebelah,
                    kelemahan satu sisi tubuh, gangguan bicara,
                    atau gejala stroke lain secara mendadak,
                    segera cari pertolongan medis darurat.

                    Jangan menunggu hasil sistem atau
                    menggunakan nilai CF untuk menunda
                    pemeriksaan medis.
                </p>
            </div>

        </div>
    </div>

    {{-- ================================================= --}}
    {{-- HASIL KONSULTASI UTAMA --}}
    {{-- ================================================= --}}

    @if($hasilUtama)

        <div class="overflow-hidden rounded-2xl
                    border border-emerald-100
                    bg-white shadow-sm">

            <div class="p-6 md:p-8">

                {{-- JUDUL KARTU --}}

                <div class="flex items-center gap-4">

                    <div class="flex h-14 w-14 shrink-0
                                items-center justify-center
                                rounded-xl bg-emerald-100
                                text-emerald-700">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             width="26" height="26"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <rect x="5" y="4"
                                  width="14" height="17"
                                  rx="2"/>
                            <path d="M9 4.5h6"/>
                            <path d="M9 11h6"/>
                            <path d="M9 15h6"/>

                        </svg>
                    </div>

                    <div>
                        <p class="text-sm font-medium
                                  text-emerald-700">
                            Hasil Evaluasi Sistem
                        </p>

                        <h2 class="text-xl font-bold
                                   text-slate-800">
                            Kesimpulan Skrining Awal
                        </h2>
                    </div>

                </div>

                {{-- KESIMPULAN --}}

                <div class="mt-7">

                    <span class="inline-flex rounded-lg
                                 bg-emerald-50 px-3 py-1
                                 text-sm font-semibold
                                 text-emerald-700">

                        {{ $hasilUtama['kode_kesimpulan'] }}

                    </span>

                    <h3 class="mt-3 text-xl font-bold
                               leading-relaxed text-slate-800">

                        {{ $hasilUtama['nama_kesimpulan'] }}

                    </h3>

                    @if(!empty($hasilUtama['deskripsi']))

                        <p class="mt-3 leading-7 text-slate-600">
                            {{ $hasilUtama['deskripsi'] }}
                        </p>

                    @endif

                </div>

                {{-- ========================================= --}}
                {{-- NILAI CERTAINTY FACTOR --}}
                {{-- ========================================= --}}

                <div class="mt-7 rounded-xl
                            border border-emerald-100
                            bg-emerald-50/60 p-6">

                    <div class="flex items-center gap-2">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             width="20" height="20"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             class="text-emerald-700">

                            <path d="M3 3v18h18"/>
                            <path d="m7 15 4-4 3 3 6-7"/>

                        </svg>

                        <p class="font-semibold text-slate-700">
                            Nilai Certainty Factor (CF)
                        </p>

                    </div>

                    <p class="mt-4 text-4xl font-bold
                              text-emerald-700">

                        {{ number_format(
                            $persentaseUtama,
                            2,
                            ',',
                            '.'
                        ) }}%

                    </p>

                    {{-- PROGRESS BAR --}}

                    <div class="mt-4 h-3 overflow-hidden
                                rounded-full bg-emerald-100">

                        <div
                            class="h-full rounded-full
                                   bg-emerald-600"
                            style="width: {{ $persentaseUtama }}%">
                        </div>

                    </div>

                    <p class="mt-3 text-sm leading-6
                              text-slate-600">

                        Nilai keyakinan hasil inferensi sistem
                        berdasarkan aturan yang terpenuhi
                        dan bobot keyakinan pakar.

                    </p>

                </div>

                {{-- ========================================= --}}
                {{-- PENJELASAN NILAI CF --}}
                {{-- ========================================= --}}

                <div class="mt-6 rounded-xl
                            border border-sky-100
                            bg-sky-50 p-5">

                    <div class="flex items-start gap-3">

                        <div class="mt-0.5 shrink-0
                                    text-sky-700">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 width="22" height="22"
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
                            <h3 class="font-bold text-sky-900">
                                Apa Arti Hasil Ini?
                            </h3>

                            <p class="mt-2 text-sm leading-7
                                      text-sky-900">

                                {{ $hasilUtama['penjelasan_cf']
                                    ?? 'Nilai Certainty Factor menunjukkan tingkat keyakinan hasil inferensi berdasarkan aturan dan bobot pakar. Nilai ini bukan probabilitas medis terkena stroke.' }}

                            </p>

                            <p class="mt-3 text-sm leading-7
                                      text-sky-900">

                                <strong>
                                    Penting:
                                </strong>

                                Nilai CF bukan ukuran tingkat
                                keparahan penyakit dan tidak
                                dapat digunakan untuk memastikan
                                atau menyingkirkan diagnosis stroke.

                            </p>
                        </div>

                    </div>

                </div>

                {{-- ========================================= --}}
                {{-- REKOMENDASI BERDASARKAN HASIL SISTEM --}}
                {{-- ========================================= --}}

                <div class="mt-7">

                    <div class="flex items-center gap-3">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             width="22" height="22"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             class="text-emerald-700">

                            <rect x="4" y="3"
                                  width="16" height="18"
                                  rx="2"/>
                            <path d="m8 12 2 2 5-5"/>

                        </svg>

                        <h3 class="text-lg font-bold
                                   text-slate-800">

                            Rekomendasi Berdasarkan
                            Hasil Sistem

                        </h3>

                    </div>

                    <div class="mt-4 rounded-xl
                                border border-emerald-100
                                bg-emerald-50 p-5">

                        <p class="whitespace-pre-line
                                  leading-7 text-slate-700">

                            {{ $hasilUtama['rekomendasi']
                                ?: 'Silakan berkonsultasi dengan tenaga medis untuk evaluasi lebih lanjut.' }}

                        </p>

                    </div>

                </div>

                {{-- ========================================= --}}
                {{-- ATURAN YANG TERPENUHI --}}
                {{-- ========================================= --}}

                @if(!empty($hasilUtama['aturan']))

                    <div class="mt-7 border-t
                                border-slate-100 pt-6">

                        <div class="flex items-center gap-3">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 width="22" height="22"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2"
                                 stroke-linecap="round"
                                 stroke-linejoin="round"
                                 class="text-emerald-700">

                                <path d="M8 6h13"/>
                                <path d="M8 12h13"/>
                                <path d="M8 18h13"/>
                                <path d="M3 6h.01"/>
                                <path d="M3 12h.01"/>
                                <path d="M3 18h.01"/>

                            </svg>

                            <h3 class="text-lg font-bold
                                       text-slate-800">
                                Aturan yang Terpenuhi
                            </h3>

                        </div>

                        <p class="mt-2 text-sm
                                  leading-6 text-slate-500">

                            Informasi berikut menunjukkan
                            aturan yang digunakan dalam
                            menghasilkan kesimpulan sistem.

                        </p>

                        <div class="mt-4 space-y-3">

                            @foreach($hasilUtama['aturan'] as $aturan)

                                <div class="flex flex-col gap-2
                                            rounded-xl border
                                            border-slate-200 p-4
                                            sm:flex-row
                                            sm:items-center
                                            sm:justify-between">

                                    <span class="font-semibold
                                                 text-slate-700">

                                        {{ $aturan['kode_aturan'] }}

                                    </span>

                                    <span class="text-sm
                                                 font-semibold
                                                 text-emerald-700">

                                        CF Aturan:
                                        {{ number_format(
                                            (float) $aturan['cf_aturan'] * 100,
                                            2,
                                            ',',
                                            '.'
                                        ) }}%

                                    </span>

                                </div>

                            @endforeach

                        </div>

                    </div>

                @endif

            </div>
        </div>

        {{-- ================================================= --}}
        {{-- HASIL KESIMPULAN LAINNYA --}}
        {{-- ================================================= --}}

        @if($daftarHasil->count() > 1)

            <div class="rounded-2xl border
                        border-emerald-100
                        bg-white p-6 shadow-sm">

                <div class="flex items-center gap-3">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="22" height="22"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         class="text-emerald-700">

                        <rect x="4" y="4"
                              width="16" height="16"
                              rx="2"/>
                        <path d="M8 10h8"/>
                        <path d="M8 14h6"/>

                    </svg>

                    <h2 class="text-lg font-bold text-slate-800">
                        Kesimpulan Sistem Lainnya
                    </h2>

                </div>

                <p class="mt-2 text-sm text-slate-500">
                    Kesimpulan tambahan dari basis aturan
                    yang juga terpenuhi.
                </p>

                <div class="mt-5 space-y-4">

                    @foreach($daftarHasil->skip(1) as $item)

                        <div class="rounded-xl border
                                    border-slate-200 p-5">

                            <span class="text-xs font-bold
                                         text-emerald-700">
                                {{ $item['kode_kesimpulan'] }}
                            </span>

                            <h3 class="mt-2 font-bold
                                       text-slate-800">

                                {{ $item['nama_kesimpulan'] }}

                            </h3>

                            @if(!empty($item['deskripsi']))

                                <p class="mt-2 text-sm
                                          leading-6 text-slate-600">

                                    {{ $item['deskripsi'] }}

                                </p>

                            @endif

                            <p class="mt-3 text-lg font-bold
                                      text-emerald-700">

                                CF:
                                {{ number_format(
                                    (float) $item['persentase_cf'],
                                    2,
                                    ',',
                                    '.'
                                ) }}%

                            </p>

                            @if(!empty($item['rekomendasi']))

                                <div class="mt-3 rounded-lg
                                            bg-emerald-50 p-4">

                                    <p class="text-sm leading-7
                                              text-slate-700">

                                        {{ $item['rekomendasi'] }}

                                    </p>

                                </div>

                            @endif

                        </div>

                    @endforeach

                </div>

            </div>

        @endif

    @else

        {{-- ================================================= --}}
        {{-- TIDAK ADA KESIMPULAN --}}
        {{-- ================================================= --}}

        <div class="rounded-2xl border
                    border-emerald-100
                    bg-white p-6 shadow-sm">

            <div class="flex items-center gap-4">

                <div class="flex h-12 w-12
                            items-center justify-center
                            rounded-xl bg-slate-100
                            text-slate-600">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="24" height="24"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 8v4"/>
                        <path d="M12 16h.01"/>

                    </svg>

                </div>

                <h2 class="text-xl font-bold text-slate-800">
                    Belum Ada Kesimpulan Sistem
                </h2>

            </div>

            <p class="mt-4 leading-7 text-slate-600">
                Berdasarkan jawaban yang diberikan,
                belum ada aturan aktif yang menghasilkan
                kesimpulan dalam basis pengetahuan sistem.
            </p>

            <p class="mt-3 leading-7 text-slate-600">
                Kondisi ini tidak berarti pengguna
                bebas dari penyakit stroke.

                Jika mengalami gejala stroke secara
                mendadak, segera cari pertolongan
                medis darurat.
            </p>

        </div>

    @endif

    {{-- ================================================= --}}
    {{-- RINGKASAN JAWABAN KONSULTASI --}}
    {{-- ================================================= --}}

    <div class="overflow-hidden rounded-2xl
                border border-emerald-100
                bg-white shadow-sm">

        <div class="border-b border-slate-100 p-6">

            <div class="flex items-center gap-3">

                <div class="flex h-12 w-12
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

                        <rect x="4" y="3"
                              width="16" height="18"
                              rx="2"/>
                        <path d="m8 12 2 2 5-5"/>

                    </svg>

                </div>

                <div>
                    <h2 class="text-lg font-bold text-slate-800">
                        Ringkasan Jawaban Konsultasi
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Daftar gejala yang dilaporkan pengguna.
                    </p>
                </div>

            </div>

        </div>

        <div class="divide-y divide-slate-100">

            @forelse($gejalaDilaporkan as $gejalaId => $cf)

                @php
                    $gejala = $namaGejala->get($gejalaId);

                    $labelCF = $pilihanCF[
                        number_format((float) $cf, 1, '.', '')
                    ] ?? 'CF Pengguna: '.$cf;
                @endphp

                <div class="flex flex-col gap-3
                            px-6 py-4
                            sm:flex-row sm:items-center
                            sm:justify-between">

                    <div>

                        <p class="font-semibold text-slate-800">

                            {{ $gejala?->kode_gejala ?? 'Gejala' }}
                            -
                            {{ $gejala?->nama_gejala
                                ?? 'Data gejala tidak tersedia' }}

                        </p>

                    </div>

                    <span class="inline-flex w-fit
                                 rounded-lg bg-emerald-100
                                 px-3 py-2 text-sm
                                 font-semibold text-emerald-800">

                        {{ $labelCF }}

                    </span>

                </div>

            @empty

                <div class="p-6 text-sm text-slate-600">
                    Tidak ada gejala yang dilaporkan
                    dalam konsultasi ini.
                </div>

            @endforelse

        </div>

    </div>

    {{-- ================================================= --}}
    {{-- TOMBOL NAVIGASI --}}
    {{-- ================================================= --}}

    <div class="flex flex-col gap-3
                sm:flex-row sm:flex-wrap
                sm:justify-between">

        {{-- KEMBALI KE DASHBOARD --}}

        <a href="{{ route('user.dashboard') }}"
           class="inline-flex items-center
                  justify-center gap-2
                  rounded-xl border border-slate-200
                  bg-white px-6 py-3
                  font-semibold text-slate-700
                  transition-colors hover:bg-slate-100">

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

        <div class="flex flex-col gap-3 sm:flex-row">

            {{-- KONSULTASI ULANG --}}

            <a href="{{ route('user.konsultasi.create') }}"
               class="inline-flex items-center
                      justify-center gap-2
                      rounded-xl border border-emerald-200
                      bg-white px-6 py-3
                      font-semibold text-emerald-700
                      transition-colors hover:bg-emerald-50">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="20" height="20"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M3 12a9 9 0 1 0 3-6.7"/>
                    <path d="M3 3v6h6"/>

                </svg>

                Konsultasi Ulang

            </a>

            {{-- LIHAT RIWAYAT --}}

            <a href="{{ route('user.konsultasi.riwayat') }}"
               class="inline-flex items-center
                      justify-center gap-2
                      rounded-xl bg-emerald-600
                      px-6 py-3 font-semibold
                      text-white transition-colors
                      hover:bg-emerald-700">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="20" height="20"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M3 12a9 9 0 1 0 3-6.7"/>
                    <path d="M3 3v6h6"/>
                    <path d="M12 7v5l3 2"/>

                </svg>

                Lihat Riwayat

            </a>

        </div>

    </div>

</div>

@endsection
