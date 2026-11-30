# 07 – Keputusan Desain, Perbaikan Setelah Review, dan Batasan

Nama: Muhammad Raihandhika Yogaraksa · NIM: 24051130045 · Kelas: TI-J 2024 (pekerjaan individu)

## Keputusan desain Pertemuan 6
| Keputusan | Alasan | Alternatif |
|---|---|---|
| Peran **PJ Kelas** ditetapkan lewat basis data/seeder, bukan lewat kode verifikasi di layar masuk (rancangan Pertemuan 3–4: kode kelas `TIJ-2024` dan kode Komti `KOMTI-24`) | Kode di layar bisa ditebak atau dibagikan; peran yang menentukan hak ubah jadwal sebaiknya hanya bisa diberikan pihak yang memegang basis data | Kode verifikasi sekali pakai dari dosen/prodi |
| Registrasi terbuka; akun baru **selalu** `mahasiswa`; kode kelas ditunda | Fokus Pertemuan 6 adalah otorisasi. Risiko akun asing ditahan oleh alur persetujuan: usulan hanya `pending` sampai PJ Kelas memutuskan | Kode kelas pada form daftar |
| Usulan `pending` menahan ruang; `rejected` membebaskannya | Mencegah dua usulan berebut ruang yang sama sebelum diputuskan | Ruang baru terkunci setelah disetujui |
| `user_id` dan `status` diisi server, bukan form | Input form bisa dipalsukan | – |
| Dua lapis penjaga: middleware `role` (area) dan Policy (data) | Pertanyaannya berbeda: "boleh masuk area ini?" dan "boleh mengubah baris ini?" | Hanya salah satunya |

Istilah: **Komti** pada dokumen Pertemuan 2–4 sama dengan **PJ Kelas** mulai Pertemuan 5.

## Perbaikan setelah review
| Temuan | Perbaikan | Tes |
|---|---|---|
| Tamu bisa melihat jam usulan `pending`/`rejected` di `/rooms/{id}` dan terhitung di `/rooms` | Hanya `approved` yang dimuat dan dihitung (`RoomController`) | `test_guest_does_not_see_pending_or_rejected_overrides_in_room_pages`, `test_guest_sees_approved_override_in_room_pages` |
| Mata kuliah rutin bisa ditambah di ruang dan jam yang sudah dipegang pengganti | `Conflicts::courseVsOverride` dipanggil `CourseRequest` | `test_new_course_cannot_take_room_held_by_approved_override` dan 4 tes pendamping |
| Mengganti hari mata kuliah membuat pengganti "yatim" | Ditolak selama masih ada pengganti/pembatalan yang akan datang | `test_changing_weekday_is_refused_while_future_override_exists` |
| PJ Kelas terakhir bisa menghapus akunnya sendiri | Penjaga di `ProfileController::destroy` | `test_last_pj_kelas_cannot_delete_own_account` |
| 4 tes gagal di komputer yang belum menjalankan `npm run build` | `withoutVite()` di `tests/TestCase.php`; langkah `npm run build` ditambah di README | seluruh suite |
| Pesan error login berbahasa Inggris | `lang/id/auth.php`, `lang/id/validation.php`, `APP_LOCALE=id` | `test_login_error_is_in_indonesian` |

## Batasan yang diketahui
1. **Usulan yang ditolak tetap memblokir** mata kuliah + tanggal semula yang sama sampai dihapus (pemiliknya atau PJ Kelas). Penyebabnya indeks unik `(course_id, original_date)`; indeks itu tidak dihapus karena di MySQL ia juga dipakai kunci asing `course_id`.
2. **Pengecekan bentrok tidak memakai transaksi atau kunci.** Dua permintaan yang tepat bersamaan dapat lolos berdua. Dapat diterima untuk satu kelas, tidak untuk skala besar.
3. **PJ Kelas dapat melihat dan mengubah tugas pribadi mahasiswa** (sesuai matriks akses). Alternatifnya PJ hanya-baca.
4. **Tugas dari akun yang dihapus tetap tersimpan tanpa pemilik** (`nullOnDelete`).
5. **Belum ada verifikasi email** dan belum ada pembatasan laju pada registrasi.
6. **Hanya diuji di SQLite**; uji MySQL belum dilakukan.
7. **Halaman login menampilkan akun uji** dan seeder memakai password `password`. Aman untuk demo lokal; wajib dihapus bila di-deploy.
8. **Terjemahan Indonesia hanya mencakup pesan yang dipakai form EduSync/Breeze**; pesan lain memakai bahasa Inggris (fallback).
