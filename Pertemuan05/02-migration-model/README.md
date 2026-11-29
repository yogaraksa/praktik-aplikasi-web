# 02 – Migration dan Model

Nama: Muhammad Raihandhika Yogaraksa · NIM: 24051130045 · Kelas: TI-J 2024

Lingkungan uji: Laravel 13.29.0 · PHP 8.5.13 · SQLite (bawaan repo) · 26 Nov 2026. Pengujian di MySQL dijalankan terpisah oleh mahasiswa (lihat `PANDUAN-LANGKAH.md`).

## Berkas
| Berkas | Fungsi |
|---|---|
| `2026_11_26_000001_create_rooms_table.php` | Tabel `rooms` (dibuat paling awal karena dirujuk FK) |
| `2026_11_26_000002_create_courses_table.php` | Tabel `courses`, FK `room_id` |
| `2026_11_26_000003_create_schedule_overrides_table.php` | Tabel `schedule_overrides`, FK `course_id`, `room_id`, unik (`course_id`,`original_date`) |
| `2026_11_26_000004_create_tasks_table.php` | Tabel `tasks`, FK `course_id` |
| `Room.php`, `Course.php`, `ScheduleOverride.php`, `Task.php` | Model: `$fillable`, `casts()`, relasi, mutator jam |

Setiap migration punya `down()` sehingga bisa di-rollback. Urutan nama berkas menjamin `rooms` dibuat sebelum tabel yang merujuknya.

## Bukti: migrasi dari nol dapat diulang
Perintah: `php artisan migrate:fresh --force` lalu `php artisan migrate:status`
```
Migration name .............................................. Batch / Status  
  0001_01_01_000000_create_users_table ............................... [1] Ran  
  0001_01_01_000001_create_cache_table ............................... [1] Ran  
  0001_01_01_000002_create_jobs_table ................................ [1] Ran  
  2026_11_26_000001_create_rooms_table ............................... [1] Ran  
  2026_11_26_000002_create_courses_table ............................. [1] Ran  
  2026_11_26_000003_create_schedule_overrides_table .................. [1] Ran  
  2026_11_26_000004_create_tasks_table ............................... [1] Ran
```
Relasi terbaca lewat Eloquent (`php artisan tinker`):
```
Room::count() = 8
Course::count() = 5
ScheduleOverride::count() = 1
Task::count() = 3
Relasi: Jaringan Komputer -> Lab 3
Setelah seed ulang: Room=8 Course=5 Override=1 Task=3
```
