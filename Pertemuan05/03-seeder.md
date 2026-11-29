# 03 – Seeder

Nama: Muhammad Raihandhika Yogaraksa · NIM: 24051130045 · Kelas: TI-J 2024

Lingkungan uji: Laravel 13.29.0 · PHP 8.5.13 · SQLite (bawaan repo) · 26 Nov 2026. Pengujian di MySQL dijalankan terpisah oleh mahasiswa (lihat `PANDUAN-LANGKAH.md`).

Perintah: `php artisan migrate:fresh --seed` (atau `php artisan db:seed` setelah migrasi).
`DatabaseSeeder` memanggil `RoomSeeder` → `CourseSeeder` → `ScheduleOverrideSeeder` → `TaskSeeder` (urutan mengikuti kunci asing). Seeder memakai `updateOrCreate`, sehingga dapat dijalankan berulang tanpa data ganda.

| Seeder | Isi |
|---|---|
| RoomSeeder | 8 ruang: R.105, R.204, R.210, R.301 (kapasitas 40), Lab 2, Lab 3 (36), **Lab 4 (24, sengaja kecil untuk uji validasi kapasitas)**, Aula Mini (80, **tidak tersedia**) |
| CourseSeeder | 5 mata kuliah rutin Senin–Jumat (data sama dengan versi statis Pertemuan 4), masing-masing 32 mahasiswa |
| ScheduleOverrideSeeder | 1 kuliah pengganti: Jaringan Komputer, Rabu pekan berjalan, 13:00–14:40 di Lab 3 |
| TaskSeeder | 3 tugas pada pekan berjalan (satu sudah selesai) |

Tanggal pada seeder dihitung dari pekan berjalan (`now()->startOfWeek()`), sehingga kalender selalu menampilkan data contoh yang relevan.

## Bukti
Output `php artisan db:seed`:
```
INFO  Seeding database.  
  Database\Seeders\RoomSeeder ........................................ RUNNING  
  Database\Seeders\RoomSeeder ..................................... 20 ms DONE  
  Database\Seeders\CourseSeeder ...................................... RUNNING  
  Database\Seeders\CourseSeeder .................................... 7 ms DONE  
  Database\Seeders\ScheduleOverrideSeeder ............................ RUNNING  
  Database\Seeders\ScheduleOverrideSeeder .......................... 3 ms DONE  
  Database\Seeders\TaskSeeder ........................................ RUNNING  
  Database\Seeders\TaskSeeder ...................................... 4 ms DONE
```
Jumlah data setelah seed, lalu setelah seed dijalankan ulang (tidak bertambah):
```
Room::count() = 8
Course::count() = 5
ScheduleOverride::count() = 1
Task::count() = 3
Relasi: Jaringan Komputer -> Lab 3
Setelah seed ulang: Room=8 Course=5 Override=1 Task=3
```
Isi tabel setelah seed:
```
-- rooms
(1, 'R.105', 40, 1)
(2, 'R.204', 40, 1)
(3, 'R.210', 40, 1)
(4, 'R.301', 40, 1)
(5, 'Lab 2', 36, 1)
(6, 'Lab 3', 36, 1)
(7, 'Lab 4', 24, 1)
(8, 'Aula Mini', 80, 0)
-- courses
(1, 'Praktik Aplikasi Web', 1, '07:00:00', '09:30:00', 5, 32)
(2, 'Komputasi Awan', 2, '13:00:00', '14:40:00', 1, 32)
(3, 'Jaringan Komputer', 3, '09:40:00', '11:20:00', 2, 32)
(4, 'Keamanan Siber', 4, '10:00:00', '11:40:00', 4, 32)
(5, 'Probabilitas dan Statistika', 5, '08:00:00', '09:40:00', 3, 32)
-- schedule_overrides
(1, 3, 'rescheduled', '2026-11-25 00:00:00', '2026-11-25 00:00:00', '13:00:00', '14:40:00', 6)
-- tasks
(1, 2, 'Kuis Awan', '2026-11-24 00:00:00', '10:00:00', 1)
(2, 4, 'Ringkasan Jurnal', '2026-11-26 00:00:00', '12:00:00', 0)
(3, 1, 'Laporan Praktikum Web', '2026-11-27 00:00:00', '23:59:00', 0)
```
