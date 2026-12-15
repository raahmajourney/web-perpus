
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Perpustakaan') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style type="text/tailwindcss">
        @theme {
            --font-sans: 'Figtree', ui-sans-serif, system-ui, sans-serif;
        }
    </style>
</head>

<body class="font-sans antialiased bg-slate-100 text-slate-800">

    <input type="checkbox" id="menu" class="peer sr-only">

    @include('layouts.sidebar')

    <!-- Latar gelap saat sidebar terbuka di HP -->
    <label for="menu"
        class="fixed inset-0 z-30 hidden bg-black/40 peer-checked:block lg:peer-checked:hidden">
    </label>

    <!-- Konten Utama -->
    <div class="min-h-screen lg:pl-60">

        <!-- Header -->
        <header class="flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6">

            <label for="menu" class="cursor-pointer text-2xl lg:invisible">
                <i class="bi bi-list"></i>
            </label>

            <div class="flex items-center gap-5">
                <i class="bi bi-bell-fill text-lg text-slate-600"></i>

                <div class="flex items-center gap-2 text-sm font-medium">
                    <i class="bi bi-person-circle text-3xl text-slate-500"></i>
                    Admin
                    <i class="bi bi-chevron-down text-xs"></i>
                </div>
            </div>

        </header>

        <!-- Header Halaman -->
        @isset($header)
            <div class="px-4 pt-5 sm:px-6">
                {{ $header }}
            </div>
        @endisset

        <!-- Isi Halaman -->
        <main class="p-4 sm:px-6">
            {{ $slot }}
        </main>

    </div>

    <!-- MODAL KONFIRMASI LOGOUT -->
    <div id="logoutModal"
        class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/50 p-4">

        <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl">

            <!-- Icon -->
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-red-100">
                <i class="bi bi-box-arrow-right text-3xl text-red-600"></i>
            </div>

            <!-- Judul -->
            <h3 class="text-center text-lg font-bold text-slate-800">
                Konfirmasi Logout
            </h3>

            <!-- Pesan -->
            <p class="mt-2 text-center text-sm text-slate-500">
                Apakah Anda yakin ingin keluar dari aplikasi
                Perpustakaan Desa Padang Kalua?
            </p>

            <!-- Tombol -->
            <div class="mt-6 flex justify-center gap-3">

                <!-- Batal -->
                <button type="button"
                    onclick="closeLogoutModal()"
                    class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100">
                    Batal
                </button>

                <!-- Konfirmasi Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                        class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700">
                        Ya, Logout
                    </button>
                </form>

            </div>

        </div>
    </div>

    <!-- JavaScript Modal -->
    <script>
        function openLogoutModal() {
            const modal = document.getElementById('logoutModal');

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeLogoutModal() {
            const modal = document.getElementById('logoutModal');

            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Menutup modal jika pengguna klik area luar modal
        document.getElementById('logoutModal').addEventListener('click', function(event) {
            if (event.target === this) {
                closeLogoutModal();
            }
        });

        // Menutup modal menggunakan tombol Escape
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeLogoutModal();
            }
        });
    </script>

</body>
</html>