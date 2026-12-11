
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Perpustakaan Desa Padang Kalua</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        .hero-bg {
            background: linear-gradient(120deg, #eff6ff 0%, #dbeafe 55%, #bfdbfe 100%);
        }
    </style>
</head>

<body class="bg-white text-slate-800">

    <!-- NAVBAR -->
    <nav class="fixed top-0 z-50 w-full bg-white/90 backdrop-blur-lg border-b border-blue-100">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <a href="#" class="flex items-center gap-3">
                <div class="w-11 h-11 bg-blue-700 rounded-xl flex items-center justify-center text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            d="M12 7v14m0-14C10.5 5.5 8 5 4 5v14c4 0 6.5.5 8 2m0-14c1.5-1.5 4-2 8-2v14c-4 0-6.5.5-8 2"/>
                    </svg>
                </div>

                <div>
                    <h1 class="font-extrabold text-blue-900 text-sm md:text-base">
                        PERPUSTAKAAN DESA
                    </h1>
                    <p class="text-xs text-blue-600 font-semibold">
                        PADANG KALUA
                    </p>
                </div>
            </a>

            <div class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-600">
                <a href="#beranda" class="hover:text-blue-700">Beranda</a>
                <a href="#tentang" class="hover:text-blue-700">Tentang</a>
                <a href="#layanan" class="hover:text-blue-700">Layanan</a>
                <a href="#koleksi" class="hover:text-blue-700">Koleksi</a>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}"
                    class="bg-blue-700 hover:bg-blue-800 text-white px-5 py-2.5 rounded-xl text-sm font-bold transition shadow-lg shadow-blue-200">
                    Login
                </a>
            </div>

        </div>
    </nav>


    <!-- HERO SECTION -->
    <section id="beranda" class="hero-bg pt-36 pb-24 overflow-hidden">

        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-14 items-center">

            <div>
                <div class="inline-flex items-center gap-2 bg-white text-blue-700 px-4 py-2 rounded-full text-xs font-bold shadow-sm mb-7">
                    <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                    SISTEM INFORMASI PERPUSTAKAAN DIGITAL
                </div>

                <h1 class="text-4xl md:text-6xl font-extrabold text-blue-950 leading-tight mb-6">
                    Jelajahi Ilmu,
                    <span class="text-blue-600">Bangun Masa Depan.</span>
                </h1>

                <p class="text-slate-600 leading-relaxed text-base md:text-lg mb-8 max-w-lg">
                    Selamat datang di Sistem Informasi Perpustakaan
                    Desa Padang Kalua. Temukan berbagai koleksi buku,
                    perluas wawasan, dan dapatkan kemudahan dalam
                    mengakses informasi perpustakaan secara digital.
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="#koleksi"
                        class="bg-blue-700 hover:bg-blue-800 text-white px-7 py-4 rounded-xl font-bold shadow-xl shadow-blue-200 transition">
                        Jelajahi Koleksi →
                    </a>

                    <a href="#tentang"
                        class="bg-white text-blue-700 border border-blue-200 px-7 py-4 rounded-xl font-bold hover:bg-blue-50 transition">
                        Pelajari Lebih Lanjut
                    </a>
                </div>

                <div class="flex items-center gap-4 mt-10">
                    <div class="flex -space-x-3">
                        <div class="w-10 h-10 bg-blue-200 border-2 border-white rounded-full flex items-center justify-center">📚</div>
                        <div class="w-10 h-10 bg-blue-300 border-2 border-white rounded-full flex items-center justify-center">📖</div>
                        <div class="w-10 h-10 bg-blue-400 border-2 border-white rounded-full flex items-center justify-center">🎓</div>
                    </div>

                    <div>
                        <p class="text-sm font-bold text-blue-950">Sumber Pengetahuan</p>
                        <p class="text-xs text-slate-500">Untuk masyarakat Desa Padang Kalua</p>
                    </div>
                </div>
            </div>

            <!-- HERO IMAGE -->
            <div class="relative">
                <div class="absolute -top-8 -right-8 w-40 h-40 bg-blue-300 rounded-full blur-3xl opacity-40"></div>

                <div class="relative bg-white p-4 rounded-3xl shadow-2xl shadow-blue-900/10 rotate-1">
                    <img
                        src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=1000"
                        alt="Perpustakaan"
                        class="w-full h-[420px] object-cover rounded-2xl"
                    >

                    <div class="absolute bottom-8 left-8 right-8 bg-white/95 backdrop-blur p-5 rounded-2xl shadow-lg">
                        <p class="text-blue-700 text-xs font-bold mb-1">PERPUSTAKAAN DESA</p>
                        <h3 class="text-xl font-extrabold text-blue-950">
                            Membaca Hari Ini, Sukses Esok Hari.
                        </h3>
                    </div>
                </div>
            </div>

        </div>
    </section>


    <!-- STATISTIK -->
    <section class="relative -mt-10 z-10">
        <div class="max-w-6xl mx-auto px-6">
            <div class="bg-white rounded-2xl shadow-xl shadow-blue-900/5 border border-blue-50 grid grid-cols-2 md:grid-cols-4 divide-x divide-blue-100">

                <div class="p-7 text-center">
                    <h3 class="text-3xl font-extrabold text-blue-700">500+</h3>
                    <p class="text-sm text-slate-500 mt-2">Koleksi Buku</p>
                </div>

                <div class="p-7 text-center">
                    <h3 class="text-3xl font-extrabold text-blue-700">100+</h3>
                    <p class="text-sm text-slate-500 mt-2">Anggota</p>
                </div>

                <div class="p-7 text-center">
                    <h3 class="text-3xl font-extrabold text-blue-700">50+</h3>
                    <p class="text-sm text-slate-500 mt-2">Peminjaman</p>
                </div>

                <div class="p-7 text-center">
                    <h3 class="text-3xl font-extrabold text-blue-700">10+</h3>
                    <p class="text-sm text-slate-500 mt-2">Kategori Buku</p>
                </div>

            </div>
        </div>
    </section>


    <!-- TENTANG -->
    <section id="tentang" class="py-24">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">

            <div class="relative">
                <img
                    src="https://images.unsplash.com/photo-1521587760476-6c12a4b040da?w=900"
                    alt="Ruang perpustakaan"
                    class="rounded-3xl shadow-xl w-full h-[400px] object-cover"
                >
                <div class="absolute -bottom-6 -right-5 bg-blue-700 text-white p-6 rounded-2xl shadow-xl">
                    <p class="text-3xl font-extrabold">PADANG</p>
                    <p class="text-sm font-semibold">KALUA</p>
                </div>
            </div>

            <div>
                <p class="text-blue-600 font-bold text-sm tracking-widest uppercase mb-3">
                    Tentang Kami
                </p>

                <h2 class="text-3xl md:text-4xl font-extrabold text-blue-950 leading-tight mb-6">
                    Membangun Budaya Membaca Melalui Teknologi.
                </h2>

                <p class="text-slate-600 leading-relaxed mb-5">
                    Sistem Informasi Perpustakaan Desa Padang Kalua
                    merupakan platform berbasis web yang dirancang
                    untuk membantu pengelolaan perpustakaan secara
                    lebih efektif, efisien, dan terkomputerisasi.
                </p>

                <p class="text-slate-600 leading-relaxed mb-8">
                    Dengan memanfaatkan teknologi Framework Laravel,
                    sistem ini memberikan kemudahan dalam pengelolaan
                    data buku, anggota, peminjaman, pengembalian,
                    serta pencarian koleksi buku.
                </p>

                <a href="#layanan"
                    class="inline-block text-blue-700 font-bold border-b-2 border-blue-700 pb-1 hover:text-blue-900">
                    Lihat Layanan Kami →
                </a>
            </div>

        </div>
    </section>


    <!-- LAYANAN -->
    <section id="layanan" class="py-24 bg-blue-50">

        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center max-w-2xl mx-auto mb-16">
                <p class="text-blue-600 font-bold text-sm tracking-widest uppercase mb-3">
                    Layanan Perpustakaan
                </p>

                <h2 class="text-3xl md:text-4xl font-extrabold text-blue-950 mb-5">
                    Kemudahan Dalam Satu Platform
                </h2>

                <p class="text-slate-600">
                    Berbagai layanan digital untuk mendukung kegiatan
                    perpustakaan Desa Padang Kalua.
                </p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7">

                <!-- CARD 1 -->
                <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl transition group">
                    <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center text-3xl mb-6 group-hover:bg-blue-700 transition">
                        📚
                    </div>
                    <h3 class="text-xl font-bold text-blue-950 mb-3">
                        Data Koleksi Buku
                    </h3>
                    <p class="text-slate-500 text-sm leading-relaxed">
                        Menampilkan informasi koleksi buku yang tersedia
                        di perpustakaan secara terstruktur.
                    </p>
                </div>

                <!-- CARD 2 -->
                <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl transition group">
                    <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center text-3xl mb-6 group-hover:bg-blue-700 transition">
                        🔍
                    </div>
                    <h3 class="text-xl font-bold text-blue-950 mb-3">
                        Pencarian Buku
                    </h3>
                    <p class="text-slate-500 text-sm leading-relaxed">
                        Memudahkan pengunjung mencari buku berdasarkan
                        judul, penulis, dan kategori.
                    </p>
                </div>

                <!-- CARD 3 -->
                <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl transition group">
                    <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center text-3xl mb-6 group-hover:bg-blue-700 transition">
                        📝
                    </div>
                    <h3 class="text-xl font-bold text-blue-950 mb-3">
                        Peminjaman Buku
                    </h3>
                    <p class="text-slate-500 text-sm leading-relaxed">
                        Mengelola transaksi peminjaman buku dengan
                        proses yang lebih mudah dan sistematis.
                    </p>
                </div>

                <!-- CARD 4 -->
                <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl transition group">
                    <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center text-3xl mb-6 group-hover:bg-blue-700 transition">
                        📋
                    </div>
                    <h3 class="text-xl font-bold text-blue-950 mb-3">
                        Pengembalian Buku
                    </h3>
                    <p class="text-slate-500 text-sm leading-relaxed">
                        Membantu pencatatan pengembalian buku dan
                        pemantauan status peminjaman.
                    </p>
                </div>

                <!-- CARD 5 -->
                <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl transition group">
                    <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center text-3xl mb-6 group-hover:bg-blue-700 transition">
                        👥
                    </div>
                    <h3 class="text-xl font-bold text-blue-950 mb-3">
                        Data Anggota
                    </h3>
                    <p class="text-slate-500 text-sm leading-relaxed">
                        Mengelola informasi anggota perpustakaan
                        secara terorganisir dan terintegrasi.
                    </p>
                </div>

                <!-- CARD 6 -->
                <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl transition group">
                    <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center text-3xl mb-6 group-hover:bg-blue-700 transition">
                        📊
                    </div>
                    <h3 class="text-xl font-bold text-blue-950 mb-3">
                        Laporan Perpustakaan
                    </h3>
                    <p class="text-slate-500 text-sm leading-relaxed">
                        Menyediakan laporan data buku, anggota,
                        peminjaman, dan pengembalian.
                    </p>
                </div>

            </div>
        </div>
    </section>


    <!-- KOLEKSI -->
    <section id="koleksi" class="py-24">

        <div class="max-w-7xl mx-auto px-6">

            <div class="flex flex-col md:flex-row justify-between md:items-end gap-5 mb-12">

                <div>
                    <p class="text-blue-600 font-bold text-sm tracking-widest uppercase mb-3">
                        Koleksi Perpustakaan
                    </p>

                    <h2 class="text-3xl md:text-4xl font-extrabold text-blue-950">
                        Temukan Buku Favoritmu
                    </h2>
                </div>

                <a href="{{ route('login') }}"
                    class="text-blue-700 font-bold hover:text-blue-900">
                    Lihat Semua Koleksi →
                </a>

            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">

                <div class="group">
                    <div class="bg-blue-50 rounded-2xl overflow-hidden mb-4">
                        <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=500"
                            class="w-full h-64 object-cover group-hover:scale-105 transition duration-500"
                            alt="Buku pengetahuan">
                    </div>
                    <h3 class="font-bold text-blue-950">Buku Pengetahuan</h3>
                    <p class="text-sm text-slate-500 mt-1">Kategori Umum</p>
                </div>

                <div class="group">
                    <div class="bg-blue-50 rounded-2xl overflow-hidden mb-4">
                        <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794?w=500"
                            class="w-full h-64 object-cover group-hover:scale-105 transition duration-500"
                            alt="Buku pendidikan">
                    </div>
                    <h3 class="font-bold text-blue-950">Buku Pendidikan</h3>
                    <p class="text-sm text-slate-500 mt-1">Kategori Pendidikan</p>
                </div>

                <div class="group">
                    <div class="bg-blue-50 rounded-2xl overflow-hidden mb-4">
                        <img src="https://images.unsplash.com/photo-1519682337058-a94d519337bc?w=500"
                            class="w-full h-64 object-cover group-hover:scale-105 transition duration-500"
                            alt="Buku cerita">
                    </div>
                    <h3 class="font-bold text-blue-950">Buku Cerita</h3>
                    <p class="text-sm text-slate-500 mt-1">Kategori Sastra</p>
                </div>

                <div class="group">
                    <div class="bg-blue-50 rounded-2xl overflow-hidden mb-4">
                        <img src="https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=500"
                            class="w-full h-64 object-cover group-hover:scale-105 transition duration-500"
                            alt="Buku referensi">
                    </div>
                    <h3 class="font-bold text-blue-950">Buku Referensi</h3>
                    <p class="text-sm text-slate-500 mt-1">Kategori Referensi</p>
                </div>

            </div>

        </div>
    </section>


    <!-- CTA -->
    <section class="pb-24">
        <div class="max-w-7xl mx-auto px-6">

            <div class="bg-gradient-to-r from-blue-800 to-blue-600 rounded-3xl p-10 md:p-16 text-center relative overflow-hidden">

                <div class="absolute -top-20 -right-20 w-72 h-72 rounded-full border-[40px] border-white/10"></div>

                <div class="relative z-10">
                    <p class="text-blue-200 font-bold text-sm uppercase tracking-widest mb-4">
                        Perpustakaan Desa Padang Kalua
                    </p>

                    <h2 class="text-3xl md:text-4xl font-extrabold text-white mb-6">
                        Mari Tingkatkan Minat Baca!
                    </h2>

                    <p class="text-blue-100 max-w-2xl mx-auto mb-9 leading-relaxed">
                        Jadikan membaca sebagai kebiasaan untuk menambah
                        pengetahuan dan membangun masa depan yang lebih baik.
                    </p>

                    <a href="{{ route('login') }}"
                        class="inline-block bg-white text-blue-800 px-8 py-4 rounded-xl font-extrabold hover:bg-blue-50 transition shadow-lg">
                        Mulai Sekarang →
                    </a>
                </div>

            </div>

        </div>
    </section>


    <!-- FOOTER -->
    <footer class="bg-blue-950 text-white pt-16 pb-8">

        <div class="max-w-7xl mx-auto px-6">

            <div class="grid md:grid-cols-3 gap-12 pb-12">

                <div>
                    <h3 class="text-xl font-extrabold mb-4">
                        PERPUSTAKAAN DESA
                    </h3>

                    <p class="text-blue-200 text-sm leading-relaxed">
                        Sistem Informasi Perpustakaan Desa Padang Kalua
                        berbasis web menggunakan Framework Laravel.
                    </p>
                </div>

                <div>
                    <h3 class="font-bold mb-5">Navigasi</h3>

                    <div class="flex flex-col gap-3 text-sm text-blue-200">
                        <a href="#beranda" class="hover:text-white">Beranda</a>
                        <a href="#tentang" class="hover:text-white">Tentang Kami</a>
                        <a href="#layanan" class="hover:text-white">Layanan</a>
                        <a href="#koleksi" class="hover:text-white">Koleksi Buku</a>
                    </div>
                </div>

                <div>
                    <h3 class="font-bold mb-5">Informasi</h3>

                    <p class="text-blue-200 text-sm leading-relaxed">
                        Perpustakaan Desa Padang Kalua
                    </p>
                    <p class="text-blue-200 text-sm mt-3">
                        Membangun budaya membaca melalui teknologi.
                    </p>
                </div>

            </div>

            <div class="border-t border-blue-800 pt-7 text-center">
                <p class="text-blue-300 text-xs">
                    © {{ date('Y') }} Sistem Informasi Perpustakaan
                    Desa Padang Kalua. All Rights Reserved.
                </p>
            </div>

        </div>
    </footer>

</body>
</html>
