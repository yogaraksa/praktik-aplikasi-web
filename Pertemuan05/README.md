# Pertemuan 5 – Basis Data, Model, Migration, dan CRUD

**Proyek:** EduSync (jadwal dan tugas kuliah) · **Mata kuliah:** Praktik Aplikasi Web INF60295 · **Kelas:** TI-J 2024
**Pengerjaan:** individu — Muhammad Raihandhika Yogaraksa (24051130045)

Lingkungan uji: Laravel 13.29.0 · PHP 8.5.13 · SQLite (bawaan repo) · 26 Nov 2026. Pengujian hanya dilakukan di SQLite; uji di MySQL belum dilakukan.

## Ringkasan
Data statis Pertemuan 4 diganti basis data. Ada 4 tabel (`rooms`, `courses`, `schedule_overrides`, `tasks`) dengan relasi kunci asing, seeder, CRUD Ruang, Mata Kuliah, Kuliah Pengganti, dan Tugas, validasi (wajib, waktu, kapasitas, bentrok ruang), kalender yang dibaca dari database, dan 47 tes otomatis. Tampilan memakai design system Pertemuan 4 (`public/css/tokens.css`, `components.css`) dan komponen Blade (`x-field`, `x-badge`, `x-alert`, `x-task-item`).

## Pemetaan studi kasus
| Modul | EduSync |
|---|---|
| Room | Ruang kuliah (`rooms`, kapasitas) |
| Booking/Pengajuan | Kuliah pengganti/kelas ditiadakan (`schedule_overrides`) |
| Bentrok jadwal | Ruang yang sama pada tanggal dan jam yang tumpang tindih |
| Kapasitas | Kapasitas ruang vs jumlah mahasiswa kelas |

## Menjalankan
Kode aplikasi ada di root repo (Laravel). Dari folder repo:
```
composer install
copy .env.example .env      (Windows; macOS/Linux: cp)
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```
Buka `http://127.0.0.1:8000/calendar`. Menjalankan di MySQL (ubah `DB_CONNECTION=mysql`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` di `.env`) belum diuji. Tes: `php artisan test`.

## Halaman
| URL | Fungsi |
|---|---|
| `/calendar` | Kalender pekan dari database; navigasi pekan; centang tugas |
| `/rooms` | CRUD Ruang |
| `/courses` | CRUD Mata Kuliah (jadwal rutin) |
| `/overrides` | CRUD Kuliah Pengganti dan kelas ditiadakan |
| `/tasks` | CRUD Tugas |

## Isi pengumpulan
| Berkas | Isi |
|---|---|
| 01-data-model.md | ERD, struktur tabel, relasi, pemetaan dari Pertemuan 4 |
| 02-migration-model/ | Migration dan model, bukti `migrate:status` |
| 03-seeder.md | Seeder dan bukti data awal |
| 04-crud-room/ | CRUD Ruang dan Mata Kuliah: aturan, bukti, kode |
| 05-crud-booking/ | CRUD Kuliah Pengganti dan Tugas: aturan bentrok, bukti, kode |
| 06-test-checklist.md | Checklist uji dan bukti |
| 07-screenshots.pdf | Screenshot dan isi database |
| 08-refleksi-individu.md | Refleksi individu |

## Batas dan rencana
- Belum ada login dan peran PJ Kelas; semua pengunjung bisa mengelola data. Otorisasi direncanakan pada pertemuan berikutnya.
- Uji di MySQL belum dilakukan (item 15 checklist); seluruh uji memakai SQLite.
- Belum ada tampilan Bulan, notifikasi, dan sinkronisasi antar pengguna selain lewat database bersama.

## Kontribusi dan Git
| Nama | Bagian pekerjaan | Tautan commit |
|---|---|---|
| Muhammad Raihandhika Yogaraksa | Seluruh pekerjaan Pertemuan 5 | [9354f8f](https://github.com/yogaraksa/praktik-aplikasi-web/commit/9354f8f) (kode), [abe1d06](https://github.com/yogaraksa/praktik-aplikasi-web/commit/abe1d06) (dokumentasi) |

Branch: `feature/database-crud`.
