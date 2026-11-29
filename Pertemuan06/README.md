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
| `bukti/` | Tangkapan layar |
| `08-refleksi-individu.md` | Refleksi |

Kode lengkap ada di repositori (`app/`, `routes/`, `database/`, `resources/`, `tests/`); folder di atas berisi salinan berkas intinya.

## Cara menjalankan (komputer lain)
```powershell
git pull
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```
Akun uji (password `password`): `pj@edusync.test` (PJ Kelas), `mahasiswa@edusync.test`, `mahasiswa2@edusync.test`.
`.env` tidak ikut di-commit; password pada seeder hanya untuk latihan.

## Bukti commit
Branch `feature/auth-role` → digabung ke `main`:
- Instal Breeze: `deda467`
- Migration, model, seeder: `d3a1b10`
- Middleware dan route: `f3d5ba0`
- Policy, controller, view: `819fd17`
- Dokumentasi dan bukti: `c530802`

## Hasil
`php artisan test`: ___ tes lulus (lihat `06-test-checklist.md`).
