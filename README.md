# Laravel BKD

Tugas ujian kompetensi bagian Laravel, dikerjakan dengan Laravel 13.

## Isi tugas

- Migration tabel `users` dan `absensi`
- Layout utama `layouts/app.blade.php` dengan navbar (`@yield`, `@include`, `@stack`)
- Halaman daftar user di `/users` dengan badge role (admin merah, operator biru, user abu-abu)

## Kebutuhan

PHP 8.3 atau lebih baru, Composer, Node.js, dan MySQL.

## Cara menjalankan

```
composer install
copy .env.example .env
php artisan key:generate
```

Buat database `ukombkd` di MySQL, lalu buka file `.env` dan atur koneksinya:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ukombkd
DB_USERNAME=root
DB_PASSWORD=
```

Lanjutkan dengan:

```
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Buka http://127.0.0.1:8000/users untuk melihat daftar user.
