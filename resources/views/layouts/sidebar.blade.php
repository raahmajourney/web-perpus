
<aside class="fixed inset-y-0 left-0 z-40 flex w-60 -translate-x-full flex-col overflow-y-auto bg-slate-700 text-slate-200 transition-transform peer-checked:translate-x-0 lg:translate-x-0">

    <!-- Logo -->
    <div class="flex items-center gap-3 border-b border-slate-600 px-5 py-3">
        <i class="bi bi-book-half text-3xl text-white"></i>

        <span class="text-sm font-semibold leading-snug text-white">
            Perpustakaan Desa<br>Padang Kalua
        </span>
    </div>

    <nav class="space-y-1 p-3 text-sm">

        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}"
            class="flex items-center gap-3 rounded-lg border-l-4 px-3 py-2.5 transition
            {{ request()->routeIs('dashboard')
                ? 'border-blue-400 bg-blue-600 font-semibold text-white shadow-md'
                : 'border-transparent text-slate-200 hover:bg-slate-600 hover:text-white' }}">
            <i class="bi bi-house-door-fill text-lg"></i>
            Dashboard
        </a>

        <!-- Data Buku -->
        <a href="{{ route('buku.index') }}"
            class="flex items-center gap-3 rounded-lg border-l-4 px-3 py-2.5 transition
            {{ request()->routeIs('buku.*')
                ? 'border-blue-400 bg-blue-600 font-semibold text-white shadow-md'
                : 'border-transparent text-slate-200 hover:bg-slate-600 hover:text-white' }}">
            <i class="bi bi-book text-lg"></i>
            Data Buku
        </a>

        <!-- Kategori Buku -->
        <a href="{{ route('kategori-buku.index') }}"
            class="flex items-center gap-3 rounded-lg border-l-4 px-3 py-2.5 transition
            {{ request()->routeIs('kategori-buku.*')
                ? 'border-blue-400 bg-blue-600 font-semibold text-white shadow-md'
                : 'border-transparent text-slate-200 hover:bg-slate-600 hover:text-white' }}">
            <i class="bi bi-tag-fill text-lg"></i>
            Kategori Buku
        </a>

        <!-- Data Anggota -->
        <a href="{{ route('anggota.index') }}"
            class="flex items-center gap-3 rounded-lg border-l-4 px-3 py-2.5 transition
            {{ request()->routeIs('anggota.*')
                ? 'border-blue-400 bg-blue-600 font-semibold text-white shadow-md'
                : 'border-transparent text-slate-200 hover:bg-slate-600 hover:text-white' }}">
            <i class="bi bi-people-fill text-lg"></i>
            Data Anggota
        </a>

        <!-- Peminjaman -->
        <a href="{{ route('peminjaman.index') }}"
            class="flex items-center gap-3 rounded-lg border-l-4 px-3 py-2.5 transition
            {{ request()->routeIs('peminjaman.*')
                ? 'border-blue-400 bg-blue-600 font-semibold text-white shadow-md'
                : 'border-transparent text-slate-200 hover:bg-slate-600 hover:text-white' }}">
            <i class="bi bi-file-earmark-text-fill text-lg"></i>
            Peminjaman
        </a>

        <!-- Pengembalian -->
        <a href="{{ route('pengembalian.index') }}"
            class="flex items-center gap-3 rounded-lg border-l-4 px-3 py-2.5 transition
            {{ request()->routeIs('pengembalian.*')
                ? 'border-blue-400 bg-blue-600 font-semibold text-white shadow-md'
                : 'border-transparent text-slate-200 hover:bg-slate-600 hover:text-white' }}">
            <i class="bi bi-arrow-counterclockwise text-lg"></i>
            Pengembalian
        </a>

        <!-- Laporan -->
        <a href="{{ route('laporan.index') }}"
            class="flex items-center gap-3 rounded-lg border-l-4 px-3 py-2.5 transition
            {{ request()->routeIs('laporan.*')
                ? 'border-blue-400 bg-blue-600 font-semibold text-white shadow-md'
                : 'border-transparent text-slate-200 hover:bg-slate-600 hover:text-white' }}">
            <i class="bi bi-journal-text text-lg"></i>
            Laporan
        </a>

        <hr class="my-4 border-slate-500">

        <!-- Logout -->
        <button type="button"
            onclick="openLogoutModal()"
            class="flex w-full items-center gap-3 rounded-lg border-l-4 border-transparent px-3 py-2.5 text-left text-slate-200 transition hover:bg-red-600 hover:text-white">

            <i class="bi bi-box-arrow-right text-lg"></i>
            Logout
        </button>

    </nav>
</aside>