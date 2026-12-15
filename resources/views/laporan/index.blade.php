
<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-blue-950">Laporan Perpustakaan</h1>
            <p class="mt-1 text-sm text-slate-500">Rekapitulasi aktivitas dan transaksi perpustakaan.</p>
        </div>
    </x-slot>

    <div class="space-y-5">

        {{-- Filter Laporan --}}
        <section class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
            <div class="mb-4">
                <h2 class="font-bold text-blue-950">
                    <i class="bi bi-funnel mr-2 text-blue-600"></i>
                    Filter Laporan
                </h2>
                <p class="mt-1 text-xs text-slate-400">Pilih periode laporan yang ingin ditampilkan.</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label class="mb-2 block text-xs font-semibold text-slate-600">Jenis Laporan</label>
                    <select class="w-full rounded-lg border border-blue-100 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-100">
                        <option>Semua Laporan</option>
                        <option>Laporan Peminjaman</option>
                        <option>Laporan Pengembalian</option>
                        <option>Laporan Denda</option>
                        <option>Laporan Anggota</option>
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-xs font-semibold text-slate-600">Tanggal Mulai</label>
                    <input type="date" class="w-full rounded-lg border border-blue-100 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-100">
                </div>

                <div>
                    <label class="mb-2 block text-xs font-semibold text-slate-600">Tanggal Selesai</label>
                    <input type="date" class="w-full rounded-lg border border-blue-100 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-100">
                </div>

                <div class="flex items-end">
                    <button type="button" class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                        <i class="bi bi-search mr-1"></i> Tampilkan Laporan
                    </button>
                </div>
            </div>
        </section>

        {{-- Ringkasan --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-slate-500">Total Peminjaman</p>
                    <span class="grid size-10 place-items-center rounded-xl bg-blue-100 text-blue-600"><i class="bi bi-book-half text-lg"></i></span>
                </div>
                <h3 class="mt-3 text-3xl font-bold text-blue-950">85</h3>
                <p class="mt-1 text-xs text-slate-400">Transaksi peminjaman</p>
            </div>

            <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-slate-500">Total Pengembalian</p>
                    <span class="grid size-10 place-items-center rounded-xl bg-emerald-100 text-emerald-600"><i class="bi bi-journal-check text-lg"></i></span>
                </div>
                <h3 class="mt-3 text-3xl font-bold text-blue-950">73</h3>
                <p class="mt-1 text-xs text-slate-400">Buku telah dikembalikan</p>
            </div>

            <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-slate-500">Peminjaman Aktif</p>
                    <span class="grid size-10 place-items-center rounded-xl bg-sky-100 text-sky-600"><i class="bi bi-journal-arrow-up text-lg"></i></span>
                </div>
                <h3 class="mt-3 text-3xl font-bold text-blue-950">12</h3>
                <p class="mt-1 text-xs text-slate-400">Belum dikembalikan</p>
            </div>

            <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-slate-500">Total Denda</p>
                    <span class="grid size-10 place-items-center rounded-xl bg-orange-100 text-orange-600"><i class="bi bi-cash-stack text-lg"></i></span>
                </div>
                <h3 class="mt-3 text-2xl font-bold text-blue-950">Rp75.000</h3>
                <p class="mt-1 text-xs text-slate-400">Akumulasi denda contoh</p>
            </div>
        </div>

        {{-- Rekap Peminjaman --}}
        <section class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-bold text-blue-950">
                        <i class="bi bi-file-earmark-bar-graph mr-2 text-blue-600"></i>
                        Rekapitulasi Peminjaman
                    </h2>
                    <p class="mt-1 text-xs text-slate-400">Ringkasan transaksi berdasarkan periode laporan.</p>
                </div>

                <div class="flex gap-2">
                    <button type="button" class="rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-100">
                        <i class="bi bi-printer mr-1"></i> Cetak
                    </button>
                    <button type="button" class="rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700 hover:bg-emerald-100">
                        <i class="bi bi-file-earmark-excel mr-1"></i> Excel
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <thead class="bg-blue-50 text-blue-800">
                        <tr>
                            <th class="rounded-l-lg px-4 py-3">No</th>
                            <th class="px-4 py-3">Periode</th>
                            <th class="px-4 py-3">Total Peminjaman</th>
                            <th class="px-4 py-3">Pengembalian</th>
                            <th class="px-4 py-3">Masih Dipinjam</th>
                            <th class="rounded-r-lg px-4 py-3">Terlambat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-600">
                        <tr class="hover:bg-blue-50/50">
                            <td class="px-4 py-4">1</td>
                            <td class="px-4 py-4 font-medium text-slate-700">September 2025</td>
                            <td class="px-4 py-4">35</td>
                            <td class="px-4 py-4 text-emerald-600">30</td>
                            <td class="px-4 py-4 text-blue-600">5</td>
                            <td class="px-4 py-4 text-red-500">2</td>
                        </tr>
                        <tr class="hover:bg-blue-50/50">
                            <td class="px-4 py-4">2</td>
                            <td class="px-4 py-4 font-medium text-slate-700">Oktober 2025</td>
                            <td class="px-4 py-4">50</td>
                            <td class="px-4 py-4 text-emerald-600">43</td>
                            <td class="px-4 py-4 text-blue-600">7</td>
                            <td class="px-4 py-4 text-red-500">3</td>
                        </tr>
                        <tr class="bg-blue-50/50 font-bold text-blue-950">
                            <td colspan="2" class="px-4 py-4">Total</td>
                            <td class="px-4 py-4">85</td>
                            <td class="px-4 py-4">73</td>
                            <td class="px-4 py-4">12</td>
                            <td class="px-4 py-4">5</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Informasi Laporan --}}
        <div class="grid gap-5 md:grid-cols-2">
            <section class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                <h2 class="mb-4 font-bold text-blue-950">
                    <i class="bi bi-info-circle mr-2 text-blue-600"></i>
                    Informasi Laporan
                </h2>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between border-b border-slate-100 pb-3">
                        <span class="text-slate-500">Total Anggota</span>
                        <span class="font-semibold text-slate-700">45 Anggota</span>
                    </div>
                    <div class="flex justify-between border-b border-slate-100 pb-3">
                        <span class="text-slate-500">Total Buku</span>
                        <span class="font-semibold text-slate-700">120 Judul</span>
                    </div>
                    <div class="flex justify-between border-b border-slate-100 pb-3">
                        <span class="text-slate-500">Total Kategori</span>
                        <span class="font-semibold text-slate-700">8 Kategori</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Periode Laporan</span>
                        <span class="font-semibold text-slate-700">September - Oktober 2025</span>
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                <h2 class="mb-4 font-bold text-blue-950">
                    <i class="bi bi-lightbulb mr-2 text-blue-600"></i>
                    Ringkasan Aktivitas
                </h2>

                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-blue-100 text-blue-600">
                            <i class="bi bi-book-half"></i>
                        </span>
                        <div>
                            <p class="text-sm font-semibold text-slate-700">85 transaksi peminjaman</p>
                            <p class="text-xs text-slate-400">Total peminjaman pada periode laporan.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-emerald-100 text-emerald-600">
                            <i class="bi bi-check-circle"></i>
                        </span>
                        <div>
                            <p class="text-sm font-semibold text-slate-700">73 buku dikembalikan</p>
                            <p class="text-xs text-slate-400">Buku yang sudah dikembalikan anggota.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-orange-100 text-orange-600">
                            <i class="bi bi-exclamation-circle"></i>
                        </span>
                        <div>
                            <p class="text-sm font-semibold text-slate-700">5 transaksi terlambat</p>
                            <p class="text-xs text-slate-400">Transaksi yang mengalami keterlambatan.</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>

    </div>
</x-app-layout>