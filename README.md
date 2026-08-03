<div align="center">

# Pustaka — Digital Library System

Sistem manajemen perpustakaan digital. Autentikasi berbasis peran, manajemen buku, dan alur peminjaman end-to-end.

![Laravel](https://img.shields.io/badge/Laravel-0E1B2B?style=flat-square&logo=laravel&logoColor=4FC3F7)
![Breeze](https://img.shields.io/badge/Breeze-0E1B2B?style=flat-square&logo=laravel&logoColor=4FC3F7)
![MySQL](https://img.shields.io/badge/MySQL-0E1B2B?style=flat-square&logo=mysql&logoColor=4FC3F7)
![Bootstrap](https://img.shields.io/badge/Bootstrap_5-0E1B2B?style=flat-square&logo=bootstrap&logoColor=4FC3F7)

</div>

<br>

## Fitur

- Autentikasi berbasis peran — akun admin dan user punya akses dan tampilan yang berbeda, dibangun di atas Laravel Breeze
- Manajemen buku — tambah, ubah, hapus data buku lengkap dengan upload gambar sampul
- Alur peminjaman lengkap — pinjam, lacak status, sampai pengembalian
- Dashboard ringkas — total pinjaman, buku yang sedang dipinjam, dan riwayat pengembalian dalam satu tampilan
- Pencarian buku dan riwayat peminjaman pribadi untuk tiap user

## Tumpukan teknologi

| Bagian | Teknologi |
|---|---|
| Framework | Laravel |
| Autentikasi | Laravel Breeze |
| Database | MySQL |
| UI | Bootstrap 5 |

## Menjalankan secara lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Atur koneksi database di `.env`, lalu:

```bash
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Buka `http://localhost:8000`.

## Struktur singkat

Mengikuti struktur standar Laravel — logika utama ada di:

```
app/
├── Http/Controllers/    # controller buku, peminjaman, dan dashboard
└── Models/               # model Book, Loan/Peminjaman, User
database/
└── migrations/           # skema tabel buku, peminjaman, dan role user
resources/views/          # tampilan Blade (dashboard, katalog, peminjaman)
routes/web.php            # definisi rute, dipisah per middleware role
```

Sesuaikan nama folder/berkas di atas kalau strukturmu berbeda.

## Peran pengguna

| Peran | Akses |
|---|---|
| Admin | Kelola data buku, pantau seluruh peminjaman |
| User | Cari buku, ajukan peminjaman, lihat riwayat sendiri |

## Sebelum publish ulang

- Pastikan `.env.example` sudah mencantumkan variabel yang benar-benar dipakai, tanpa kredensial asli.
- Tambahkan seeder demo (buku contoh, akun admin/user contoh) supaya reviewer bisa langsung coba tanpa isi data manual.
- Cek ulang validasi upload gambar sampul buku (tipe file, ukuran maksimum) sebelum deploy publik.

## Lisensi

MIT
