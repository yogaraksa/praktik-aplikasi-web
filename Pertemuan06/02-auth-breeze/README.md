# 02 – Autentikasi dengan Laravel Breeze (stack Blade)

## Perintah (PowerShell, di folder repo, branch `feature/auth-role`)
```powershell
composer require laravel/breeze --dev
php artisan breeze:install blade      # dark mode: No · testing: PHPUnit
php artisan test                      # sengaja dijalankan: lihat dampak Breeze
git add .
git commit -m "feat: install laravel breeze authentication"
```

## Apa yang Breeze lakukan
Menambah: `routes/auth.php` (login, register, logout, reset password), controller `Auth/*`, `ProfileController`, view `auth/*`, `dashboard`, `profile/*`, komponen Tailwind, dan 23 tes otomatis.
**Menimpa:** `routes/web.php`, `resources/views/layouts/app.blade.php`, `package.json`, `vite.config.js`, `resources/css/app.css`, `resources/js/app.js`.

## Masalah yang ditemukan: Breeze di proyek yang sudah berjalan
Di salinan ujiku, setelah Breeze terpasang **40 dari 70 tes gagal** (404), padahal sebelum Breeze 47 tes lulus.

| Penyebab | Dampak | Perbaikan |
|---|---|---|
| `routes/web.php` ditimpa versi Breeze | Route `/calendar`, `/courses`, `/rooms`, `/overrides`, `/tasks` hilang → 404 | Menyusun ulang `routes/web.php` (lihat `04-middleware-route/web.php`), dengan `require __DIR__.'/auth.php';` tetap ada |
| `layouts/app.blade.php` ditimpa | Tampilan EduSync hilang | Mengembalikan layout EduSync dan menambah menu Masuk/Daftar/Keluar |
| Halaman login/register Breeze memakai Tailwind | Tampilan beda dengan EduSync | View `auth/login` dan `auth/register` diganti versi EduSync (rute dan nama field tetap dari Breeze) |

Pelajaran: **snapshot commit sebelum instal** (repo sudah bersih, jadi aman) dan **jalankan tes setelah instal** supaya kerusakan langsung terlihat.

## Hasil yang diharapkan
`/register` dan `/login` tampil, akun baru tersimpan di `users` dengan password ter-hash (bcrypt), dan setelah login pengguna diarahkan ke `/dashboard`.
