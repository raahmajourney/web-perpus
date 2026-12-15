
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-blue-950">
                    Data Buku
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Kelola koleksi dan informasi buku perpustakaan.
                </p>
            </div>

            <div class="flex items-center gap-2 rounded-xl border border-blue-100 bg-white px-4 py-2.5 text-sm font-medium text-blue-700 shadow-sm">
                <i class="bi bi-book-half text-lg"></i>
                Manajemen Koleksi Buku
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">

        {{-- Statistik Buku --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Total Buku --}}
            <div class="flex items-center gap-4 rounded-2xl border border-blue-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <div class="grid size-14 shrink-0 place-items-center rounded-2xl bg-blue-100 text-2xl text-blue-600">
                    <i class="bi bi-book-half"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Buku</p>
                    <h3 class="mt-1 text-3xl font-bold text-blue-950">150</h3>
                    <p class="mt-1 text-xs text-slate-400">Seluruh koleksi buku</p>
                </div>
            </div>

            {{-- Judul Buku --}}
            <div class="flex items-center gap-4 rounded-2xl border border-sky-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <div class="grid size-14 shrink-0 place-items-center rounded-2xl bg-sky-100 text-2xl text-sky-600">
                    <i class="bi bi-journal-bookmark-fill"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Judul Buku</p>
                    <h3 class="mt-1 text-3xl font-bold text-blue-950">120</h3>
                    <p class="mt-1 text-xs text-slate-400">Judul buku berbeda</p>
                </div>
            </div>

            {{-- Stok Tersedia --}}
            <div class="flex items-center gap-4 rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <div class="grid size-14 shrink-0 place-items-center rounded-2xl bg-emerald-100 text-2xl text-emerald-600">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Stok Tersedia</p>
                    <h3 class="mt-1 text-3xl font-bold text-blue-950">138</h3>
                    <p class="mt-1 text-xs text-slate-400">Buku siap dipinjam</p>
                </div>
            </div>

            {{-- Stok Habis --}}
            <div class="flex items-center gap-4 rounded-2xl border border-orange-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <div class="grid size-14 shrink-0 place-items-center rounded-2xl bg-orange-100 text-2xl text-orange-600">
                    <i class="bi bi-exclamation-circle-fill"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Stok Habis</p>
                    <h3 class="mt-1 text-3xl font-bold text-blue-950">12</h3>
                    <p class="mt-1 text-xs text-slate-400">Buku tidak tersedia</p>
                </div>
            </div>

        </div>

        {{-- Tabel Data Buku --}}
        <section class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">

            {{-- Header Tabel --}}
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-bold text-blue-950">
                        <i class="bi bi-collection-fill mr-2 text-blue-600"></i>
                        Daftar Koleksi Buku
                    </h2>
                    <p class="mt-1 text-xs text-slate-400">
                        Informasi seluruh buku yang terdaftar di perpustakaan.
                    </p>
                </div>

                <a href="#"
                   class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                    <i class="bi bi-plus-lg"></i>
                    Tambah Buku
                </a>
            </div>

            {{-- Pencarian dan Filter --}}
            <div class="mb-5 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">

                <div class="relative w-full lg:max-w-sm">
                    <i class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input
                        type="search"
                        placeholder="Cari judul, penulis, atau ISBN..."
                        class="w-full rounded-lg border border-blue-100 bg-white py-2.5 pl-11 pr-4 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >
                </div>

                <div class="flex flex-wrap gap-2">
                    <select class="flex-1 rounded-lg border border-blue-100 bg-white px-3 py-2.5 text-sm text-slate-600 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        <option>Semua Kategori</option>
                        <option>Fiksi</option>
                        <option>Pendidikan</option>
                        <option>Agama</option>
                        <option>Sains & Teknologi</option>
                        <option>Sejarah</option>
                    </select>

                    <select class="flex-1 rounded-lg border border-blue-100 bg-white px-3 py-2.5 text-sm text-slate-600 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        <option>Semua Stok</option>
                        <option>Tersedia</option>
                        <option>Stok Habis</option>
                    </select>
                </div>

            </div>

            {{-- Tabel --}}
            <div class="overflow-x-auto">
                <table class="w-full whitespace-nowrap text-left text-sm">

                    <thead class="bg-blue-50 text-blue-800">
                        <tr>
                            <th class="rounded-l-lg px-4 py-3 font-semibold">No</th>
                            <th class="px-4 py-3 font-semibold">Informasi Buku</th>
                            <th class="px-4 py-3 font-semibold">ISBN</th>
                            <th class="px-4 py-3 font-semibold">Kategori</th>
                            <th class="px-4 py-3 font-semibold">Penerbit</th>
                            <th class="px-4 py-3 font-semibold">Tahun</th>
                            <th class="px-4 py-3 font-semibold">Stok</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="rounded-r-lg px-4 py-3 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 text-slate-600">

                        {{-- Buku 1 --}}
                        <tr class="transition hover:bg-blue-50/50">
                            <td class="px-4 py-4">1</td>

                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="grid h-14 w-11 shrink-0 place-items-center rounded-lg bg-blue-100 text-2xl text-blue-600">
                                        <i class="bi bi-book-fill"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-700">Laskar Pelangi</p>
                                        <p class="mt-1 text-xs text-slate-400">Andrea Hirata</p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-4 py-4">978-979-3062-79-2</td>
                            <td class="px-4 py-4">
                                <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-600">Fiksi</span>
                            </td>
                            <td class="px-4 py-4">Bentang Pustaka</td>
                            <td class="px-4 py-4">2005</td>
                            <td class="px-4 py-4 font-semibold text-slate-700">15</td>
                            <td class="px-4 py-4">
                                <span class="rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-700">Tersedia</span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex justify-center gap-2">
                                    <a href="#" title="Detail" class="rounded-lg bg-blue-50 p-2 text-blue-600 hover:bg-blue-100"><i class="bi bi-eye"></i></a>
                                    <a href="#" title="Edit" class="rounded-lg bg-amber-50 p-2 text-amber-600 hover:bg-amber-100"><i class="bi bi-pencil-square"></i></a>
                                    <a href="#" title="Hapus" class="rounded-lg bg-red-50 p-2 text-red-500 hover:bg-red-100"><i class="bi bi-trash"></i></a>
                                </div>
                            </td>
                        </tr>

                        {{-- Buku 2 --}}
                        <tr class="transition hover:bg-blue-50/50">
                            <td class="px-4 py-4">2</td>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="grid h-14 w-11 shrink-0 place-items-center rounded-lg bg-sky-100 text-2xl text-sky-600">
                                        <i class="bi bi-book-fill"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-700">Bumi Manusia</p>
                                        <p class="mt-1 text-xs text-slate-400">Pramoedya Ananta Toer</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">978-979-97312-3-4</td>
                            <td class="px-4 py-4">
                                <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-600">Fiksi</span>
                            </td>
                            <td class="px-4 py-4">Lentera Dipantara</td>
                            <td class="px-4 py-4">1980</td>
                            <td class="px-4 py-4 font-semibold text-slate-700">8</td>
                            <td class="px-4 py-4">
                                <span class="rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-700">Tersedia</span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex justify-center gap-2">
                                    <a href="#" class="rounded-lg bg-blue-50 p-2 text-blue-600"><i class="bi bi-eye"></i></a>
                                    <a href="#" class="rounded-lg bg-amber-50 p-2 text-amber-600"><i class="bi bi-pencil-square"></i></a>
                                    <a href="#" class="rounded-lg bg-red-50 p-2 text-red-500"><i class="bi bi-trash"></i></a>
                                </div>
                            </td>
                        </tr>

                        {{-- Buku 3 --}}
                        <tr class="transition hover:bg-blue-50/50">
                            <td class="px-4 py-4">3</td>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="grid h-14 w-11 shrink-0 place-items-center rounded-lg bg-cyan-100 text-2xl text-cyan-600">
                                        <i class="bi bi-book-fill"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-700">Pemrograman Web</p>
                                        <p class="mt-1 text-xs text-slate-400">Abdul Kadir</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">978-602-8758-14-2</td>
                            <td class="px-4 py-4">
                                <span class="rounded-full bg-sky-50 px-3 py-1 text-xs font-medium text-sky-600">Teknologi</span>
                            </td>
                            <td class="px-4 py-4">Andi Publisher</td>
                            <td class="px-4 py-4">2022</td>
                            <td class="px-4 py-4 font-semibold text-slate-700">12</td>
                            <td class="px-4 py-4">
                                <span class="rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-700">Tersedia</span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex justify-center gap-2">
                                    <a href="#" class="rounded-lg bg-blue-50 p-2 text-blue-600"><i class="bi bi-eye"></i></a>
                                    <a href="#" class="rounded-lg bg-amber-50 p-2 text-amber-600"><i class="bi bi-pencil-square"></i></a>
                                    <a href="#" class="rounded-lg bg-red-50 p-2 text-red-500"><i class="bi bi-trash"></i></a>
                                </div>
                            </td>
                        </tr>

                        {{-- Buku 4 --}}
                        <tr class="transition hover:bg-blue-50/50">
                            <td class="px-4 py-4">4</td>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="grid h-14 w-11 shrink-0 place-items-center rounded-lg bg-orange-100 text-2xl text-orange-600">
                                        <i class="bi bi-book-fill"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-700">Sejarah Indonesia</p>
                                        <p class="mt-1 text-xs text-slate-400">M.C. Ricklefs</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">978-979-461-929-9</td>
                            <td class="px-4 py-4">
                                <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-600">Sejarah</span>
                            </td>
                            <td class="px-4 py-4">Serambi</td>
                            <td class="px-4 py-4">2008</td>
                            <td class="px-4 py-4 font-semibold text-slate-700">0</td>
                            <td class="px-4 py-4">
                                <span class="rounded-full bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-600">Stok Habis</span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex justify-center gap-2">
                                    <a href="#" class="rounded-lg bg-blue-50 p-2 text-blue-600"><i class="bi bi-eye"></i></a>
                                    <a href="#" class="rounded-lg bg-amber-50 p-2 text-amber-600"><i class="bi bi-pencil-square"></i></a>
                                    <a href="#" class="rounded-lg bg-red-50 p-2 text-red-500"><i class="bi bi-trash"></i></a>
                                </div>
                            </td>
                        </tr>

                        {{-- Buku 5 --}}
                        <tr class="transition hover:bg-blue-50/50">
                            <td class="px-4 py-4">5</td>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="grid h-14 w-11 shrink-0 place-items-center rounded-lg bg-emerald-100 text-2xl text-emerald-600">
                                        <i class="bi bi-book-fill"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-700">Matematika Dasar</p>
                                        <p class="mt-1 text-xs text-slate-400">Budi Santoso</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">978-602-1234-56-7</td>
                            <td class="px-4 py-4">
                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-600">Pendidikan</span>
                            </td>
                            <td class="px-4 py-4">Erlangga</td>
                            <td class="px-4 py-4">2023</td>
                            <td class="px-4 py-4 font-semibold text-slate-700">20</td>
                            <td class="px-4 py-4">
                                <span class="rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-700">Tersedia</span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex justify-center gap-2">
                                    <a href="#" class="rounded-lg bg-blue-50 p-2 text-blue-600"><i class="bi bi-eye"></i></a>
                                    <a href="#" class="rounded-lg bg-amber-50 p-2 text-amber-600"><i class="bi bi-pencil-square"></i></a>
                                    <a href="#" class="rounded-lg bg-red-50 p-2 text-red-500"><i class="bi bi-trash"></i></a>
                                </div>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-blue-50 pt-4">

                <p class="text-xs text-slate-400">
                    Menampilkan <span class="font-semibold text-slate-600">1–5</span> dari
                    <span class="font-semibold text-slate-600">120</span> judul buku
                </p>

                <div class="flex items-center gap-1">
                    <button type="button" class="rounded-lg border border-blue-100 px-3 py-2 text-sm text-slate-400 hover:bg-blue-50">
                        <i class="bi bi-chevron-left"></i>
                    </button>

                    <button type="button" class="rounded-lg bg-blue-600 px-3 py-2 text-sm font-semibold text-white">
                        1
                    </button>

                    <button type="button" class="rounded-lg border border-blue-100 px-3 py-2 text-sm text-slate-600 hover:bg-blue-50">
                        2
                    </button>

                    <button type="button" class="rounded-lg border border-blue-100 px-3 py-2 text-sm text-slate-600 hover:bg-blue-50">
                        3
                    </button>

                    <button type="button" class="rounded-lg border border-blue-100 px-3 py-2 text-sm text-slate-600 hover:bg-blue-50">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                </div>

            </div>

        </section>
    </div>
</x-app-layout>