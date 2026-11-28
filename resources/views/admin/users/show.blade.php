@extends('layouts.admin')

@section('title', 'Detail Pengguna - Sistem Pakar Stroke')

@section('content')

    <!-- HEADER HALAMAN -->
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">

        <div>
            <p class="text-sm font-semibold text-emerald-700 mb-2">
                Administrasi Sistem / Manajemen Pengguna
            </p>

            <h2 class="text-3xl font-bold text-slate-800">
                Detail Pengguna
            </h2>

            <p class="text-slate-600 mt-2">
                Informasi akun dan riwayat aktivitas konsultasi pengguna.
            </p>
        </div>

        <a href="{{ route('admin.users.index') }}"
           class="inline-flex items-center justify-center
                  bg-emerald-600 hover:bg-emerald-700
                  text-white px-5 py-3 rounded-lg
                  font-semibold transition">
            ← Kembali ke Pengguna
        </a>

    </div>

    <!-- PESAN BERHASIL -->
    @if(session('success'))
        <div class="bg-emerald-100 border border-emerald-300
                    text-emerald-800 px-5 py-4 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <!-- INFORMASI PENGGUNA -->
    <div class="bg-white rounded-2xl shadow-sm
                border border-emerald-100 p-6 mb-8">

        <div class="flex flex-wrap items-center
                    justify-between gap-4 mb-6">

            <div class="flex items-center gap-4">

                <!-- AVATAR -->
                <div class="w-16 h-16 rounded-full
                            bg-emerald-100 text-emerald-800
                            flex items-center justify-center
                            text-2xl font-bold shrink-0">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div>
                    <h3 class="text-xl font-bold text-slate-800">
                        {{ $user->name }}
                    </h3>

                    <p class="text-slate-500 mt-1 break-all">
                        {{ $user->email }}
                    </p>

                    <div class="mt-3">
                        @if($user->role === 'admin')
                            <span class="inline-flex items-center
                                         bg-emerald-100 text-emerald-800
                                         px-3 py-1 rounded-full
                                         text-xs font-semibold">
                                Administrator
                            </span>
                        @else
                            <span class="inline-flex items-center
                                         bg-blue-100 text-blue-800
                                         px-3 py-1 rounded-full
                                         text-xs font-semibold">
                                Pengguna
                            </span>
                        @endif
                    </div>
                </div>

            </div>

            <!-- TOMBOL EDIT -->
            <a href="{{ route('admin.users.edit', $user->id) }}"
               class="inline-flex items-center justify-center
                      bg-emerald-600 hover:bg-emerald-700
                      text-white px-5 py-3 rounded-lg
                      font-semibold transition">
                Edit Pengguna
            </a>

        </div>

        <!-- STATISTIK AKUN -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            <!-- TANGGAL REGISTRASI -->
            <div class="bg-emerald-50 rounded-xl p-5">
                <p class="text-sm font-medium text-slate-500">
                    Tanggal Registrasi
                </p>

                <p class="font-semibold text-slate-800 mt-2">
                    {{ $user->created_at?->format('d/m/Y H:i') ?? '-' }}
                </p>
            </div>

            <!-- JUMLAH KONSULTASI -->
            <div class="bg-emerald-50 rounded-xl p-5">
                <p class="text-sm font-medium text-slate-500">
                    Jumlah Konsultasi
                </p>

                <h4 class="text-3xl font-bold text-emerald-700 mt-2">
                    {{ $jumlahKonsultasi }}
                </h4>
            </div>

            <!-- STATUS EMAIL -->
            <div class="bg-emerald-50 rounded-xl p-5">
                <p class="text-sm font-medium text-slate-500">
                    Status Verifikasi Email
                </p>

                <div class="mt-3">
                    @if($user->email_verified_at)
                        <span class="inline-flex items-center
                                     bg-emerald-100 text-emerald-800
                                     px-3 py-2 rounded-lg
                                     text-sm font-semibold">
                            Terverifikasi
                        </span>
                    @else
                        <span class="inline-flex items-center
                                     bg-amber-100 text-amber-800
                                     px-3 py-2 rounded-lg
                                     text-sm font-semibold">
                            Belum Terverifikasi
                        </span>
                    @endif
                </div>
            </div>

        </div>

    </div>

    <!-- RIWAYAT KONSULTASI -->
    <div class="bg-white rounded-2xl shadow-sm
                border border-emerald-100 overflow-hidden">

        <div class="p-6 border-b border-slate-100">

            <h3 class="text-xl font-bold text-slate-800">
                Riwayat Konsultasi
            </h3>

            <p class="text-sm text-slate-500 mt-2">
                Daftar aktivitas konsultasi yang telah dilakukan
                oleh pengguna ini.
            </p>

        </div>

        <!-- TABEL -->
        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-emerald-100 text-emerald-950">
                    <tr>
                        <th class="px-6 py-4 font-semibold">
                            No.
                        </th>

                        <th class="px-6 py-4 font-semibold">
                            ID Konsultasi
                        </th>

                        <th class="px-6 py-4 font-semibold">
                            Tanggal Konsultasi
                        </th>

                        <th class="px-6 py-4 font-semibold">
                            Status
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($konsultasis as $konsultasi)

                        <tr class="hover:bg-emerald-50 transition">

                            <!-- NOMOR -->
                            <td class="px-6 py-4 text-slate-600">
                                {{ $konsultasis->firstItem() + $loop->index }}
                            </td>

                            <!-- ID KONSULTASI -->
                            <td class="px-6 py-4 font-semibold text-slate-800">
                                #{{ $konsultasi->id }}
                            </td>

                            <!-- TANGGAL -->
                            <td class="px-6 py-4 text-slate-600">
                                {{ $konsultasi->tanggal_konsultasi
                                    ? \Carbon\Carbon::parse(
                                        $konsultasi->tanggal_konsultasi
                                      )->format('d/m/Y H:i')
                                    : '-' }}
                            </td>

                            <!-- STATUS -->
                            <td class="px-6 py-4">

                                @if($konsultasi->status === 'selesai')

                                    <span class="inline-flex items-center
                                                 bg-emerald-100 text-emerald-800
                                                 px-3 py-1 rounded-full
                                                 text-sm font-semibold">
                                        Selesai
                                    </span>

                                @else

                                    <span class="inline-flex items-center
                                                 bg-amber-100 text-amber-800
                                                 px-3 py-1 rounded-full
                                                 text-sm font-semibold">
                                        {{ ucfirst($konsultasi->status ?? 'Tidak diketahui') }}
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4"
                                class="px-6 py-12 text-center">

                                <div class="flex flex-col items-center">

                                    <div class="w-14 h-14 rounded-full
                                                bg-emerald-50
                                                flex items-center
                                                justify-center mb-4">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             width="26"
                                             height="26"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.8"
                                             stroke-linecap="round"
                                             stroke-linejoin="round"
                                             class="text-emerald-600">
                                            <rect x="3" y="4"
                                                  width="18" height="17"
                                                  rx="2"/>
                                            <path d="M8 2v4M16 2v4M3 10h18"/>
                                        </svg>
                                    </div>

                                    <p class="font-semibold text-slate-700">
                                        Belum Ada Konsultasi
                                    </p>

                                    <p class="text-sm text-slate-500 mt-2">
                                        Pengguna ini belum melakukan konsultasi.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->
        @if($konsultasis->hasPages())
            <div class="p-6 border-t border-slate-100">
                {{ $konsultasis->links() }}
            </div>
        @endif

    </div>

    <!-- INFORMASI TAMBAHAN -->
    <div class="bg-amber-50 border border-amber-200
                rounded-xl p-5 mt-8">

        <h4 class="font-semibold text-amber-900 mb-2">
            Informasi Privasi
        </h4>

        <p class="text-sm text-amber-900 leading-relaxed">
            Informasi konsultasi pengguna merupakan data
            yang perlu dijaga kerahasiaannya.
            Akses administrator harus digunakan sesuai
            kewenangan pengelolaan sistem dan kebijakan
            perlindungan data yang berlaku.
        </p>

    </div>

@endsection
