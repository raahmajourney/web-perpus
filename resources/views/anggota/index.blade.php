
<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-blue-950">Data Anggota</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola data anggota perpustakaan.</p>
        </div>
    </x-slot>

    <div class="space-y-5">
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Total Anggota</p>
                <h3 class="mt-2 text-3xl font-bold text-blue-950">45</h3>
                <p class="mt-1 text-xs text-blue-600">Seluruh anggota</p>
            </div>
            <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Anggota Aktif</p>
                <h3 class="mt-2 text-3xl font-bold text-emerald-600">42</h3>
                <p class="mt-1 text-xs text-slate-400">Status aktif</p>
            </div>
            <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Anggota Nonaktif</p>
                <h3 class="mt-2 text-3xl font-bold text-red-500">3</h3>
                <p class="mt-1 text-xs text-slate-400">Status nonaktif</p>
            </div>
        </div>

        <section class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-bold text-blue-950">Daftar Anggota</h2>
                    <p class="mt-1 text-xs text-slate-400">Data seluruh anggota perpustakaan.</p>
                </div>
                <a href="#" class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                    <i class="bi bi-person-plus mr-1"></i> Tambah Anggota
                </a>
            </div>

            <div class="mb-4 flex flex-wrap gap-3">
                <input type="search" placeholder="Cari nama atau nomor anggota..." class="w-full rounded-lg border border-blue-100 px-4 py-2.5 text-sm focus:ring-blue-100 sm:max-w-xs">
                <select class="rounded-lg border border-blue-100 px-4 py-2.5 text-sm text-slate-600">
                    <option>Semua Status</option>
                    <option>Aktif</option>
                    <option>Nonaktif</option>
                </select>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <thead class="bg-blue-50 text-blue-800">
                        <tr>
                            <th class="rounded-l-lg px-4 py-3">No</th>
                            <th class="px-4 py-3">Anggota</th>
                            <th class="px-4 py-3">No. Telepon</th>
                            <th class="px-4 py-3">Alamat</th>
                            <th class="px-4 py-3">Tanggal Bergabung</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="rounded-r-lg px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-600">
                        @foreach ([
                            ['AGT001','Andi Pratama','andi@email.com','081234567890','Padang Kalua','01 Okt 2025','Aktif'],
                            ['AGT002','Siti Nurhaliza','siti@email.com','081234567891','Palopo','02 Okt 2025','Aktif'],
                            ['AGT003','Budi Santoso','budi@email.com','081234567892','Masamba','03 Okt 2025','Aktif'],
                            ['AGT004','Rina Fitriani','rina@email.com','081234567893','Padang Kalua','04 Okt 2025','Nonaktif'],
                            ['AGT005','Dedi Kurniawan','dedi@email.com','081234567894','Palopo','05 Okt 2025','Aktif']
                        ] as $i => $anggota)
                        <tr class="hover:bg-blue-50/50">
                            <td class="px-4 py-4">{{ $i + 1 }}</td>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="grid size-10 shrink-0 place-items-center rounded-full bg-blue-100 font-bold text-blue-700">
                                        {{ strtoupper(substr($anggota[1], 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-700">{{ $anggota[1] }}</p>
                                        <p class="text-xs text-slate-400">{{ $anggota[0] }} · {{ $anggota[2] }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">{{ $anggota[3] }}</td>
                            <td class="px-4 py-4">{{ $anggota[4] }}</td>
                            <td class="px-4 py-4">{{ $anggota[5] }}</td>
                            <td class="px-4 py-4">
                                @if($anggota[6] == 'Aktif')
                                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">Aktif</span>
                                @else
                                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-600">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex gap-2">
                                    <a href="#" class="rounded-lg bg-blue-50 p-2 text-blue-600"><i class="bi bi-eye"></i></a>
                                    <a href="#" class="rounded-lg bg-amber-50 p-2 text-amber-600"><i class="bi bi-pencil-square"></i></a>
                                    <a href="#" class="rounded-lg bg-red-50 p-2 text-red-500"><i class="bi bi-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-5 flex justify-between text-xs text-slate-400">
                <span>Menampilkan 5 dari 45 anggota</span>
                <span>Halaman 1 dari 9</span>
            </div>
        </section>
    </div>
</x-app-layout>
