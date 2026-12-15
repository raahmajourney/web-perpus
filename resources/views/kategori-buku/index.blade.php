
<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-blue-950">Kategori Buku</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola kategori buku perpustakaan.</p>
        </div>
    </x-slot>

    <div class="space-y-5">
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Total Kategori</p>
                <h3 class="mt-2 text-3xl font-bold text-blue-950">8</h3>
                <p class="mt-1 text-xs text-blue-600">Kategori terdaftar</p>
            </div>
            <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Total Buku</p>
                <h3 class="mt-2 text-3xl font-bold text-blue-950">120</h3>
                <p class="mt-1 text-xs text-blue-600">Seluruh kategori</p>
            </div>
            <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Kategori Terpopuler</p>
                <h3 class="mt-2 text-xl font-bold text-blue-950">Fiksi</h3>
                <p class="mt-1 text-xs text-blue-600">28 judul buku</p>
            </div>
        </div>

        <section class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-bold text-blue-950">Daftar Kategori</h2>
                    <p class="mt-1 text-xs text-slate-400">Informasi kategori buku yang tersedia.</p>
                </div>
                <a href="#" class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">
                    <i class="bi bi-plus-lg mr-1"></i> Tambah Kategori
                </a>
            </div>

            <div class="mb-4 flex flex-wrap gap-3">
                <input type="search" placeholder="Cari kategori..." class="w-full rounded-lg border border-blue-100 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-100 sm:max-w-xs">
                <select class="rounded-lg border border-blue-100 px-4 py-2.5 text-sm text-slate-600 focus:ring-blue-100">
                    <option>Semua Kategori</option>
                    <option>Fiksi</option>
                    <option>Pendidikan</option>
                </select>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <thead class="bg-blue-50 text-blue-800">
                        <tr>
                            <th class="rounded-l-lg px-4 py-3">No</th>
                            <th class="px-4 py-3">Nama Kategori</th>
                            <th class="px-4 py-3">Deskripsi</th>
                            <th class="px-4 py-3">Jumlah Buku</th>
                            <th class="rounded-r-lg px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-600">
                        @foreach ([
                            ['Fiksi','Novel dan cerita rekaan','28'],
                            ['Pendidikan','Buku pelajaran dan referensi','22'],
                            ['Agama','Buku keagamaan dan spiritual','18'],
                            ['Sains & Teknologi','Ilmu pengetahuan dan teknologi','15'],
                            ['Sejarah','Sejarah Indonesia dan dunia','12'],
                            ['Komputer','Pemrograman dan teknologi informasi','10'],
                            ['Biografi','Kisah hidup tokoh inspiratif','8'],
                            ['Umum','Buku pengetahuan umum','7']
                        ] as $i => $kategori)
                        <tr class="hover:bg-blue-50/50">
                            <td class="px-4 py-4">{{ $i + 1 }}</td>
                            <td class="px-4 py-4 font-semibold text-slate-700">{{ $kategori[0] }}</td>
                            <td class="px-4 py-4">{{ $kategori[1] }}</td>
                            <td class="px-4 py-4">
                                <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">{{ $kategori[2] }} Buku</span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex gap-2">
                                    <a href="#" class="rounded-lg bg-amber-50 p-2 text-amber-600 hover:bg-amber-100"><i class="bi bi-pencil-square"></i></a>
                                    <a href="#" class="rounded-lg bg-red-50 p-2 text-red-500 hover:bg-red-100"><i class="bi bi-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-5 flex items-center justify-between text-xs text-slate-400">
                <span>Menampilkan 8 kategori</span>
                <span>Halaman 1 dari 1</span>
            </div>
        </section>
    </div>
</x-app-layout>
