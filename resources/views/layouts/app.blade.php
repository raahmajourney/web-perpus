
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Perpustakaan') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Tailwind CSS -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style type="text/tailwindcss">
        @theme {
            --font-sans: 'Figtree', ui-sans-serif, system-ui, sans-serif;
        }
    </style>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

</head>

<body class="font-sans antialiased bg-slate-100 text-slate-800">

    <!-- Checkbox Sidebar -->
    <input type="checkbox" id="menu" class="peer sr-only">

    <!-- Sidebar -->
    @include('layouts.sidebar')

    <!-- Overlay Sidebar -->
    <label for="menu"
        class="fixed inset-0 z-30 hidden bg-black/40 peer-checked:block lg:peer-checked:hidden">
    </label>


    <!-- KONTEN UTAMA -->
    <div class="min-h-screen lg:pl-60">

        <!-- NAVIGATION -->
        @include('layouts.navigation')


        <!-- HEADER HALAMAN -->
        @isset($header)
            <div class="px-4 pt-5 sm:px-6">
                {{ $header }}
            </div>
        @endisset


        <!-- ISI HALAMAN -->
        <main class="p-4 sm:px-6">
            {{ $slot }}
        </main>

    </div>


    <!-- MODAL KONFIRMASI LOGOUT -->
    <div id="logoutModal"
        class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/50 p-4">

        <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl">

            <!-- ICON -->
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-red-100">
                <i class="bi bi-box-arrow-right text-3xl text-red-600"></i>
            </div>

            <!-- JUDUL -->
            <h3 class="text-center text-lg font-bold text-slate-800">
                Konfirmasi Logout
            </h3>

            <!-- PESAN -->
            <p class="mt-2 text-center text-sm text-slate-500">
                Apakah Anda yakin ingin keluar dari aplikasi
                Perpustakaan Desa Padang Kalua?
            </p>

            <!-- TOMBOL -->
            <div class="mt-6 flex justify-center gap-3">

                <button type="button"
                    onclick="closeLogoutModal()"
                    class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100">
                    Batal
                </button>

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


    <!-- JAVASCRIPT MODAL -->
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

        // Klik area luar modal
        document.getElementById('logoutModal').addEventListener('click', function(event) {
            if (event.target === this) {
                closeLogoutModal();
            }
        });

        // Tombol Escape
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeLogoutModal();
            }
        });
    </script>

</body>
</html>
