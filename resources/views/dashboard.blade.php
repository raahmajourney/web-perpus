<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-blue-950">
                    Dashboard
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Selamat datang, Admin. Berikut ringkasan aktivitas perpustakaan.
                </p>
            </div>

            <div class="flex items-center gap-2 rounded-xl border border-blue-100 bg-white px-4 py-2.5 text-sm font-medium text-blue-700 shadow-sm">
                <i class="bi bi-calendar-event text-lg"></i>
                Rabu, 8 Oktober 2025
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">

        {{-- Statistik --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Total Buku --}}
            <div class="flex items-center gap-4 rounded-2xl border border-blue-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <div class="grid size-14 shrink-0 place-items-center rounded-2xl bg-blue-100 text-2xl text-blue-600">
                    <i class="bi bi-book-half"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Buku</p>
                    <h3 class="mt-1 text-3xl font-bold text-blue-950">120</h3>
                    <p class="mt-1 text-xs text-slate-400">Judul buku tersedia</p>
                </div>
            </div>

            {{-- Total Anggota --}}
            <div class="flex items-center gap-4 rounded-2xl border border-sky-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <div class="grid size-14 shrink-0 place-items-center rounded-2xl bg-sky-100 text-2xl text-sky-600">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Anggota</p>
                    <h3 class="mt-1 text-3xl font-bold text-blue-950">45</h3>
                    <p class="mt-1 text-xs text-slate-400">Anggota terdaftar</p>
                </div>
            </div>

            {{-- Peminjaman Aktif --}}
            <div class="flex items-center gap-4 rounded-2xl border border-indigo-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <div class="grid size-14 shrink-0 place-items-center rounded-2xl bg-indigo-100 text-2xl text-indigo-600">
                    <i class="bi bi-journal-arrow-up"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Peminjaman Aktif</p>
                    <h3 class="mt-1 text-3xl font-bold text-blue-950">12</h3>
                    <p class="mt-1 text-xs text-slate-400">Buku sedang dipinjam</p>
                </div>
            </div>

            {{-- Pengembalian --}}
            <div class="flex items-center gap-4 rounded-2xl border border-cyan-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <div class="grid size-14 shrink-0 place-items-center rounded-2xl bg-cyan-100 text-2xl text-cyan-600">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Pengembalian Hari Ini</p>
                    <h3 class="mt-1 text-3xl font-bold text-blue-950">8</h3>
                    <p class="mt-1 text-xs text-slate-400">Buku telah dikembalikan</p>
                </div>
            </div>

        </div>

        {{-- Grafik dan Kategori --}}
        <div class="grid gap-6 xl:grid-cols-3">

            {{-- Grafik Peminjaman --}}
            <section class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm xl:col-span-2">

                <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="font-bold text-blue-950">
                            <i class="bi bi-bar-chart-line-fill mr-2 text-blue-600"></i>
                            Statistik Peminjaman Buku
                        </h2>
                        <p class="mt-1 text-xs text-slate-400">
                            Ringkasan peminjaman buku perpustakaan
                        </p>
                    </div>

                    <select class="rounded-lg border border-blue-100 bg-blue-50 px-3 py-2 text-xs font-medium text-blue-700 outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                        <option>7 Hari Terakhir</option>
                        <option>30 Hari Terakhir</option>
                    </select>
                </div>

                <div class="flex gap-4 text-xs text-slate-400">

                    {{-- Label Grafik --}}
                    <div class="flex h-52 flex-col justify-between text-right">
                        <span>20</span>
                        <span>15</span>
                        <span>10</span>
                        <span>5</span>
                        <span>0</span>
                    </div>

                    {{-- Batang Grafik --}}
                    <div class="flex-1">
                        <div class="relative flex h-52 items-end justify-around border-b border-l border-blue-100 bg-blue-50/40 px-2">

                            {{-- Garis Horizontal --}}
                            <div class="pointer-events-none absolute inset-0 flex flex-col justify-between">
                                <div class="border-t border-dashed border-blue-100"></div>
                                <div class="border-t border-dashed border-blue-100"></div>
                                <div class="border-t border-dashed border-blue-100"></div>
                                <div class="border-t border-dashed border-blue-100"></div>
                                <div class="border-t border-blue-100"></div>
                            </div>

                            {{-- Batang --}}
                            <div class="relative z-10 h-[50%] w-7 rounded-t-md bg-blue-300 transition hover:bg-blue-600 sm:w-9" title="10"></div>
                            <div class="relative z-10 h-[60%] w-7 rounded-t-md bg-blue-400 transition hover:bg-blue-600 sm:w-9" title="12"></div>
                            <div class="relative z-10 h-[40%] w-7 rounded-t-md bg-blue-300 transition hover:bg-blue-600 sm:w-9" title="8"></div>
                            <div class="relative z-10 h-[75%] w-7 rounded-t-md bg-blue-600 transition hover:bg-blue-700 sm:w-9" title="15"></div>
                            <div class="relative z-10 h-[55%] w-7 rounded-t-md bg-blue-400 transition hover:bg-blue-600 sm:w-9" title="11"></div>
                            <div class="relative z-10 h-[45%] w-7 rounded-t-md bg-blue-300 transition hover:bg-blue-600 sm:w-9" title="9"></div>
                            <div class="relative z-10 h-[65%] w-7 rounded-t-md bg-blue-500 transition hover:bg-blue-700 sm:w-9" title="13"></div>

                        </div>

                        <div class="mt-3 flex justify-around text-[10px] font-medium text-slate-500 sm:text-xs">
                            <span>02 Okt</span>
                            <span>03 Okt</span>
                            <span>04 Okt</span>
                            <span>05 Okt</span>
                            <span>06 Okt</span>
                            <span>07 Okt</span>
                            <span>08 Okt</span>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Kategori Populer --}}
            <section class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">

                <div class="mb-4">
                    <h2 class="font-bold text-blue-950">
                        <i class="bi bi-tags-fill mr-2 text-blue-600"></i>
                        Kategori Terpopuler
                    </h2>
                    <p class="mt-1 text-xs text-slate-400">
                        Kategori buku paling banyak tersedia
                    </p>
                </div>

                <div class="space-y-4">

                    <div>
                        <div class="mb-2 flex justify-between text-sm">
                            <span class="font-medium text-slate-700">Fiksi</span>
                            <span class="font-semibold text-blue-600">28 buku</span>
                        </div>
                        <div class="h-2 overflow-hidden rounded-full bg-blue-50">
                            <div class="h-full w-[90%] rounded-full bg-blue-600"></div>
                        </div>
                    </div>

                    <div>
                        <div class="mb-2 flex justify-between text-sm">
                            <span class="font-medium text-slate-700">Pendidikan</span>
                            <span class="font-semibold text-blue-600">22 buku</span>
                        </div>
                        <div class="h-2 overflow-hidden rounded-full bg-blue-50">
                            <div class="h-full w-[75%] rounded-full bg-blue-500"></div>
                        </div>
                    </div>

                    <div>
                        <div class="mb-2 flex justify-between text-sm">
                            <span class="font-medium text-slate-700">Agama</span>
                            <span class="font-semibold text-blue-600">18 buku</span>
                        </div>
                        <div class="h-2 overflow-hidden rounded-full bg-blue-50">
                            <div class="h-full w-[60%] rounded-full bg-sky-500"></div>
                        </div>
                    </div>

                    <div>
                        <div class="mb-2 flex justify-between text-sm">
                            <span class="font-medium text-slate-700">Sains & Teknologi</span>
                            <span class="font-semibold text-blue-600">15 buku</span>
                        </div>
                        <div class="h-2 overflow-hidden rounded-full bg-blue-50">
                            <div class="h-full w-[50%] rounded-full bg-cyan-500"></div>
                        </div>
                    </div>

                    <div>
                        <div class="mb-2 flex justify-between text-sm">
                            <span class="font-medium text-slate-700">Sejarah</span>
                            <span class="font-semibold text-blue-600">12 buku</span>
                        </div>
                        <div class="h-2 overflow-hidden rounded-full bg-blue-50">
                            <div class="h-full w-[40%] rounded-full bg-indigo-400"></div>
                        </div>
                    </div>

                </div>
            </section>

            {{-- Tabel Peminjaman --}}
            <section class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm xl:col-span-2">

                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="font-bold text-blue-950">
                            <i class="bi bi-book-half mr-2 text-blue-600"></i>
                            Peminjaman Terbaru
                        </h2>
                        <p class="mt-1 text-xs text-slate-400">
                            Daftar transaksi peminjaman buku terbaru
                        </p>
                    </div>

                    <a href="#" class="rounded-lg border border-blue-200 bg-blue-50 px-4 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100">
                        Lihat Semua
                        <i class="bi bi-arrow-right ml-1"></i>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full whitespace-nowrap text-left text-xs">

                        <thead>
                            <tr class="border-b border-blue-100 bg-blue-50 text-blue-800">
                                <th class="rounded-l-lg px-4 py-3 font-semibold">No</th>
                                <th class="px-4 py-3 font-semibold">Nama Anggota</th>
                                <th class="px-4 py-3 font-semibold">Judul Buku</th>
                                <th class="px-4 py-3 font-semibold">Tgl Pinjam</th>
                                <th class="px-4 py-3 font-semibold">Tgl Kembali</th>
                                <th class="rounded-r-lg px-4 py-3 font-semibold">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 text-slate-600">

                            <tr class="transition hover:bg-blue-50/50">
                                <td class="px-4 py-3.5">1</td>
                                <td class="px-4 py-3.5 font-semibold text-slate-700">Andi Pratama</td>
                                <td class="px-4 py-3.5">Laskar Pelangi</td>
                                <td class="px-4 py-3.5">04 Okt 2025</td>
                                <td class="px-4 py-3.5">11 Okt 2025</td>
                                <td class="px-4 py-3.5">
                                    <span class="rounded-full bg-blue-100 px-3 py-1.5 font-semibold text-blue-700">Dipinjam</span>
                                </td>
                            </tr>

                            <tr class="transition hover:bg-blue-50/50">
                                <td class="px-4 py-3.5">2</td>
                                <td class="px-4 py-3.5 font-semibold text-slate-700">Siti Nurhaliza</td>
                                <td class="px-4 py-3.5">Bumi Manusia</td>
                                <td class="px-4 py-3.5">04 Okt 2025</td>
                                <td class="px-4 py-3.5">11 Okt 2025</td>
                                <td class="px-4 py-3.5">
                                    <span class="rounded-full bg-blue-100 px-3 py-1.5 font-semibold text-blue-700">Dipinjam</span>
                                </td>
                            </tr>

                            <tr class="transition hover:bg-blue-50/50">
                                <td class="px-4 py-3.5">3</td>
                                <td class="px-4 py-3.5 font-semibold text-slate-700">Budi Santoso</td>
                                <td class="px-4 py-3.5">Pemrograman Web</td>
                                <td class="px-4 py-3.5">03 Okt 2025</td>
                                <td class="px-4 py-3.5">10 Okt 2025</td>
                                <td class="px-4 py-3.5">
                                    <span class="rounded-full bg-blue-100 px-3 py-1.5 font-semibold text-blue-700">Dipinjam</span>
                                </td>
                            </tr>

                            <tr class="transition hover:bg-blue-50/50">
                                <td class="px-4 py-3.5">4</td>
                                <td class="px-4 py-3.5 font-semibold text-slate-700">Rina Fitriani</td>
                                <td class="px-4 py-3.5">Sejarah Indonesia</td>
                                <td class="px-4 py-3.5">03 Okt 2025</td>
                                <td class="px-4 py-3.5">10 Okt 2025</td>
                                <td class="px-4 py-3.5">
                                    <span class="rounded-full bg-blue-100 px-3 py-1.5 font-semibold text-blue-700">Dipinjam</span>
                                </td>
                            </tr>

                            <tr class="transition hover:bg-blue-50/50">
                                <td class="px-4 py-3.5">5</td>
                                <td class="px-4 py-3.5 font-semibold text-slate-700">Dedi Kurniawan</td>
                                <td class="px-4 py-3.5">Filsafat Hidup</td>
                                <td class="px-4 py-3.5">02 Okt 2025</td>
                                <td class="px-4 py-3.5">09 Okt 2025</td>
                                <td class="px-4 py-3.5">
                                    <span class="rounded-full bg-emerald-100 px-3 py-1.5 font-semibold text-emerald-700">Dikembalikan</span>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>
            </section>

            {{-- Aktivitas Terakhir --}}
            <section class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">

                <div class="mb-4">
                    <h2 class="font-bold text-blue-950">
                        <i class="bi bi-clock-history mr-2 text-blue-600"></i>
                        Aktivitas Terakhir
                    </h2>
                    <p class="mt-1 text-xs text-slate-400">
                        Aktivitas terbaru perpustakaan
                    </p>
                </div>

                <ul class="divide-y divide-blue-50">

                    <li class="flex items-center gap-3 py-3">
                        <div class="grid size-10 shrink-0 place-items-center rounded-xl bg-blue-100 text-lg text-blue-600">
                            <i class="bi bi-person-plus-fill"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-semibold text-slate-700">Anggota baru terdaftar</p>
                            <p class="mt-1 text-xs text-slate-400">Siti Rahmawati</p>
                        </div>
                        <span class="text-[10px] text-slate-400">2 jam lalu</span>
                    </li>

                    <li class="flex items-center gap-3 py-3">
                        <div class="grid size-10 shrink-0 place-items-center rounded-xl bg-sky-100 text-lg text-sky-600">
                            <i class="bi bi-book-half"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-semibold text-slate-700">Peminjaman buku</p>
                            <p class="mt-1 truncate text-xs text-slate-400">Andi Pratama (Laskar Pelangi)</p>
                        </div>
                        <span class="text-[10px] text-slate-400">3 jam lalu</span>
                    </li>

                    <li class="flex items-center gap-3 py-3">
                        <div class="grid size-10 shrink-0 place-items-center rounded-xl bg-cyan-100 text-lg text-cyan-600">
                            <i class="bi bi-journal-check"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-semibold text-slate-700">Pengembalian buku</p>
                            <p class="mt-1 truncate text-xs text-slate-400">Budi Santoso (Pemrograman Web)</p>
                        </div>
                        <span class="text-[10px] text-slate-400">5 jam lalu</span>
                    </li>

                    <li class="flex items-center gap-3 py-3">
                        <div class="grid size-10 shrink-0 place-items-center rounded-xl bg-indigo-100 text-lg text-indigo-600">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-semibold text-slate-700">Anggota baru terdaftar</p>
                            <p class="mt-1 text-xs text-slate-400">Agus Setiawan</p>
                        </div>
                        <span class="text-[10px] text-slate-400">6 jam lalu</span>
                    </li>

                    <li class="flex items-center gap-3 py-3">
                        <div class="grid size-10 shrink-0 place-items-center rounded-xl bg-blue-100 text-lg text-blue-600">
                            <i class="bi bi-journal-arrow-up"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-semibold text-slate-700">Peminjaman buku</p>
                            <p class="mt-1 truncate text-xs text-slate-400">Rina Fitriani (Sejarah Indonesia)</p>
                        </div>
                        <span class="text-[10px] text-slate-400">7 jam lalu</span>
                    </li>

                </ul>
            </section>

        </div>
    </div>
</x-app-layout>