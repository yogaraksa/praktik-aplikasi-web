# Pertemuan 6 – Autentikasi, Otorisasi, Role, Middleware, dan Policy

Praktik Aplikasi Web (INF60295) · Muhammad Raihandhika Yogaraksa · NIM 24051130045 · TI-J 2024 · pekerjaan individu
Proyek: **EduSync** (jadwal dan tugas kuliah) — melanjutkan Pertemuan 5.

## Ringkasan
EduSync kini punya akun. Tamu hanya melihat kalender, mata kuliah, dan ruang. Mahasiswa login, mengusulkan kuliah pengganti (status `pending`) dan mencatat tugas pribadi. **PJ Kelas** mengelola jadwal dan ruang serta menyetujui atau menolak usulan.

## Struktur
| Berkas | Isi |
|---|---|
| `01-matriks-akses.md` | Peran, matriks hak akses, perubahan struktur data |
| `02-auth-breeze/` | Instal Breeze dan masalah yang ditemukan (40 tes gagal setelah instal) |
| `03-role-migration-seeder/` | Migration, model `User`, seeder akun |
| `04-middleware-route/` | Middleware `role`, alias, `routes/web.php` |
| `05-policy-approval/` | Policy, controller, Gate, alur persetujuan, `AccessTest` |
| `06-test-checklist.md` | 14 skenario uji dan tes otomatis pendukungnya |
| `07-keputusan-dan-batasan.md` | Keputusan desain, perbaikan setelah review, dan batasan yang diketahui |
| `bukti/` | Tangkapan layar |
| `08-refleksi-individu.md` | Refleksi |

Kode lengkap ada di repositori (`app/`, `routes/`, `database/`, `resources/`, `tests/`); folder di atas berisi salinan berkas intinya.

## Cara menjalankan (komputer lain)
```powershell
git pull
composer install
npm install
npm run build
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```
Buka `http://127.0.0.1:8000` (server harus tetap berjalan; hentikan dengan `Ctrl+C`).
Akun uji (password `password`): `pj@edusync.test` (PJ Kelas), `mahasiswa@edusync.test`, `mahasiswa2@edusync.test`.
`.env` tidak ikut di-commit; password pada seeder hanya untuk latihan.

## Bukti commit
Branch `feature/auth-role` → digabung ke `main`:
- Instal Breeze: `deda467`
- Migration, model, seeder: `d3a1b10`
- Middleware dan route: `f3d5ba0`
- Policy, controller, view, tes: `819fd17`
- Dokumentasi dan bukti: `c530802`
- Perbaikan cek bentrok dan kalender (`app/Support`): `d69123a`

Perbaikan setelah review (kebocoran halaman ruang, bentrok jadwal rutin vs pengganti, penjaga PJ Kelas terakhir, terjemahan) ada pada commit berpesan `fix: tutup kebocoran /rooms ...`; rinciannya di `07-keputusan-dan-batasan.md`.

## Hasil
`php artisan test`: **103 tes lulus** (90 tes sebelum review + 13 tes perbaikan di `tests/Feature/HardeningTest.php`). Rinciannya di `06-test-checklist.md`.
