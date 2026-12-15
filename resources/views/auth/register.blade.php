<x-guest-layout>

    <div class="grid min-h-[650px] overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm lg:grid-cols-2">

        {{-- Panel Kiri --}}
        <section class="relative flex flex-col items-center justify-center overflow-hidden bg-gradient-to-br from-blue-950 via-blue-900 to-blue-700 px-6 py-12 text-center">

            {{-- Dekorasi Background --}}
            <div class="absolute -left-20 -top-20 h-64 w-64 rounded-full bg-blue-400/20"></div>
            <div class="absolute -bottom-24 -right-16 h-72 w-72 rounded-full bg-sky-300/20"></div>
            <div class="absolute right-10 top-10 h-32 w-32 rounded-full bg-white/5"></div>

            <div class="absolute inset-0 bg-gradient-to-t from-blue-950/20 via-transparent to-white/5"></div>

            <div class="relative z-10 max-w-sm">

                {{-- Logo Buku --}}
                <div class="mb-5 flex justify-center">
                    <div class="rounded-2xl border border-white/20 bg-white/10 p-4 shadow-lg backdrop-blur-sm">
                        <svg class="h-20 w-20 text-white" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M12 6.5C9.5 4.5 5.5 4 3 5v14c2.5-1 6.5-.5 9 1.5m0-14C14.5 4.5 18.5 4 21 5v14c-2.5-1-6.5-.5-9 1.5m0-14v14"/>
                            <path d="M12 6.5v14"/>
                        </svg>
                    </div>
                </div>

                {{-- Judul --}}
                <h1 class="text-2xl font-extrabold leading-tight text-white sm:text-3xl">
                    Bergabung Bersama<br>
                    Perpustakaan Desa
                    <br>
                    Padang Kalua
                </h1>

                {{-- Deskripsi --}}
                <p class="mt-4 text-sm leading-relaxed text-blue-100 sm:text-base">
                    Daftarkan diri Anda untuk menikmati
                    <br>
                    layanan perpustakaan secara online.
                </p>

                {{-- Ilustrasi Buku --}}
                <div class="mt-10 flex justify-center">
                    <svg class="h-36 w-64" viewBox="0 0 280 150"
                         fill="none" xmlns="http://www.w3.org/2000/svg">

                        {{-- Daun --}}
                        <path d="M48 96C43 72 44 48 34 25"
                              stroke="#BFDBFE" stroke-width="3" stroke-linecap="round"/>
                        <path d="M40 66C17 56 14 40 19 27C35 33 43 46 40 66Z"
                              fill="#93C5FD"/>
                        <path d="M43 82C65 64 66 49 60 37C44 48 39 63 43 82Z"
                              fill="#DBEAFE"/>
                        <path d="M36 48C22 35 25 18 33 8C45 22 45 36 36 48Z"
                              fill="#BFDBFE"/>

                        {{-- Buku bawah --}}
                        <path d="M35 104L112 91L226 110L143 128L35 116V104Z"
                              fill="#DBEAFE"/>
                        <path d="M35 104L143 116L226 110L143 132L35 120V104Z"
                              fill="#93C5FD"/>
                        <path d="M143 116V132"
                              stroke="#FFFFFF" stroke-width="3"/>

                        {{-- Buku atas --}}
                        <path d="M64 83L135 68L235 85L157 102L64 92V83Z"
                              fill="#BFDBFE"/>
                        <path d="M64 83L157 95L235 85L157 108L64 96V83Z"
                              fill="#60A5FA"/>
                        <path d="M157 95V108"
                              stroke="#FFFFFF" stroke-width="3"/>
                    </svg>
                </div>

                <div class="mt-5 flex items-center justify-center gap-2 text-xs font-medium tracking-wide text-blue-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-sky-300"></span>
                    Membaca, Belajar, dan Berkembang
                </div>

            </div>
        </section>


        {{-- Panel Kanan: Form Register --}}
        <section class="flex items-center justify-center bg-white px-6 py-10 sm:px-10 lg:px-12">

            <div class="w-full max-w-md">

                {{-- Header Form --}}
                <div class="mb-7">
                    <h2 class="text-3xl font-bold tracking-tight text-slate-900">
                        Daftar Anggota
                    </h2>

                    <p class="mt-2 text-sm text-slate-600">
                        Silakan isi data berikut untuk membuat akun.
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    {{-- Name --}}
                    <div>
                        <label for="name" class="mb-2 block text-sm font-medium text-slate-700">
                            Nama Lengkap
                        </label>

                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                                <svg class="h-5 w-5 text-slate-500"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="1.7"
                                          d="M16 19a4 4 0 00-8 0m4-6a4 4 0 100-8 4 4 0 000 8z"/>
                                </svg>
                            </div>

                            <x-text-input
                                id="name"
                                class="block w-full rounded-lg border-slate-300 py-3 pl-12 text-sm shadow-sm focus:border-blue-700 focus:ring-blue-100"
                                type="text"
                                name="name"
                                :value="old('name')"
                                required
                                autofocus
                                autocomplete="name"
                                placeholder="Masukkan nama lengkap"
                            />
                        </div>

                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>


                    {{-- Email Address --}}
                    <div class="mt-4">
                        <label for="email" class="mb-2 block text-sm font-medium text-slate-700">
                            Email
                        </label>

                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                                <svg class="h-5 w-5 text-slate-500"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="1.7"
                                          d="M3 7l9 6 9-6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
                                </svg>
                            </div>

                            <x-text-input
                                id="email"
                                class="block w-full rounded-lg border-slate-300 py-3 pl-12 text-sm shadow-sm focus:border-blue-700 focus:ring-blue-100"
                                type="email"
                                name="email"
                                :value="old('email')"
                                required
                                autocomplete="username"
                                placeholder="Masukkan alamat email"
                            />
                        </div>

                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>


                    {{-- Password --}}
                    <div class="mt-4">
                        <label for="password" class="mb-2 block text-sm font-medium text-slate-700">
                            Password
                        </label>

                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                                <svg class="h-5 w-5 text-slate-500"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="1.7"
                                          d="M7 10V7a5 5 0 0110 0v3m-11 0h12a1 1 0 011 1v9H5v-9a1 1 0 011-1z"/>
                                </svg>
                            </div>

                            <x-text-input
                                id="password"
                                class="block w-full rounded-lg border-slate-300 py-3 pl-12 text-sm shadow-sm focus:border-blue-700 focus:ring-blue-100"
                                type="password"
                                name="password"
                                required
                                autocomplete="new-password"
                                placeholder="Buat password"
                            />
                        </div>

                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>


                    {{-- Confirm Password --}}
                    <div class="mt-4">
                        <label for="password_confirmation" class="mb-2 block text-sm font-medium text-slate-700">
                            Konfirmasi Password
                        </label>

                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                                <svg class="h-5 w-5 text-slate-500"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="1.7"
                                          d="M7 10V7a5 5 0 0110 0v3m-11 0h12a1 1 0 011 1v9H5v-9a1 1 0 011-1z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="1.7"
                                          d="M10 15l1.5 1.5L14.5 13"/>
                                </svg>
                            </div>

                            <x-text-input
                                id="password_confirmation"
                                class="block w-full rounded-lg border-slate-300 py-3 pl-12 text-sm shadow-sm focus:border-blue-700 focus:ring-blue-100"
                                type="password"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                placeholder="Ulangi password"
                            />
                        </div>

                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>


                    {{-- Tombol dan Link Login --}}
                    <div class="mt-7 flex flex-col-reverse items-center justify-between gap-4 sm:flex-row">

                        <a
                            href="{{ route('login') }}"
                            class="text-sm font-medium text-blue-800 transition hover:text-blue-950 hover:underline"
                        >
                            Sudah punya akun? Login
                        </a>

                        <x-primary-button class="w-full justify-center rounded-lg bg-blue-950 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-900 focus:ring-blue-700 sm:w-auto">
                            Daftar
                        </x-primary-button>

                    </div>

                </form>

            </div>
        </section>

    </div>

</x-guest-layout>