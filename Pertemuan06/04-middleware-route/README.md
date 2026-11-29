# 04 – Middleware role dan proteksi route

```powershell
php artisan make:middleware EnsureUserHasRole
```
- `EnsureUserHasRole::handle()` mengembalikan **403** bila pengguna belum login atau perannya tidak ada di daftar.
- Alias `role` didaftarkan di `bootstrap/app.php` (Laravel 11+ tidak memakai `Kernel.php`).
- `routes/web.php` disusun tiga grup. **Urutan penting:**

| Grup | Isi | Penjaga |
|---|---|---|
| 1. Khusus PJ Kelas | `courses`/`rooms` selain index & show, approve, reject | `auth` + `role:pj_kelas` |
| 2. Publik | `courses` dan `rooms` index & show, `/calendar` | – |
| 3. Wajib login | dashboard, `overrides`, `tasks`, profil | `auth` (hak per baris dijaga Policy) |

Grup 1 harus di atas grup 2. Kalau terbalik, `/courses/create` dianggap `courses/{course}` dengan id `create` → 404.

## Mengecek
```powershell
php artisan route:list --except-vendor
```

## Hasil
Tamu ke `/dashboard` → 302 `/login`. Mahasiswa ke `/courses/create` → **403**. PJ Kelas → 200.

## Middleware vs Policy
| | Middleware `role` | Policy |
|---|---|---|
| Pertanyaan | Anda boleh **masuk area** ini? | Anda boleh mengubah **data ini**? |
| Contoh | Mahasiswa ke `/courses/create` | Mahasiswa ke `/overrides/5/edit` milik orang lain |
| Dasar | Peran pengguna | Pengguna + baris data (pemilik, status) |
| Dipasang di | Route | Controller (`Gate::authorize`) dan Blade (`@can`) |
