@extends('layouts.admin')

@section('title', 'Edit Pengguna - Sistem Pakar Stroke')

@section('content')

    <!-- HEADER HALAMAN -->
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">

        <div>
            <p class="text-sm font-semibold text-emerald-700 mb-2">
                Administrasi Sistem / Manajemen Pengguna
            </p>

            <h2 class="text-3xl font-bold text-slate-800">
                Edit Pengguna
            </h2>

            <p class="text-slate-600 mt-2">
                Perbarui informasi akun dan hak akses pengguna.
            </p>
        </div>

        <a href="{{ route('admin.users.show', $user->id) }}"
           class="inline-flex items-center justify-center
                  bg-emerald-600 hover:bg-emerald-700
                  text-white px-5 py-3 rounded-lg
                  font-semibold transition">
            ← Kembali ke Detail
        </a>

    </div>

    <div class="max-w-3xl mx-auto">

        <!-- INFORMASI AKUN -->
        <div class="bg-white rounded-2xl shadow-sm
                    border border-emerald-100 p-6 mb-6">

            <div class="flex items-center gap-4">

                <div class="w-14 h-14 rounded-full
                            bg-emerald-100 text-emerald-800
                            flex items-center justify-center
                            text-xl font-bold shrink-0">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div class="min-w-0">
                    <h3 class="font-bold text-lg text-slate-800">
                        {{ $user->name }}
                    </h3>

                    <p class="text-sm text-slate-500 break-all">
                        {{ $user->email }}
                    </p>

                    <div class="mt-2">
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

        </div>

        <!-- FORMULIR EDIT -->
        <div class="bg-white rounded-2xl shadow-sm
                    border border-emerald-100 p-6 md:p-8">

            <div class="mb-7 pb-5 border-b border-slate-100">
                <h3 class="text-xl font-bold text-slate-800">
                    Informasi Pengguna
                </h3>

                <p class="text-sm text-slate-500 mt-2">
                    Pastikan data yang dimasukkan sudah benar
                    sebelum menyimpan perubahan.
                </p>
            </div>

            <!-- PESAN ERROR UMUM -->
            @if($errors->any())
                <div class="bg-red-50 border border-red-200
                            rounded-xl p-4 mb-6"
                     role="alert">

                    <p class="font-semibold text-red-800 mb-2">
                        Gagal menyimpan perubahan
                    </p>

                    <p class="text-sm text-red-700">
                        Periksa kembali data formulir yang
                        ditandai di bawah ini.
                    </p>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('admin.users.update', $user->id) }}"
                  class="space-y-6">

                @csrf
                @method('PUT')

                <!-- NAMA PENGGUNA -->
                <div>
                    <label for="name"
                           class="block text-sm font-semibold
                                  text-slate-700 mb-2">
                        Nama Pengguna
                        <span class="text-red-500">*</span>
                    </label>

                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name', $user->name) }}"
                           required
                           maxlength="255"
                           autocomplete="name"
                           placeholder="Masukkan nama pengguna"
                           class="w-full rounded-lg
                                  border border-slate-300
                                  px-4 py-3 text-slate-800
                                  focus:outline-none
                                  focus:ring-2
                                  focus:ring-emerald-500
                                  focus:border-emerald-500
                                  @error('name')
                                      border-red-500
                                  @enderror">

                    @error('name')
                        <p class="text-sm text-red-600 mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- EMAIL -->
                <div>
                    <label for="email"
                           class="block text-sm font-semibold
                                  text-slate-700 mb-2">
                        Alamat Email
                        <span class="text-red-500">*</span>
                    </label>

                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email', $user->email) }}"
                           required
                           maxlength="255"
                           autocomplete="email"
                           placeholder="Masukkan alamat email"
                           class="w-full rounded-lg
                                  border border-slate-300
                                  px-4 py-3 text-slate-800
                                  focus:outline-none
                                  focus:ring-2
                                  focus:ring-emerald-500
                                  focus:border-emerald-500
                                  @error('email')
                                      border-red-500
                                  @enderror">

                    @error('email')
                        <p class="text-sm text-red-600 mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                    <p class="text-xs text-slate-500 mt-2">
                        Gunakan alamat email yang valid
                        dan belum digunakan akun lain.
                    </p>
                </div>

                <!-- HAK AKSES -->
                <div>
                    <label for="role"
                           class="block text-sm font-semibold
                                  text-slate-700 mb-2">
                        Hak Akses Pengguna
                        <span class="text-red-500">*</span>
                    </label>

                    <select id="role"
                            name="role"
                            required
                            class="w-full rounded-lg
                                   border border-slate-300
                                   px-4 py-3 text-slate-800
                                   bg-white
                                   focus:outline-none
                                   focus:ring-2
                                   focus:ring-emerald-500
                                   focus:border-emerald-500
                                   @error('role')
                                       border-red-500
                                   @enderror">

                        <option value="user"
                            @selected(old('role', $user->role) === 'user')>
                            Pengguna
                        </option>

                        <option value="admin"
                            @selected(old('role', $user->role) === 'admin')>
                            Administrator
                        </option>

                    </select>

                    @error('role')
                        <p class="text-sm text-red-600 mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                    <div class="bg-emerald-50 rounded-lg
                                p-4 mt-3 border border-emerald-100">

                        <p class="text-sm text-emerald-900">
                            <strong>Administrator:</strong>
                            Memiliki akses untuk mengelola data gejala,
                            kesimpulan, aturan, konsultasi,
                            dan pengguna.
                        </p>

                        <p class="text-sm text-emerald-900 mt-2">
                            <strong>Pengguna:</strong>
                            Memiliki akses untuk melakukan konsultasi
                            dan melihat riwayat konsultasinya sendiri.
                        </p>

                    </div>
                </div>

                <!-- TOMBOL AKSI -->
                <div class="flex flex-wrap items-center gap-3
                            pt-6 border-t border-slate-100">

                    <button type="submit"
                            class="inline-flex items-center
                                   justify-center
                                   bg-emerald-600
                                   hover:bg-emerald-700
                                   text-white px-6 py-3
                                   rounded-lg font-semibold
                                   transition">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.users.show', $user->id) }}"
                       class="inline-flex items-center
                              justify-center
                              bg-slate-100 hover:bg-slate-200
                              text-slate-700 px-6 py-3
                              rounded-lg font-semibold
                              transition">
                        Batal
                    </a>

                </div>

            </form>

        </div>

        <!-- INFORMASI KEAMANAN -->
        <div class="bg-amber-50 border border-amber-200
                    rounded-xl p-5 mt-6">

            <h4 class="font-semibold text-amber-900 mb-2">
                Informasi Keamanan Akun
            </h4>

            <p class="text-sm text-amber-900 leading-relaxed">
                Perubahan hak akses akan memengaruhi
                fitur yang dapat digunakan oleh akun tersebut.
                Pastikan perubahan role hanya dilakukan
                oleh administrator yang berwenang.
                Akun administrator terakhir tidak boleh
                diturunkan menjadi pengguna biasa.
            </p>

        </div>

    </div>

@endsection
