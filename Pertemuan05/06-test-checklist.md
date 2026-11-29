# 06 – Checklist Uji

Nama: Muhammad Raihandhika Yogaraksa · NIM: 24051130045 · Kelas: TI-J 2024

Lingkungan uji: Laravel 13.29.0 · PHP 8.5.13 · SQLite (bawaan repo) · 26 Nov 2026. Pengujian di MySQL dijalankan terpisah oleh mahasiswa (lihat `PANDUAN-LANGKAH.md`).

## Hasil uji otomatis
`php artisan test` → **47 tes lulus** (170 pengecekan). Rincian per berkas: CalendarTest 8, CourseCrudTest 11, ExampleTest 1, RoomCrudTest 5, ScheduleOverrideTest 15, TaskTest 6, Unit\ExampleTest 1 (bawaan Laravel).

## Checklist skenario
| No. | Skenario | Hasil yang diharapkan | Status | Bukti |
|---|---|---|---|---|
| 1 | Migrasi dari nol (`migrate:fresh`) | 4 tabel EduSync terbentuk, status Ran | Sudah | `migrate-status` pada `02-migration-model/README.md` |
| 2 | Seeder dapat diulang | data awal ada; seed ulang tidak menambah data | Sudah | `03-seeder.md` |
| 3 | Daftar ruang/mata kuliah dari database | tabel menampilkan data DB, bukan array statis | Sudah | Tes `test_read_index_*`; screenshot 02, 08 |
| 4 | Detail berdasarkan ID | data sesuai ID; ID tak ada → 404 | Sudah | Tes `test_show_*`; screenshot 09 |
| 5 | Tambah data valid (ruang, mata kuliah, pengganti, tugas) | record terbentuk di DB | Sudah | Tes create; screenshot 04, 12, 16, 23 |
| 6 | Field wajib kosong | validasi menolak, pesan jelas | Sudah | Tes `test_required_*`; screenshot 03, 10, 22 |
| 7 | Kapasitas ruang < jumlah mahasiswa | validasi menolak | Sudah | Tes kapasitas; screenshot 11, 19 |
| 8 | Jadwal bentrok (kasus A–G) | ditolak bila tumpang tindih, diterima bila bersambung | Sudah | `05-crud-booking/README.md`; screenshot 15, 17, 18 |
| 9 | Edit data | perubahan tersimpan | Sudah | Tes `test_update_*`; screenshot 05, 13 |
| 10 | Hapus data | data terhapus; ruang yang dipakai tidak boleh dihapus | Sudah | Tes `test_delete_*`; screenshot 06, 07, 14 |
| 11 | Relasi terbaca | nama mata kuliah dan ruang tampil lewat relasi | Sudah | screenshot 20, 21; tinker |
| 12 | Kalender memakai data DB | pengganti menimpa slot hanya pada tanggalnya | Sudah | `CalendarTest`; screenshot 20 |
| 13 | Responsif mobile 390 px | tabel dan form tidak meluber | Sudah | 9 halaman diuji di 390 dan 1280 px |
| 14 | Error console browser | tidak ada | Sudah | 0 error pada alur desktop dan mobile |
| 15 | Dijalankan di MySQL | migrasi, seed, dan CRUD berjalan | Belum | diisi mahasiswa setelah uji di MySQL |

## Catatan
- Pengujian di sandbox memakai SQLite (basis data bawaan repo). Kode memakai fitur standar Eloquent dan Schema Builder, namun uji di MySQL belum dilakukan oleh pengembang; item 15 harus diisi mahasiswa.
- Perbandingan jam diseragamkan ke format `HH:MM:SS` (mutator model). Temuan saat uji: tanpa normalisasi, SQLite membandingkan `14:40:00` dengan `14:40` sebagai teks dan menganggap slot yang bersambung sebagai bentrok.
- Otorisasi peran (Korti) belum ada; setiap pengunjung dapat mengelola jadwal. Ini sesuai cakupan Pertemuan 5 dan dijadwalkan pada pertemuan berikutnya.
