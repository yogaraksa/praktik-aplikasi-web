# 04 – CRUD Ruang (dan Mata Kuliah)

Nama: Muhammad Raihandhika Yogaraksa · NIM: 24051130045 · Kelas: TI-J 2024

Lingkungan uji: Laravel 13.29.0 · PHP 8.5.13 · SQLite (bawaan repo) · 26 Nov 2026. Pengujian di MySQL dijalankan terpisah oleh mahasiswa (lihat `PANDUAN-LANGKAH.md`).

CRUD **Ruang** adalah padanan langsung "CRUD Room" pada modul. CRUD **Mata Kuliah** dibuat karena memuat relasi ke ruang.

## Route (`php artisan route:list`)
```
ANY             / .................. Illuminate\Routing › RedirectController
  GET|HEAD        awal ..................................... routes/web.php:12
  GET|HEAD        calendar ............... calendar › CalendarController@index
  GET|HEAD        courses ............. courses.index › CourseController@index
  POST            courses ............. courses.store › CourseController@store
  GET|HEAD        courses/create .... courses.create › CourseController@create
  GET|HEAD        courses/{course} ...... courses.show › CourseController@show
  PUT|PATCH       courses/{course} .. courses.update › CourseController@update
  DELETE          courses/{course} courses.destroy › CourseController@destroy
  GET|HEAD        courses/{course}/edit . courses.edit › CourseController@edit
  GET|HEAD        overrides overrides.index › ScheduleOverrideController@index
  POST            overrides overrides.store › ScheduleOverrideController@store
  GET|HEAD        overrides/create overrides.create › ScheduleOverrideControl…
  PUT|PATCH       overrides/{override} overrides.update › ScheduleOverrideCon…
  DELETE          overrides/{override} overrides.destroy › ScheduleOverrideCo…
  GET|HEAD        overrides/{override}/edit overrides.edit › ScheduleOverride…
  GET|HEAD        rooms ................... rooms.index › RoomController@index
  POST            rooms ................... rooms.store › RoomController@store
  GET|HEAD        rooms/create .......... rooms.create › RoomController@create
  GET|HEAD        rooms/{room} .............. rooms.show › RoomController@show
  PUT|PATCH       rooms/{room} .......... rooms.update › RoomController@update
  DELETE          rooms/{room} ........ rooms.destroy › RoomController@destroy
  GET|HEAD        rooms/{room}/edit ......... rooms.edit › RoomController@edit
  GET|HEAD        tasks ................... tasks.index › TaskController@index
  POST            tasks ................... tasks.store › TaskController@store
  GET|HEAD        tasks/create .......... tasks.create › TaskController@create
  PUT|PATCH       tasks/{task} .......... tasks.update › TaskController@update
  DELETE          tasks/{task} ........ tasks.destroy › TaskController@destroy
  GET|HEAD        tasks/{task}/edit ......... tasks.edit › TaskController@edit
  PATCH           tasks/{task}/toggle ... tasks.toggle › TaskController@toggle
                                                           Showing [30] routes
```

## Aturan validasi dan bisnis
| Entitas | Aturan | Pesan ke pengguna |
|---|---|---|
| Ruang | nama wajib dan unik; kapasitas wajib, bilangan bulat 1–500 | "Nama ruang sudah dipakai." / "Kapasitas harus antara 1 dan 500." |
| Ruang | tidak boleh dihapus bila masih dipakai jadwal atau pengganti | "Ruang R.105 masih dipakai … tidak bisa dihapus." |
| Mata kuliah | nama, hari (1–6), jam, ruang, jumlah mahasiswa wajib; jam selesai > jam mulai | pesan per field |
| Mata kuliah | **kapasitas**: kapasitas ruang ≥ jumlah mahasiswa | "Kapasitas Lab 4 (24) kurang dari jumlah mahasiswa (32)." |
| Mata kuliah | ruang harus tersedia | "Ruang … sedang tidak tersedia." |
| Mata kuliah | **bentrok**: ruang sama, hari sama, jam tumpang tindih dengan jadwal rutin lain ditolak | "Ruang Lab 2 bentrok dengan Praktik Aplikasi Web (Senin 07:00–09:30)." |

Validasi memakai `FormRequest` (`RoomRequest`, `CourseRequest`); aturan bisnis ada pada metode `after()` dan `App\Support\Conflicts`.

## Bukti uji di browser (hasil nyata)
| Operasi | Hasil |
|---|---|
| Read: daftar ruang | 8 baris, dari database |
| Read: detail mata kuliah (ID 3) | judul "Jaringan Komputer" |
| Create ruang kosong | 2 pesan error tampil |
| Create ruang valid | "Ruang berhasil ditambahkan." |
| Update kapasitas Lab 5 → 40 | DB: [[40]] |
| Delete ruang Lab 5 | baris di DB tersisa: [[0]] |
| Delete ruang yang dipakai (R.105) | "Ruang R.105 masih dipakai jadwal atau kuliah pengganti, jadi tidak bisa dihapus." |
| Create mata kuliah di ruang terlalu kecil | "Kapasitas Lab 4 (24) kurang dari jumlah mahasiswa (32)." |
| Create mata kuliah valid → update ruang → delete | berhasil; ruang akhir sebelum dihapus: [['R.210']] |
| Bentrok ruang antar jadwal rutin | "Ruang Lab 2 bentrok dengan Praktik Aplikasi Web (Senin 07:00–09:30)." |

Database sebelum dan sesudah operasi dicatat pada `07-screenshots.pdf` (halaman "Isi database").

## Tes otomatis
`RoomCrudTest` (5 tes) dan `CourseCrudTest` (11 tes) berjalan dengan `php artisan test`. Kode ada di folder `kode/`.
