# 01 – Matriks Hak Akses

Nama: Muhammad Raihandhika Yogaraksa · NIM: 24051130045 · Kelas: TI-J 2024 (pekerjaan individu)

## Tiga jenis pengguna
| Pengguna | Arti di EduSync | Cara mendapatkannya |
|---|---|---|
| **Tamu** | Belum login | – |
| **Mahasiswa** (`mahasiswa`) | Anggota kelas; mengusulkan kuliah pengganti dan mencatat tugas pribadi | Daftar di `/register` (otomatis) |
| **PJ Kelas** (`pj_kelas`) | Penanggung jawab kelas; mengelola jadwal, ruang, dan memutuskan usulan | Hanya lewat basis data/seeder |

## Pemetaan dari studi kasus modul
| Modul (peminjaman ruang) | EduSync |
|---|---|
| peminjam / admin | mahasiswa / PJ Kelas |
| Room | Room (ruang kuliah) |
| Booking (pengajuan) | ScheduleOverride (usulan kuliah pengganti) + Task (tugas pribadi) |
| setujui / tolak pengajuan | PJ Kelas menyetujui / menolak usulan |

## Matriks
| Fitur | Tamu | Mahasiswa | PJ Kelas |
|---|---|---|---|
| Lihat kalender, daftar dan detail mata kuliah, daftar dan detail ruang | Boleh | Boleh | Boleh |
| Lihat tugas di kalender | Tidak (tampil ajakan login) | Milik sendiri | Milik sendiri |
| Tambah, ubah, hapus mata kuliah dan ruang | Tidak (ke login) | **Tidak (403)** | Boleh |
| Dashboard | Tidak (ke login) | Boleh (ringkasan miliknya) | Boleh (ringkasan semua + antrean) |
| Mengusulkan kuliah pengganti / kelas ditiadakan | Tidak (ke login) | Boleh → status **pending** | Boleh → langsung **approved** |
| Melihat daftar kuliah pengganti | Tidak (ke login) | Yang disetujui + usulan sendiri | Semua |
| Ubah usulan | Tidak | Milik sendiri **dan masih pending** | Semua |
| Hapus usulan | Tidak | Milik sendiri dan pending/rejected | Semua |
| Setujui / tolak usulan | Tidak | **Tidak (403)** | Boleh (hanya yang masih pending) |
| Tugas: lihat, tambah | Tidak (ke login) | Milik sendiri | Lihat semua, tambah milik sendiri |
| Tugas: ubah, hapus, tandai selesai | Tidak | Milik sendiri | Semua |

## Perubahan struktur data
| Tabel | Kolom baru | Tipe | Keterangan |
|---|---|---|---|
| `users` | `role` | string, default `mahasiswa` | `mahasiswa` atau `pj_kelas` |
| `schedule_overrides` | `user_id` | foreignId, nullable, `nullOnDelete` | Pengusul. Nullable agar data Pertemuan 5 tetap valid |
| `schedule_overrides` | `status` | string, default `approved` | `pending`, `approved`, `rejected`. Data lama dianggap sudah disetujui |
| `tasks` | `user_id` | foreignId, nullable, `nullOnDelete` | Pemilik tugas |

Relasi: User 1—N ScheduleOverride, User 1—N Task, Course 1—N ScheduleOverride, Room 1—N ScheduleOverride.

## Aturan yang ikut berubah
- Usulan `pending` dan `approved` **menahan ruang** (dihitung pada cek bentrok); `rejected` **membebaskan** ruang dan jam.
- Kalender hanya menampilkan pengganti yang `approved`.
- Usulan yang sudah diputuskan tidak bisa diputuskan lagi (policy `review` mensyaratkan `pending`).
- Halaman publik `/rooms` dan `/rooms/{id}` hanya menghitung dan menampilkan pengganti yang `approved`; usulan `pending` dan `rejected` tidak terlihat tamu.
- Menambah atau mengubah mata kuliah rutin ditolak bila ruang dan jamnya sudah dipegang kuliah pengganti (`pending`/`approved`) pada tanggal mendatang di hari yang sama; mengubah hari ditolak selama masih ada pengganti atau pembatalan yang akan datang.
- PJ Kelas terakhir tidak bisa menghapus akunnya sendiri.
