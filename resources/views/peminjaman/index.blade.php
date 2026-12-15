
<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-blue-950">Peminjaman Buku</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola transaksi peminjaman buku perpustakaan.</p>
        </div>
    </x-slot>

    <div class="space-y-5">
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Total Peminjaman</p>
                <h3 class="mt-2 text-3xl font-bold text-blue-950">85</h3>
                <p class="mt-1 text-xs text-blue-600">Seluruh transaksi</p>
            </div>
            <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Sedang Dipinjam</p>
                <h3 class="mt-2 text-3xl font-bold text-blue-600">12</h3>
                <p class="mt-1 text-xs text-slate-400">Belum dikembalikan</p>
            </div>
            <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Terlambat</p>
                <h3 class="mt-2 text-3xl font-bold text-red-500">3</h3>
                <p class="mt-1 text-xs text-slate-400">Melewati batas pengembalian</p>
            </div>
        </div>

        <section class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-bold text-blue-950">Daftar Peminjaman</h2>
                    <p class="mt-1 text-xs text-slate-400">Riwayat transaksi peminjaman buku.</p>
                </div>
                <a href="#" class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                    <i class="bi bi-plus-lg mr-1"></i> Tambah Peminjaman
                </a>
            </div>

            <div class="mb-4 flex flex-wrap gap-3">
                <input type="search" placeholder="Cari anggota atau judul buku..." class="w-full rounded-lg border border-blue-100 px-4 py-2.5 text-sm sm:max-w-xs">
                <select class="rounded-lg border border-blue-100 px-4 py-2.5 text-sm text-slate-600">
                    <option>Semua Status</option>
                    <option>Dipinjam</option>
                    <option>Terlambat</option>
                    <option>Dikembalikan</option>
                </select>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <thead class="bg-blue-50 text-blue-800">
                        <tr>
                            <th class="rounded-l-lg px-4 py-3">No</th>
                            <th class="px-4 py-3">Kode Transaksi</th>
                            <th class="px-4 py-3">Anggota</th>
                            <th class="px-4 py-3">Judul Buku</th>
                            <th class="px-4 py-3">Tanggal Pinjam</th>
                            <th class="px-4 py-3">Batas Kembali</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="rounded-r-lg px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-600">
                        @foreach ([
                            ['PJM001','Andi Pratama','Laskar Pelangi','04 Okt 2025','11 Okt 2025','Dipinjam'],
                            ['PJM002','Siti Nurhaliza','Bumi Manusia','04 Okt 2025','11 Okt 2025','Dipinjam'],
                            ['PJM003','Budi Santoso','Pemrograman Web','03 Okt 2025','10 Okt 2025','Terlambat'],
                            ['PJM004','Rina Fitriani','Sejarah Indonesia','03 Okt 2025','10 Okt 2025','Dipinjam'],
                            ['PJM005','Dedi Kurniawan','Filsafat Hidup','02 Okt 2025','09 Okt 2025','Dikembalikan']
                        ] as $i => $pinjam)
                        <tr class="hover:bg-blue-50/50">
                            <td class="px-4 py-4">{{ $i + 1 }}</td>
                            <td class="px-4 py-4 font-semibold text-blue-700">{{ $pinjam[0] }}</td>
                            <td class="px-4 py-4 font-medium text-slate-700">{{ $pinjam[1] }}</td>
                            <td class="px-4 py-4">{{ $pinjam[2] }}</td>
                            <td class="px-4 py-4">{{ $pinjam[3] }}</td>
                            <td class="px-4 py-4">{{ $pinjam[4] }}</td>
                            <td class="px-4 py-4">
                                @if($pinjam[5] == 'Dipinjam')
                                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">Dipinjam</span>
                                @elseif($pinjam[5] == 'Terlambat')
                                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-600">Terlambat</span>
                                @else
                                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">Dikembalikan</span>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                <a href="#" class="rounded-lg bg-blue-50 p-2 text-blue-600"><i class="bi bi-eye"></i></a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-app-layout>