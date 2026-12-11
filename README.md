# 📚 Sistem Informasi Perpustakaan Desa Padang Kalua

**Rancang Bangun Sistem Informasi Perpustakaan Desa Padang Kalua Berbasis Web Menggunakan Framework Laravel**

## 📖 Deskripsi Project

Sistem Informasi Perpustakaan Desa Padang Kalua merupakan aplikasi berbasis web yang dikembangkan untuk membantu proses pengelolaan perpustakaan secara digital, terstruktur, dan efisien.

Proyek ini dibuat sebagai bagian dari penelitian skripsi dengan tujuan untuk meningkatkan kualitas pelayanan perpustakaan serta mempermudah pengelolaan data administrasi perpustakaan.

Sistem ini dibangun menggunakan **Framework Laravel** sebagai backend, **Tailwind CSS** untuk desain antarmuka, dan **MySQL** sebagai sistem manajemen basis data.

## 🎯 Tujuan Pengembangan

- Mempermudah pengelolaan data buku perpustakaan.
- Mempermudah pengelolaan data anggota perpustakaan.
- Membantu proses pencatatan peminjaman dan pengembalian buku.
- Mempermudah pencarian informasi koleksi buku.
- Mengurangi kesalahan pencatatan administrasi secara manual.
- Menyediakan informasi perpustakaan yang dapat diakses melalui website.

## ✨ Fitur Sistem

Fitur yang direncanakan dalam pengembangan aplikasi meliputi:

### 1. Halaman Pengunjung
- Landing page modern dan responsif.
- Informasi profil perpustakaan.
- Informasi layanan perpustakaan.
- Katalog koleksi buku.
- Pencarian buku.

### 2. Dashboard Admin
- Dashboard informasi perpustakaan.
- Pengelolaan data buku.
- Pengelolaan kategori buku.
- Pengelolaan data anggota.
- Pengelolaan peminjaman buku.
- Pengelolaan pengembalian buku.
- Pengelolaan laporan perpustakaan.

### 3. Sistem Autentikasi
- Login admin.
- Logout.
- Registrasi (jika diperlukan).
- Pengamanan halaman berdasarkan autentikasi pengguna.

## 🛠️ Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| PHP | Bahasa pemrograman |
| Laravel | Backend framework |
| MySQL | Database |
| Tailwind CSS | Styling antarmuka |
| HTML5 | Struktur halaman |
| JavaScript | Interaksi frontend |
| Laravel Breeze | Starter kit autentikasi |
| Vite | Frontend build tool |
| Composer | Dependency manager PHP |
| NPM | Dependency manager JavaScript |

## 📋 Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat telah memiliki:

- PHP sesuai persyaratan versi Laravel yang digunakan.
- Composer.
- Node.js dan NPM.
- MySQL atau MariaDB.
- Web browser.
- Git (opsional).

## 🚀 Instalasi dan Konfigurasi

Ikuti langkah-langkah berikut untuk menjalankan project di lingkungan lokal.

### 1. Clone Repository

```bash
git clone https://github.com/username/nama-repository.git
```

### 2. Masuk ke Folder Project

```bash
cd nama-repository
```

### 3. Install Dependency Laravel

```bash
composer install
```

### 4. Buat File Environment

```bash
cp .env.example .env
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Konfigurasi Database

Buka file `.env`, kemudian sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpus
DB_USERNAME=root
DB_PASSWORD=
```

Buat database dengan nama `perpus` melalui phpMyAdmin atau MySQL.

### 7. Jalankan Migrasi Database

```bash
php artisan migrate
```

### 8. Install Dependency Frontend

```bash
npm install
```

### 9. Jalankan Frontend

```bash
npm run dev
```

### 10. Jalankan Laravel

Buka terminal baru, kemudian jalankan:

```bash
php artisan serve
```

### 11. Akses Aplikasi

Buka browser dan akses alamat berikut:

```text
http://127.0.0.1:8000
```

## 📁 Struktur Folder Project

```text
perpustakaan-padang-kalua/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
│
├── database/
│   ├── migrations/
│   └── seeders/
│
├── public/
│
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── auth/
│       ├── layouts/
│       └── welcome.blade.php
│
├── routes/
│   ├── web.php
│   └── auth.php
│
├── storage/
│
├── .env.example
├── composer.json
├── package.json
└── README.md
```

## 🎨 Desain Antarmuka

Website menggunakan konsep desain modern dengan dominasi warna biru dan putih.

Karakteristik desain:
- Tampilan modern dan minimalis.
- Responsive untuk desktop, tablet, dan smartphone.
- Navigasi sederhana dan mudah digunakan.
- Komponen antarmuka menggunakan Tailwind CSS.
- Desain berfokus pada kemudahan akses informasi perpustakaan.

## 🔐 Keamanan Sistem

Aspek keamanan yang dapat diterapkan dalam sistem meliputi:

- Autentikasi pengguna menggunakan Laravel Breeze.
- Validasi input pada setiap formulir.
- Proteksi CSRF.
- Penggunaan middleware untuk membatasi akses halaman.
- Pengelolaan password menggunakan hashing Laravel.

## 👨‍💻 Pengembang


**Nama Pengembang:** [Rahma]

**Program Studi:** [Rekayasa Perangkat Lunak]

**Universitas:** [Universitas Muhammadiyah Palopo]


**Sistem Informasi Perpustakaan Desa Padang Kalua**

*Membangun Budaya Membaca Melalui Teknologi.*