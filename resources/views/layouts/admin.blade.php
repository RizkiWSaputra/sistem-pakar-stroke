<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Admin - Sistem Pakar Stroke')
    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    @stack('styles')
</head>

<body class="min-h-screen bg-emerald-50 text-slate-800 antialiased">

<div class="min-h-screen">

    {{-- NAVBAR ADMIN --}}
    <header class="relative z-40 bg-[#003D2B] text-white shadow-md">

        <div class="mx-auto flex max-w-7xl items-center
                    justify-between gap-4 px-4 py-4
                    sm:px-6 lg:px-8">

            {{-- IDENTITAS SISTEM --}}
            <a href="{{ route('admin.dashboard') }}"
               class="min-w-0 shrink-0">

                <h1 class="text-base font-bold leading-tight
                           sm:text-lg">
                    Sistem Pakar Stroke
                </h1>

                <p class="mt-1 text-xs text-emerald-200">
                    Panel Administrator
                </p>

            </a>


            {{-- DATA MENU ADMIN --}}
            @php
                $adminMenus = [
                    [
                        'route' => 'admin.dashboard',
                        'pattern' => 'admin.dashboard',
                        'label' => 'Dashboard',
                    ],
                    [
                        'route' => 'admin.gejala.index',
                        'pattern' => 'admin.gejala.*',
                        'label' => 'Data Gejala',
                    ],
                    [
                        'route' => 'admin.kesimpulan.index',
                        'pattern' => 'admin.kesimpulan.*',
                        'label' => 'Data Kesimpulan',
                    ],
                    [
                        'route' => 'admin.aturan.index',
                        'pattern' => 'admin.aturan.*',
                        'label' => 'Data Aturan',
                    ],
                    [
                        'route' => 'admin.konsultasi.index',
                        'pattern' => 'admin.konsultasi.*',
                        'label' => 'Data Konsultasi',
                    ],
                    [
                        'route' => 'admin.users.index',
                        'pattern' => 'admin.users.*',
                        'label' => 'Pengguna',
                    ],
                ];
            @endphp


            {{-- NAVIGASI DESKTOP --}}
            <nav aria-label="Navigasi administrator"
                 class="hidden min-w-0 items-center
                        justify-end gap-1 lg:flex">

                @foreach($adminMenus as $menu)

                    @php
                        $aktif = request()->routeIs(
                            $menu['pattern']
                        );
                    @endphp

                    <a href="{{ route($menu['route']) }}"
                       @if($aktif)
                           aria-current="page"
                       @endif
                       class="whitespace-nowrap rounded-lg
                              px-3 py-2.5 text-xs font-medium
                              transition-colors xl:px-4
                              xl:text-sm
                              {{ $aktif
                                  ? 'bg-emerald-600 text-white'
                                  : 'text-emerald-50 hover:bg-emerald-800' }}">

                        {{ $menu['label'] }}

                    </a>

                @endforeach

            </nav>


            {{-- TOMBOL PROFIL DAN MENU MOBILE --}}
            <div class="flex shrink-0 items-center gap-3">

                {{-- DROPDOWN PROFIL --}}
                <div id="profileWrapper"
                     class="relative">

                    <button id="profileButton"
                            type="button"
                            aria-expanded="false"
                            aria-controls="profileMenu"
                            aria-label="Buka menu profil"
                            class="flex h-10 w-10 items-center
                                   justify-center overflow-hidden
                                   rounded-full bg-emerald-600
                                   font-bold text-white
                                   ring-2 ring-emerald-400
                                   transition hover:ring-white
                                   focus:outline-none
                                   focus:ring-white">

                        @if(auth()->user()->profile_photo)

                            <img
                                src="{{ asset(
                                    'storage/' .
                                    auth()->user()->profile_photo
                                ) }}"
                                alt="Foto profil administrator"
                                class="h-full w-full object-cover">

                        @else

                            {{ strtoupper(
                                mb_substr(
                                    auth()->user()->name,
                                    0,
                                    1
                                )
                            ) }}

                        @endif

                    </button>


                    {{-- MENU PROFIL --}}
                    <div id="profileMenu"
                         class="absolute right-0 top-full z-50
                                mt-4 hidden w-72 max-w-[calc(100vw-2rem)]
                                overflow-hidden rounded-2xl
                                border border-slate-100 bg-white
                                text-slate-800 shadow-2xl">

                        {{-- INFORMASI AKUN --}}
                        <div class="flex items-center gap-3
                                    border-b border-slate-100 p-4">

                            <div class="flex h-12 w-12 shrink-0
                                        items-center justify-center
                                        overflow-hidden rounded-full
                                        bg-emerald-600 font-bold
                                        text-white">

                                @if(auth()->user()->profile_photo)

                                    <img
                                        src="{{ asset(
                                            'storage/' .
                                            auth()->user()->profile_photo
                                        ) }}"
                                        alt="Foto profil"
                                        class="h-full w-full object-cover">

                                @else

                                    {{ strtoupper(
                                        mb_substr(
                                            auth()->user()->name,
                                            0,
                                            1
                                        )
                                    ) }}

                                @endif

                            </div>

                            <div class="min-w-0 flex-1">

                                <p class="truncate text-sm
                                          font-bold text-slate-800">
                                    {{ auth()->user()->name }}
                                </p>

                                <p class="mt-1 break-all text-xs
                                          text-slate-500">
                                    {{ auth()->user()->email }}
                                </p>

                            </div>

                        </div>


                        {{-- PENGATURAN PROFIL --}}
                        <div class="py-2">

                            <a href="{{ route('profile.edit') }}"
                               class="flex items-center gap-3
                                      px-5 py-3 text-sm font-medium
                                      text-slate-700 transition
                                      hover:bg-emerald-50">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     width="19"
                                     height="19"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.8"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     aria-hidden="true">

                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M5 21a7 7 0 0 1 14 0"/>

                                </svg>

                                Profil Saya

                            </a>


                            <a href="{{ route('profile.edit') }}"
                               class="flex items-center gap-3
                                      px-5 py-3 text-sm font-medium
                                      text-slate-700 transition
                                      hover:bg-emerald-50">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     width="19"
                                     height="19"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.8"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     aria-hidden="true">

                                    <path d="M12 15.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Z"/>
                                    <path d="M19.4 15a1.7 1.7 0 0 0 .34 1.88l.06.06-2 2-.06-.06A1.7 1.7 0 0 0 15.9 18.5a1.7 1.7 0 0 0-1.4 1.6V21h-3v-.9a1.7 1.7 0 0 0-1.4-1.6 1.7 1.7 0 0 0-1.84.38l-.06.06-2-2 .06-.06A1.7 1.7 0 0 0 6.6 15a1.7 1.7 0 0 0-1.6-1.4H4v-3h1a1.7 1.7 0 0 0 1.6-1.4 1.7 1.7 0 0 0-.34-1.88L6.2 7.26l2-2 .06.06A1.7 1.7 0 0 0 10.1 5.7a1.7 1.7 0 0 0 1.4-1.6V3h3v1.1a1.7 1.7 0 0 0 1.4 1.6 1.7 1.7 0 0 0 1.84-.38l.06-.06 2 2-.06.06A1.7 1.7 0 0 0 19.4 9.2a1.7 1.7 0 0 0 1.6 1.4h1v3h-1a1.7 1.7 0 0 0-1.6 1.4Z"/>

                                </svg>

                                Pengaturan Akun

                            </a>


                            <a href="{{ route('profile.edit') }}#ubah-password"
                               class="flex items-center gap-3
                                      px-5 py-3 text-sm font-medium
                                      text-slate-700 transition
                                      hover:bg-emerald-50">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     width="19"
                                     height="19"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.8"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     aria-hidden="true">

                                    <rect x="5" y="10" width="14"
                                          height="11" rx="2"/>
                                    <path d="M8 10V7a4 4 0 0 1 8 0v3"/>

                                </svg>

                                Ubah Password

                            </a>

                        </div>


                        {{-- LOGOUT --}}
                        <div class="border-t border-slate-100">

                            <form method="POST"
                                  action="{{ route('logout') }}">

                                @csrf

                                <button type="submit"
                                        class="flex w-full items-center
                                               gap-3 px-5 py-4
                                               text-left text-sm
                                               font-semibold text-red-600
                                               transition hover:bg-red-50">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         width="19"
                                         height="19"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.8"
                                         stroke-linecap="round"
                                         stroke-linejoin="round"
                                         aria-hidden="true">

                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                        <path d="m16 17 5-5-5-5"/>
                                        <path d="M21 12H9"/>

                                    </svg>

                                    Keluar

                                </button>

                            </form>

                        </div>

                    </div>

                </div>


                {{-- TOMBOL HAMBURGER MOBILE --}}
                <button id="mobileMenuButton"
                        type="button"
                        aria-label="Buka navigasi administrator"
                        aria-expanded="false"
                        aria-controls="mobileMenu"
                        class="flex h-10 w-10 items-center
                               justify-center rounded-xl
                               border border-emerald-700
                               text-white transition
                               hover:bg-emerald-800
                               lg:hidden">

                    <svg id="menuOpenIcon"
                         xmlns="http://www.w3.org/2000/svg"
                         width="23"
                         height="23"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">

                        <path d="M4 6h16"/>
                        <path d="M4 12h16"/>
                        <path d="M4 18h16"/>

                    </svg>

                    <svg id="menuCloseIcon"
                         xmlns="http://www.w3.org/2000/svg"
                         width="23"
                         height="23"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         class="hidden"
                         aria-hidden="true">

                        <path d="M18 6 6 18"/>
                        <path d="m6 6 12 12"/>

                    </svg>

                </button>

            </div>

        </div>


        {{-- NAVIGASI MOBILE --}}
        <div id="mobileMenu"
             class="hidden border-t border-emerald-800 lg:hidden">

            <nav aria-label="Navigasi administrator mobile"
                 class="mx-auto max-w-7xl space-y-1
                        px-4 py-4 sm:px-6">

                @foreach($adminMenus as $menu)

                    @php
                        $aktif = request()->routeIs(
                            $menu['pattern']
                        );
                    @endphp

                    <a href="{{ route($menu['route']) }}"
                       @if($aktif)
                           aria-current="page"
                       @endif
                       class="block rounded-xl px-4 py-3
                              text-sm font-medium transition
                              {{ $aktif
                                  ? 'bg-emerald-600 text-white'
                                  : 'text-emerald-100 hover:bg-emerald-800' }}">

                        {{ $menu['label'] }}

                    </a>

                @endforeach

            </nav>

        </div>

    </header>


    {{-- KONTEN HALAMAN ADMIN --}}
    <main class="mx-auto w-full max-w-7xl
                 px-4 py-7 sm:px-6 sm:py-9
                 lg:px-8 lg:py-10">

        @yield('content')

    </main>

</div>


{{-- JAVASCRIPT NAVBAR DAN PROFIL --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const mobileMenuButton =
        document.getElementById('mobileMenuButton');

    const mobileMenu =
        document.getElementById('mobileMenu');

    const menuOpenIcon =
        document.getElementById('menuOpenIcon');

    const menuCloseIcon =
        document.getElementById('menuCloseIcon');

    const profileButton =
        document.getElementById('profileButton');

    const profileMenu =
        document.getElementById('profileMenu');

    const profileWrapper =
        document.getElementById('profileWrapper');


    // MENUTUP MENU MOBILE
    function closeMobileMenu() {

        if (!mobileMenu || !mobileMenuButton) {
            return;
        }

        mobileMenu.classList.add('hidden');

        mobileMenuButton.setAttribute(
            'aria-expanded',
            'false'
        );

        mobileMenuButton.setAttribute(
            'aria-label',
            'Buka navigasi administrator'
        );

        if (menuOpenIcon) {
            menuOpenIcon.classList.remove('hidden');
        }

        if (menuCloseIcon) {
            menuCloseIcon.classList.add('hidden');
        }

    }


    // MENUTUP MENU PROFIL
    function closeProfileMenu() {

        if (!profileMenu || !profileButton) {
            return;
        }

        profileMenu.classList.add('hidden');

        profileButton.setAttribute(
            'aria-expanded',
            'false'
        );

    }


    // TOMBOL HAMBURGER
    if (mobileMenuButton && mobileMenu) {

        mobileMenuButton.addEventListener(
            'click',
            function (event) {

                event.stopPropagation();

                const willOpen =
                    mobileMenu.classList.contains('hidden');

                closeProfileMenu();

                mobileMenu.classList.toggle(
                    'hidden',
                    !willOpen
                );

                mobileMenuButton.setAttribute(
                    'aria-expanded',
                    String(willOpen)
                );

                mobileMenuButton.setAttribute(
                    'aria-label',
                    willOpen
                        ? 'Tutup navigasi administrator'
                        : 'Buka navigasi administrator'
                );

                if (menuOpenIcon) {
                    menuOpenIcon.classList.toggle(
                        'hidden',
                        willOpen
                    );
                }

                if (menuCloseIcon) {
                    menuCloseIcon.classList.toggle(
                        'hidden',
                        !willOpen
                    );
                }

            }
        );

    }


    // TOMBOL PROFIL
    if (profileButton && profileMenu) {

        profileButton.addEventListener(
            'click',
            function (event) {

                event.stopPropagation();

                const willOpen =
                    profileMenu.classList.contains('hidden');

                closeMobileMenu();

                profileMenu.classList.toggle(
                    'hidden',
                    !willOpen
                );

                profileButton.setAttribute(
                    'aria-expanded',
                    String(willOpen)
                );

            }
        );

    }


    // KLIK DI LUAR MENU
    document.addEventListener('click', function (event) {

        if (
            profileWrapper &&
            !profileWrapper.contains(event.target)
        ) {
            closeProfileMenu();
        }

        if (
            mobileMenu &&
            mobileMenuButton &&
            !mobileMenu.contains(event.target) &&
            !mobileMenuButton.contains(event.target)
        ) {
            closeMobileMenu();
        }

    });


    // TOMBOL ESCAPE
    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            closeProfileMenu();

            closeMobileMenu();

        }

    });


    // KETIKA LAYAR KEMBALI KE DESKTOP
    window.addEventListener('resize', function () {

        if (window.innerWidth >= 1024) {
            closeMobileMenu();
        }

    });

});
</script>

{{-- JAVASCRIPT HALAMAN, TERMASUK CROPPER.JS --}}
@stack('scripts')

</body>
</html>
