# 05 – CRUD Kuliah Pengganti (Booking) dan Tugas

Nama: Muhammad Raihandhika Yogaraksa · NIM: 24051130045 · Kelas: TI-J 2024

Lingkungan uji: Laravel 13.29.0 · PHP 8.5.13 · SQLite (bawaan repo) · 26 Nov 2026. Pengujian di MySQL dijalankan terpisah oleh mahasiswa (lihat `PANDUAN-LANGKAH.md`).

**Kuliah pengganti** adalah padanan "Booking/Pengajuan": ia merujuk mata kuliah dan ruang, dan memiliki aturan waktu serta bentrok. **Tugas** dibuat sebagai fitur inti EduSync lain.

## Aturan validasi dan bisnis (Kuliah Pengganti)
| Aturan | Keterangan |
|---|---|
| Field wajib | mata kuliah, jenis, tanggal semula, alasan; untuk `rescheduled` juga tanggal baru, jam, ruang |
| Waktu | jam selesai > jam mulai; tanggal semula dan baru tidak boleh sudah lewat |
| Tanggal semula | harus jatuh pada hari kuliah rutin mata kuliah itu |
| Unik | satu pengganti/pembatalan per mata kuliah per tanggal semula |
| Kapasitas | kapasitas ruang baru ≥ jumlah mahasiswa kelas |
| Ketersediaan | ruang tidak boleh berstatus tidak tersedia |
| **Bentrok** | ruang yang sama pada tanggal baru yang sama dengan jam tumpang tindih terhadap (a) pengganti lain, atau (b) jadwal rutin lain yang slotnya tidak sedang digantikan |
| Pembatalan | jenis `cancelled` hanya butuh tanggal semula dan alasan; kolom jadwal baru dikosongkan otomatis |

Dua slot dianggap bentrok bila `mulai_baru < selesai_lama` dan `selesai_baru > mulai_lama`, sehingga slot yang bersambung (selesai = mulai) tidak bentrok.

## Skenario bentrok (pola A–D dari modul)
Data awal: pengganti Jaringan Komputer, tanggal baru yang sama, **Lab 3, 13:00–14:40**.
| Kasus | Jadwal baru (Lab 3) | Harapan | Tes otomatis | Browser |
|---|---|---|---|---|
| A | 14:40–16:00 (bersambung) | diterima | `test_case_a_adjacent_time_same_room_is_accepted` | diterima |
| B | 14:00–15:30 (tumpang tindih) | ditolak | `test_case_b_overlapping_time_same_room_is_rejected` | "Ruang Lab 3 bentrok dengan kuliah pengganti Jaringan Komputer (13:00–14:40)." |
| C | 12:00–13:00 (bersambung sebelum) | diterima | `test_case_c_earlier_adjacent_time_is_accepted` | – |
| D | 14:00–15:30, ruang lain | diterima | `test_case_d_same_time_different_room_is_accepted` | – |
| E | bentrok dengan jadwal rutin ruang yang sama | ditolak | `test_conflict_with_regular_course_in_same_room_is_rejected` | – |
| F | jadwal rutin tadi sudah ditiadakan pada tanggal itu | diterima | `test_regular_slot_that_is_itself_replaced_does_not_block` | – |
| G | ruang terlalu kecil | ditolak | `test_capacity_unavailable_room_and_missing_room_are_rejected` | "Kapasitas Lab 4 (24) kurang dari jumlah mahasiswa kelas (32)." |

## Bukti CRUD di browser
| Operasi | Hasil |
|---|---|
| Create pengganti valid | "Kuliah pengganti berhasil dipublikasikan." |
| Create pembatalan kelas (jenis cancelled) | berhasil |
| Read: kalender pekan depan | 3 kartu pengganti/ditiadakan pada kalender, dibaca dari database |
| Tugas: simpan tanpa data | 2 pesan error |
| Tugas: tanggal lewat | muncul centang konfirmasi, lalu tersimpan (dua langkah) |
| Tugas: centang selesai | status di DB berubah (`is_done`: sebelum False, sesudah 1) |

Update dan delete pengganti serta tugas diuji lewat tes otomatis (`test_update_and_delete`).

## Tes otomatis
`ScheduleOverrideTest` (15 tes), `TaskTest` (6 tes), `CalendarTest` (8 tes). Kode ada di folder `kode/`.
