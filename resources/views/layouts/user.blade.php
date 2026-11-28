<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>
        @yield('title', 'Sistem Pakar Deteksi Dini Penyakit Stroke')
    </title>

    {{-- Laravel Vite --}}
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    @stack('styles')
</head>

<body class="min-h-screen bg-emerald-50 text-slate-800 antialiased">

@php
    $user = auth()->user();

    $profilePhoto = $user->profile_photo;

    $profileInitial = mb_strtoupper(
        mb_substr($user->name, 0, 1)
    );

    $dashboardActive = request()->routeIs('user.dashboard');

    $consultationActive = request()->routeIs(
        'user.konsultasi.create',
        'user.konsultasi.store'
    );

    $historyActive = request()->routeIs(
        'user.konsultasi.riwayat',
        'user.konsultasi.detail'
    );

    $menuBase = 'flex min-w-0 flex-1 items-center justify-center
                 whitespace-nowrap rounded-lg px-1.5 py-2.5
                 text-center text-[10px] font-medium
                 transition-colors
                 min-[375px]:px-2 min-[375px]:text-xs
                 sm:px-3 sm:text-sm
                 md:flex-none md:px-4 md:py-2.5';

    $menuActive = 'bg-emerald-600 font-semibold text-white';

    $menuInactive = 'text-emerald-100 hover:bg-emerald-900
                     hover:text-white';
@endphp

<div class="flex min-h-screen flex-col">

    {{-- ========================================= --}}
    {{-- NAVBAR PENGGUNA --}}
    {{-- ========================================= --}}

    <header class="relative z-50 bg-emerald-950 text-white shadow-md">

        <div class="mx-auto flex w-full max-w-7xl
                    flex-col gap-3 px-4 py-3
                    sm:px-6
                    md:flex-row md:items-center
                    md:justify-between md:gap-6
                    md:py-4">

            {{-- ========================================= --}}
            {{-- IDENTITAS APLIKASI + AVATAR MOBILE --}}
            {{-- ========================================= --}}

            <div class="flex w-full items-center
                        justify-between gap-4
                        md:w-auto md:flex-none">

                {{-- IDENTITAS APLIKASI --}}
                <a href="{{ route('user.dashboard') }}"
                   class="flex min-w-0 flex-col">

                    <span class="truncate text-base
                                 font-bold tracking-tight
                                 text-white
                                 sm:text-lg md:text-xl">

                        Sistem Pakar Stroke

                    </span>

                    <span class="truncate text-[11px]
                                 text-emerald-200
                                 sm:text-xs">

                        Deteksi Dini Penyakit Stroke

                    </span>

                </a>

                {{-- AVATAR KHUSUS MOBILE --}}
                <button
                    type="button"
                    id="user-menu-button-mobile"
                    aria-label="Buka menu profil"
                    aria-expanded="false"
                    aria-controls="user-menu-mobile"
                    class="flex h-10 w-10 shrink-0
                           items-center justify-center
                           overflow-hidden rounded-full
                           bg-emerald-600
                           text-sm font-bold text-white
                           ring-2 ring-emerald-400/40
                           transition hover:ring-emerald-300
                           focus:outline-none
                           focus:ring-emerald-300
                           md:hidden">

                    @if($profilePhoto)

                        <img
                            src="{{ asset('storage/' . $profilePhoto) }}"
                            alt="Foto profil pengguna"
                            class="h-full w-full object-cover">

                    @else

                        {{ $profileInitial }}

                    @endif

                </button>

            </div>

            {{-- ========================================= --}}
            {{-- MENU NAVIGASI --}}
            {{-- ========================================= --}}

            <nav class="flex w-full min-w-0 items-center
                        justify-between gap-1
                        border-t border-emerald-800/60
                        pt-3
                        md:w-auto md:flex-none
                        md:justify-end md:gap-2
                        md:border-t-0 md:pt-0"
                 aria-label="Navigasi pengguna">

                {{-- DASHBOARD --}}
                <a href="{{ route('user.dashboard') }}"
                   @if($dashboardActive)
                       aria-current="page"
                   @endif
                   class="{{ $menuBase }}
                          {{ $dashboardActive
                              ? $menuActive
                              : $menuInactive }}">

                    Dashboard

                </a>

                {{-- KONSULTASI --}}
                <a href="{{ route('user.konsultasi.create') }}"
                   @if($consultationActive)
                       aria-current="page"
                   @endif
                   class="{{ $menuBase }}
                          {{ $consultationActive
                              ? $menuActive
                              : $menuInactive }}">

                    Konsultasi

                </a>

                {{-- RIWAYAT KONSULTASI --}}
                <a href="{{ route('user.konsultasi.riwayat') }}"
                   @if($historyActive)
                       aria-current="page"
                   @endif
                   class="{{ $menuBase }}
                          {{ $historyActive
                              ? $menuActive
                              : $menuInactive }}">

                    Riwayat Konsultasi

                </a>

                {{-- ========================================= --}}
                {{-- AVATAR KHUSUS DESKTOP --}}
                {{-- ========================================= --}}

                <button
                    type="button"
                    id="user-menu-button"
                    aria-label="Buka menu profil"
                    aria-expanded="false"
                    aria-controls="user-menu"
                    class="ml-3 hidden h-11 w-11 shrink-0
                           items-center justify-center
                           overflow-hidden rounded-full
                           bg-emerald-600
                           font-bold text-white
                           ring-2 ring-emerald-400/40
                           transition hover:ring-emerald-300
                           focus:outline-none
                           focus:ring-emerald-300
                           md:flex">

                    @if($profilePhoto)

                        <img
                            src="{{ asset('storage/' . $profilePhoto) }}"
                            alt="Foto profil pengguna"
                            class="h-full w-full object-cover">

                    @else

                        {{ $profileInitial }}

                    @endif

                </button>

            </nav>

        </div>

        {{-- ========================================= --}}
        {{-- DROPDOWN PROFIL MOBILE --}}
        {{-- ========================================= --}}

        <div
            id="user-menu-mobile"
            role="menu"
            aria-label="Menu akun pengguna"
            class="absolute right-4 top-16 z-60
                   hidden w-72
                   max-w-[calc(100vw-2rem)]
                   rounded-2xl border border-slate-100
                   bg-white p-2 text-slate-800
                   shadow-2xl md:hidden">

            {{-- INFORMASI PENGGUNA --}}
            <div class="flex items-center gap-3
                        border-b border-slate-100
                        px-3 py-4">

                <div class="flex h-12 w-12 shrink-0
                            items-center justify-center
                            overflow-hidden rounded-full
                            bg-emerald-100
                            font-bold text-emerald-700">

                    @if($profilePhoto)

                        <img
                            src="{{ asset('storage/' . $profilePhoto) }}"
                            alt="Foto profil"
                            class="h-full w-full object-cover">

                    @else

                        {{ $profileInitial }}

                    @endif

                </div>

                <div class="min-w-0 flex-1">

                    <p class="truncate text-sm font-bold
                              text-slate-800"
                       title="{{ $user->name }}">

                        {{ $user->name }}

                    </p>

                    <p class="mt-1 truncate text-xs
                              text-slate-500"
                       title="{{ $user->email }}">

                        {{ $user->email }}

                    </p>

                </div>

            </div>

            {{-- PROFIL SAYA --}}
            <a href="{{ route('profile.edit') }}"
               role="menuitem"
               class="mt-2 flex items-center gap-3
                      rounded-xl px-3 py-3
                      text-sm font-medium text-slate-700
                      transition hover:bg-emerald-50
                      hover:text-emerald-700">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="19" height="19"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <circle cx="12" cy="8" r="4"/>
                    <path d="M20 21a8 8 0 0 0-16 0"/>

                </svg>

                Profil Saya

            </a>

            {{-- PENGATURAN AKUN --}}
            <a href="{{ route('profile.edit') }}#informasi-akun"
               role="menuitem"
               class="flex items-center gap-3
                      rounded-xl px-3 py-3
                      text-sm font-medium text-slate-700
                      transition hover:bg-emerald-50
                      hover:text-emerald-700">

                <svg xmlns="http://www.w3.org/2000/svg"
                    width="19"
                    height="19"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true">

                    <path d="M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8Z"/>

                    <path d="M19.4 15a1.7 1.7 0 0 0 .34 1.88l-1.86 1.86A1.7 1.7 0 0 0 16 18.4a1.7 1.7 0 0 0-1.4 1.66V21h-5.2v-.94A1.7 1.7 0 0 0 8 18.4a1.7 1.7 0 0 0-1.88.34l-1.86-1.86A1.7 1.7 0 0 0 4.6 15a1.7 1.7 0 0 0-1.66-1.4H2v-3.2h.94A1.7 1.7 0 0 0 4.6 9a1.7 1.7 0 0 0-.34-1.88l1.86-1.86A1.7 1.7 0 0 0 8 5.6a1.7 1.7 0 0 0 1.4-1.66V3h5.2v.94A1.7 1.7 0 0 0 16 5.6a1.7 1.7 0 0 0 1.88-.34l1.86 1.86A1.7 1.7 0 0 0 19.4 9a1.7 1.7 0 0 0 1.66 1.4H22v3.2h-.94A1.7 1.7 0 0 0 19.4 15Z"/>
                </svg>

                Pengaturan Akun

            </a>

            {{-- UBAH PASSWORD --}}
            <a href="{{ route('profile.edit') }}#ubah-password"
               role="menuitem"
               class="flex items-center gap-3
                      rounded-xl px-3 py-3
                      text-sm font-medium text-slate-700
                      transition hover:bg-emerald-50
                      hover:text-emerald-700">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="19" height="19"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <rect x="4" y="10"
                          width="16" height="11" rx="2"/>

                    <path d="M8 10V7a4 4 0 0 1 8 0v3"/>

                </svg>

                Ubah Password

            </a>

            <div class="my-2 border-t border-slate-100"></div>

            {{-- LOGOUT --}}
            <form method="POST"
                  action="{{ route('logout') }}">

                @csrf

                <button
                    type="submit"
                    role="menuitem"
                    class="flex w-full items-center
                           gap-3 rounded-xl px-3 py-3
                           text-left text-sm font-medium
                           text-red-600 transition
                           hover:bg-red-50">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="19" height="19"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">

                        <path d="M9 21H5a2 2 0 0 1-2-2
                                 V5a2 2 0 0 1 2-2h4"/>

                        <path d="m16 17 5-5-5-5"/>

                        <path d="M21 12H9"/>

                    </svg>

                    Keluar

                </button>

            </form>

        </div>

        {{-- ========================================= --}}
        {{-- DROPDOWN PROFIL DESKTOP --}}
        {{-- ========================================= --}}

        <div
            id="user-menu"
            role="menu"
            aria-label="Menu akun pengguna"
            class="absolute right-6 top-full z-60
                   hidden w-72 rounded-2xl
                   border border-slate-100
                   bg-white p-2 text-slate-800
                   shadow-2xl">

            {{-- INFORMASI PENGGUNA --}}
            <div class="flex items-center gap-3
                        border-b border-slate-100
                        px-3 py-4">

                <div class="flex h-12 w-12 shrink-0
                            items-center justify-center
                            overflow-hidden rounded-full
                            bg-emerald-100
                            font-bold text-emerald-700">

                    @if($profilePhoto)

                        <img
                            src="{{ asset('storage/' . $profilePhoto) }}"
                            alt="Foto profil"
                            class="h-full w-full object-cover">

                    @else

                        {{ $profileInitial }}

                    @endif

                </div>

                <div class="min-w-0 flex-1">

                    <p class="truncate text-sm font-bold
                              text-slate-800"
                       title="{{ $user->name }}">

                        {{ $user->name }}

                    </p>

                    <p class="mt-1 truncate text-xs
                              text-slate-500"
                       title="{{ $user->email }}">

                        {{ $user->email }}

                    </p>

                </div>

            </div>

            {{-- PROFIL SAYA --}}
            <a href="{{ route('profile.edit') }}"
               role="menuitem"
               class="mt-2 flex items-center gap-3
                      rounded-xl px-3 py-3
                      text-sm font-medium text-slate-700
                      transition hover:bg-emerald-50
                      hover:text-emerald-700">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="19" height="19"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <circle cx="12" cy="8" r="4"/>
                    <path d="M20 21a8 8 0 0 0-16 0"/>

                </svg>

                Profil Saya

            </a>

            {{-- PENGATURAN AKUN --}}
            <a href="{{ route('profile.edit') }}#informasi-akun"
               role="menuitem"
               class="flex items-center gap-3
                      rounded-xl px-3 py-3
                      text-sm font-medium text-slate-700
                      transition hover:bg-emerald-50
                      hover:text-emerald-700">

                <svg xmlns="http://www.w3.org/2000/svg"
                    width="19"
                    height="19"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true">

                    <path d="M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8Z"/>

                    <path d="M19.4 15a1.7 1.7 0 0 0 .34 1.88l-1.86 1.86A1.7 1.7 0 0 0 16 18.4a1.7 1.7 0 0 0-1.4 1.66V21h-5.2v-.94A1.7 1.7 0 0 0 8 18.4a1.7 1.7 0 0 0-1.88.34l-1.86-1.86A1.7 1.7 0 0 0 4.6 15a1.7 1.7 0 0 0-1.66-1.4H2v-3.2h.94A1.7 1.7 0 0 0 4.6 9a1.7 1.7 0 0 0-.34-1.88l1.86-1.86A1.7 1.7 0 0 0 8 5.6a1.7 1.7 0 0 0 1.4-1.66V3h5.2v.94A1.7 1.7 0 0 0 16 5.6a1.7 1.7 0 0 0 1.88-.34l1.86 1.86A1.7 1.7 0 0 0 19.4 9a1.7 1.7 0 0 0 1.66 1.4H22v3.2h-.94A1.7 1.7 0 0 0 19.4 15Z"/>
                </svg>

                Pengaturan Akun

            </a>

            {{-- UBAH PASSWORD --}}
            <a href="{{ route('profile.edit') }}#ubah-password"
               role="menuitem"
               class="flex items-center gap-3
                      rounded-xl px-3 py-3
                      text-sm font-medium text-slate-700
                      transition hover:bg-emerald-50
                      hover:text-emerald-700">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="19" height="19"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <rect x="4" y="10"
                          width="16" height="11" rx="2"/>

                    <path d="M8 10V7a4 4 0 0 1 8 0v3"/>

                </svg>

                Ubah Password

            </a>

            <div class="my-2 border-t border-slate-100"></div>

            {{-- LOGOUT --}}
            <form method="POST"
                  action="{{ route('logout') }}">

                @csrf

                <button
                    type="submit"
                    role="menuitem"
                    class="flex w-full items-center
                           gap-3 rounded-xl px-3 py-3
                           text-left text-sm font-medium
                           text-red-600 transition
                           hover:bg-red-50">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="19" height="19"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">

                        <path d="M9 21H5a2 2 0 0 1-2-2
                                 V5a2 2 0 0 1 2-2h4"/>

                        <path d="m16 17 5-5-5-5"/>

                        <path d="M21 12H9"/>

                    </svg>

                    Keluar

                </button>

            </form>

        </div>

    </header>

    {{-- ========================================= --}}
    {{-- KONTEN UTAMA --}}
    {{-- ========================================= --}}

    <main class="mx-auto w-full max-w-7xl
                 flex-1 px-4 py-8
                 sm:px-6 sm:py-10">

        @yield('content')

    </main>

    {{-- ========================================= --}}
    {{-- FOOTER --}}
    {{-- ========================================= --}}

    <footer class="border-t border-emerald-100
                   bg-white py-6">

        <div class="mx-auto max-w-7xl px-4
                    text-center text-xs text-slate-500
                    sm:px-6 sm:text-sm">

            <p>
                &copy; {{ date('Y') }}
                Sistem Pakar Deteksi Dini Penyakit Stroke.
            </p>

            <p class="mt-1">
                Hasil skrining bukan pengganti
                diagnosis tenaga medis.
            </p>

        </div>

    </footer>

</div>

{{-- ========================================= --}}
{{-- JAVASCRIPT DROPDOWN PROFIL --}}
{{-- ========================================= --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    const desktopButton = document.getElementById(
        'user-menu-button'
    );

    const desktopMenu = document.getElementById(
        'user-menu'
    );

    const mobileButton = document.getElementById(
        'user-menu-button-mobile'
    );

    const mobileMenu = document.getElementById(
        'user-menu-mobile'
    );

    function closeDesktopMenu() {

        if (!desktopMenu || !desktopButton) {
            return;
        }

        desktopMenu.classList.add('hidden');

        desktopButton.setAttribute(
            'aria-expanded',
            'false'
        );
    }

    function closeMobileMenu() {

        if (!mobileMenu || !mobileButton) {
            return;
        }

        mobileMenu.classList.add('hidden');

        mobileButton.setAttribute(
            'aria-expanded',
            'false'
        );
    }

    function toggleDesktopMenu() {

        if (!desktopMenu || !desktopButton) {
            return;
        }

        closeMobileMenu();

        const isClosed = desktopMenu.classList.contains(
            'hidden'
        );

        if (isClosed) {

            desktopMenu.classList.remove('hidden');

        } else {

            closeDesktopMenu();

        }

        desktopButton.setAttribute(
            'aria-expanded',
            String(isClosed)
        );
    }

    function toggleMobileMenu() {

        if (!mobileMenu || !mobileButton) {
            return;
        }

        closeDesktopMenu();

        const isClosed = mobileMenu.classList.contains(
            'hidden'
        );

        if (isClosed) {

            mobileMenu.classList.remove('hidden');

        } else {

            closeMobileMenu();

        }

        mobileButton.setAttribute(
            'aria-expanded',
            String(isClosed)
        );
    }

    // Klik avatar desktop
    if (desktopButton) {

        desktopButton.addEventListener(
            'click',
            function (event) {

                event.stopPropagation();

                toggleDesktopMenu();

            }
        );
    }

    // Klik avatar mobile
    if (mobileButton) {

        mobileButton.addEventListener(
            'click',
            function (event) {

                event.stopPropagation();

                toggleMobileMenu();

            }
        );
    }

    // Menutup dropdown jika klik di luar
    document.addEventListener(
        'click',
        function (event) {

            if (
                desktopMenu &&
                desktopButton &&
                !desktopMenu.contains(event.target) &&
                !desktopButton.contains(event.target)
            ) {

                closeDesktopMenu();

            }

            if (
                mobileMenu &&
                mobileButton &&
                !mobileMenu.contains(event.target) &&
                !mobileButton.contains(event.target)
            ) {

                closeMobileMenu();

            }

        }
    );

    // Menutup dropdown dengan tombol Escape
    document.addEventListener(
        'keydown',
        function (event) {

            if (event.key === 'Escape') {

                closeDesktopMenu();

                closeMobileMenu();

            }

        }
    );

    // Menutup dropdown saat ukuran layar berubah
    window.addEventListener(
        'resize',
        function () {

            closeDesktopMenu();

            closeMobileMenu();

        }
    );

});
</script>

{{-- JavaScript tambahan halaman, termasuk Cropper.js --}}
@stack('scripts')

</body>
</html>
