
<header class="sticky top-0 z-40 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6">

    <!-- KIRI: Hamburger dan Judul -->
    <div class="flex items-center gap-3">

        <label for="menu"
            class="cursor-pointer rounded-lg p-2 text-2xl text-slate-600 transition hover:bg-slate-100 lg:hidden">
            <i class="bi bi-list"></i>
        </label>

    </div>


    <!-- KANAN: Notifikasi dan Profil -->
    <div class="flex items-center gap-4">

        <!-- NOTIFIKASI -->
        <button type="button"
            class="relative rounded-full p-2 text-slate-600 transition hover:bg-slate-100">

            <i class="bi bi-bell-fill text-lg"></i>

            <span class="absolute right-1 top-1 h-2 w-2 rounded-full bg-red-500"></span>

        </button>


        <!-- DROPDOWN PROFIL -->
        <div x-data="{ profileOpen: false }"
            @keydown.escape.window="profileOpen = false"
            class="relative">

            <!-- TOMBOL PROFIL -->
            <button type="button"
                @click="profileOpen = !profileOpen"
                class="flex items-center gap-2 rounded-lg px-2 py-1.5 transition hover:bg-slate-100 focus:outline-none">

                <i class="bi bi-person-circle text-3xl text-slate-500"></i>

                <div class="hidden text-left sm:block">

                    <p class="text-sm font-semibold text-slate-700">
                        {{ Auth::user()->name }}
                    </p>

                    <p class="text-xs text-slate-500">
                        {{ Auth::user()->getRoleNames()->first() ?? 'Pengguna' }}
                    </p>

                </div>

                <i class="bi bi-chevron-down text-xs text-slate-500 transition-transform duration-200"
                    :class="{ 'rotate-180': profileOpen }"></i>

            </button>


            <!-- MENU DROPDOWN -->
            <div x-cloak
                x-show="profileOpen"
                @click.outside="profileOpen = false"
                x-transition
                class="absolute right-0 z-50 mt-3 w-56 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl">

                <!-- INFORMASI USER -->
                <div class="border-b border-slate-100 bg-slate-50 px-4 py-3">

                    <p class="truncate text-sm font-semibold text-slate-800">
                        {{ Auth::user()->name }}
                    </p>

                    <p class="truncate text-xs text-slate-500">
                        {{ Auth::user()->email }}
                    </p>

                </div>


                <!-- MENU -->
                <div class="p-2">

                    <!-- PROFILE -->
                    <a href="{{ route('profile.edit') }}"
                        class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-slate-600 transition hover:bg-blue-50 hover:text-blue-600">

                        <i class="bi bi-person text-lg"></i>

                        <span>Profile</span>

                    </a>


                    <!-- LOGOUT -->
                    <button type="button"
                        @click="profileOpen = false; openLogoutModal()"
                        class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-red-600 transition hover:bg-red-50">

                        <i class="bi bi-box-arrow-right text-lg"></i>

                        <span>Logout</span>

                    </button>

                </div>

            </div>

        </div>

    </div>

</header>