NAMA : M. David Almadani
NPM  : 2410010487
KELAS: 5C REG BJB PAGI

# Minisoccer

Aplikasi pemesanan lapangan minisoccer dan futsal, lengkap dengan pembayaran, tim, dan turnamen. Dibuat dengan Laravel 13 dan AdminLTE 4 untuk mata kuliah PBO 2.

![Dashboard admin](docs/screenshots/p09-01-dashboard.png)

## Fitur

| Pelanggan | Admin |
|---|---|
| Melihat jadwal lapangan dan memesan jam kosong | Mengelola venue, lapangan, fasilitas, dan booking |
| Mengirim bukti pembayaran | Memeriksa pembayaran |
| Mengelola tim dan pemain sendiri | Mengelola semua tim, pemain, dan pengguna |
| Mendaftarkan tim ke turnamen | Membuat jadwal pertandingan dan mengisi skor |
| Melihat klasemen | Melihat grafik dan mencetak laporan PDF |

## Cara Menjalankan

Kebutuhan: PHP 8.4.1 atau lebih baru, dan Composer.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Buka http://localhost:8000. Database bawaannya SQLite. Untuk MySQL, ubah bagian `DB_` di file `.env` sebelum menjalankan migrasi.

## Akun Contoh

Hanya untuk dicoba di komputer sendiri.

| Level | Email | Password |
|---|---|---|
| Admin | `admin@minisoccer.test` | `password` |
| Pelanggan | `pelanggan@minisoccer.test` | `password` |

## Tes

```bash
php artisan test
```

## Dokumentasi

- [ERD](docs/database/erd.md)
- [Laporan setiap tahap](docs/progress)
