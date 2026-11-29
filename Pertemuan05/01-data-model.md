# 01 – Model Data EduSync (Pertemuan 5)

Nama: Muhammad Raihandhika Yogaraksa · NIM: 24051130045 · Kelas: TI-J 2024

Lingkungan uji: Laravel 13.29.0 · PHP 8.5.13 · SQLite (bawaan repo) · 26 Nov 2026. Pengujian di MySQL dijalankan terpisah oleh mahasiswa (lihat `PANDUAN-LANGKAH.md`).

## Pemetaan studi kasus modul ke EduSync
Modul memakai contoh peminjaman ruang. EduSync memakai pola yang sama pada domain jadwal kuliah:

| Modul (Pertemuan 5) | EduSync | Tabel |
|---|---|---|
| Room (ruang, kapasitas) | Ruang kuliah | `rooms` |
| (data master pendukung) | Mata kuliah / jadwal rutin | `courses` |
| Booking (pengajuan, bentrok jadwal) | Kuliah pengganti / kelas ditiadakan | `schedule_overrides` |
| (fitur tambahan EduSync) | Tugas dengan tenggat | `tasks` |

## Diagram relasi (ERD)
```mermaid
erDiagram
    rooms ||--o{ courses : "dipakai jadwal rutin"
    rooms ||--o{ schedule_overrides : "ruang pengganti"
    courses ||--o{ schedule_overrides : "digantikan"
    courses ||--o{ tasks : "memiliki"
```
```
rooms 1 ──< courses 1 ──< schedule_overrides >── 1 rooms
                     └──< tasks
```

## Struktur tabel
**rooms** — data master ruang

| Kolom | Tipe | Kunci/aturan | Asal pada UI |
|---|---|---|---|
| id | bigint | PK | – |
| name | varchar(50) | unik | field "Nama ruang" |
| capacity | smallint unsigned | 1–500 | field "Kapasitas" |
| is_available | boolean | default true | centang "Ruang tersedia" |

**courses** — jadwal rutin mingguan (dulu array `reg` di `store.js`, Pertemuan 4)

| Kolom | Tipe | Kunci/aturan | Asal pada UI |
|---|---|---|---|
| id | bigint | PK | – |
| name | varchar(100) | wajib | "Nama mata kuliah" |
| weekday | tinyint unsigned | 1 (Senin) – 6 (Sabtu) | "Hari" |
| start_time, end_time | time | selesai > mulai | "Jam mulai/selesai" |
| room_id | bigint | **FK → rooms.id**, restrict on delete | "Ruang" |
| student_count | smallint unsigned | harus ≤ kapasitas ruang | "Jumlah mahasiswa" |
| is_active | boolean | default true | "Mata kuliah aktif" |

**schedule_overrides** — kuliah pengganti atau pembatalan (dulu array `ov`)

| Kolom | Tipe | Kunci/aturan | Asal pada UI |
|---|---|---|---|
| id | bigint | PK | – |
| course_id | bigint | **FK → courses.id**, cascade on delete | "Mata kuliah" |
| type | varchar(20) | `rescheduled` / `cancelled` | "Jenis" |
| original_date | date | hari = hari kuliah rutin; **unik bersama course_id** | "Tanggal semula" |
| new_date | date, null | wajib bila `rescheduled`, ≥ hari ini | "Tanggal baru" |
| start_time, end_time | time, null | wajib bila `rescheduled` | "Jam mulai/selesai" |
| room_id | bigint, null | **FK → rooms.id**, restrict on delete | "Ruang baru" |
| reason | text | wajib | "Alasan" |

**tasks** — tugas (dulu array `tasks`)

| Kolom | Tipe | Kunci/aturan | Asal pada UI |
|---|---|---|---|
| id | bigint | PK | – |
| course_id | bigint | **FK → courses.id**, cascade on delete | "Mata kuliah" |
| title | varchar(150) | wajib | "Judul tugas" |
| due_date, due_time | date, time | wajib | "Tenggat" |
| note | text, null | – | "Catatan" (di Pertemuan 4 kolom ini tidak tersimpan; sekarang tersimpan) |
| is_done | boolean | default false | centang selesai |

## Relasi Eloquent
- `Room hasMany Course` dan `hasMany ScheduleOverride`; `Course belongsTo Room`; `ScheduleOverride belongsTo Room` dan `belongsTo Course`.
- `Course hasMany ScheduleOverride` dan `hasMany Task`; `Task belongsTo Course`.
- Daftar kuliah pengganti menampilkan nama mata kuliah dan ruang lewat relasi (`with(['course', 'room'])`), bukan ID mentah.

## Perubahan dari data statis Pertemuan 4
1. Ruang menjadi entitas sendiri (sebelumnya teks bebas), sehingga bisa divalidasi kapasitas dan ketersediaannya.
2. `schedule_overrides` memakai `original_date` (tanggal jadwal rutin yang digantikan) dan `new_date`. Pada versi statis, tanggal semula hanya tersirat dari hari mata kuliah.
3. Tipe `cancelled` menutup kriteria "kelas ditiadakan" (US-02) yang belum ada pada Pertemuan 4.
4. Peran Korti dan kode kelas belum dimodelkan; autentikasi dan otorisasi direncanakan pada pertemuan berikutnya.

## Aturan integritas
- Hapus `courses` otomatis menghapus pengganti dan tugasnya (cascade).
- Hapus `rooms` ditolak bila masih dipakai (restrict), dengan pesan di aplikasi.
- Unik (`course_id`, `original_date`): satu pertemuan hanya boleh punya satu pengganti atau pembatalan.
- Semua jam disimpan `HH:MM:SS` lewat mutator model agar perbandingan konsisten di MySQL maupun SQLite.
