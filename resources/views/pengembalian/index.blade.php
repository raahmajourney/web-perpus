
<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-blue-950">Pengembalian Buku</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola transaksi pengembalian buku perpustakaan.</p>
        </div>
    </x-slot>

    <div class="space-y-5">
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Total Pengembalian</p>
                <h3 class="mt-2 text-3xl font-bold text-blue-950">73</h3>
                <p class="mt-1 text-xs text-blue-600">Seluruh transaksi</p>
            </div>
            <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Pengembalian Hari Ini</p>
                <h3 class="mt-2 text-3xl font-bold text-emerald-600">8</h3>
                <p class="mt-1 text-xs text-slate-400">Buku telah dikembalikan</p>
            </div>
            <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Total Denda</p>
                <h3 class="mt-2 text-3xl font-bold text-orange-500">Rp75.000</h3>
                <p class="mt-1 text-xs text-slate-400">Akumulasi denda contoh</p>
            </div>
        </div>

        <section class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-bold text-blue-950">Riwayat Pengembalian</h2>
                    <p class="mt-1 text-xs text-slate-400">Daftar buku yang telah dikembalikan anggota.</p>
                </div>
                <a href="#" class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                    <i class="bi bi-plus-lg mr-1"></i> Proses Pengembalian
                </a>
            </div>

            <div class="mb-4 flex flex-wrap gap-3">
                <input type="search" placeholder="Cari anggota atau judul buku..." class="w-full rounded-lg border border-blue-100 px-4 py-2.5 text-sm sm:max-w-xs">
                <select class="rounded-lg border border-blue-100 px-4 py-2.5 text-sm text-slate-600">
                    <option>Semua Status</option>
                    <option>Tepat Waktu</option>
                    <option>Terlambat</option>
                </select>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <thead class="bg-blue-50 text-blue-800">
                        <tr>
                            <th class="rounded-l-lg px-4 py-3">No</th>
                            <th class="px-4 py-3">Kode Transaksi</th>
                            <th class="px-4 py-3">Nama Anggota</th>
                            <th class="px-4 py-3">Judul Buku</th>
                            <th class="px-4 py-3">Tgl Pinjam</th>
                            <th class="px-4 py-3">Tgl Kembali</th>
                            <th class="px-4 py-3">Denda</th>
                            <th class="rounded-r-lg px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-600">
                        @foreach ([
                            ['PJM005','Dedi Kurniawan','Filsafat Hidup','02 Okt 2025','08 Okt 2025','Rp0','Tepat Waktu'],
                            ['PJM006','Agus Setiawan','Belajar Laravel','01 Okt 2025','08 Okt 2025','Rp5.000','Terlambat'],
                            ['PJM007','Siti Rahmawati','Ilmu Pengetahuan','01 Okt 2025','07 Okt 2025','Rp0','Tepat Waktu'],
                            ['PJM008','Andi Pratama','Matematika Dasar','28 Sep 2025','05 Okt 2025','Rp10.000','Terlambat'],
                            ['PJM009','Rina Fitriani','Sejarah Indonesia','28 Sep 2025','04 Okt 2025','Rp0','Tepat Waktu']
                        ] as $i => $kembali)
                        <tr class="hover:bg-blue-50/50">
                            <td class="px-4 py-4">{{ $i + 1 }}</td>
                            <td class="px-4 py-4 font-semibold text-blue-700">{{ $kembali[0] }}</td>
                            <td class="px-4 py-4 font-medium text-slate-700">{{ $kembali[1] }}</td>
                            <td class="px-4 py-4">{{ $kembali[2] }}</td>
                            <td class="px-4 py-4">{{ $kembali[3] }}</td>
                            <td class="px-4 py-4">{{ $kembali[4] }}</td>
                            <td class="px-4 py-4 font-medium">{{ $kembali[5] }}</td>
                            <td class="px-4 py-4">
                                @if($kembali[6] == 'Tepat Waktu')
                                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">Tepat Waktu</span>
                                @else
                                    <span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-600">Terlambat</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-app-layout>
