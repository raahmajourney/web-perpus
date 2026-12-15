<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Perpustakaan Desa Padang Kalua') }}</title>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-800 antialiased">

    <div class="min-h-screen p-3 sm:p-5 lg:p-8">

        <div class="mx-auto max-w-6xl overflow-hidden rounded-xl border border-slate-300 bg-white shadow-sm">

            {{-- Header --}}
            <header class="flex min-h-[62px] items-center justify-between border-b border-slate-200 bg-white px-5 sm:px-8">

                <div class="flex items-center gap-3">
                    <div class="flex gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-slate-300"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-slate-300"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-slate-300"></span>
                    </div>

                    <span class="ml-2 text-sm font-semibold tracking-wide text-slate-700">
                        Sistem Informasi Perpustakaan Desa Padang Kalua
                    </span>
                </div>

                <div class="hidden items-center gap-2 sm:flex">
                    <svg class="h-8 w-8 text-blue-900" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M12 6.5C9.5 4.5 5.5 4 3 5v14c2.5-1 6.5-.5 9 1.5m0-14C14.5 4.5 18.5 4 21 5v14c-2.5-1-6.5-.5-9 1.5m0-14v14"/>
                    </svg>

                    <div class="text-[11px] font-semibold leading-tight text-slate-700">
                        Perpustakaan Desa<br>
                        Padang Kalua
                    </div>
                </div>

            </header>

            {{-- Content --}}
            <main class="p-4 sm:p-7">
                {{ $slot }}
            </main>

        </div>

    </div>

</body>
</html>