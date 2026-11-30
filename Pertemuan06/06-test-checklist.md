# 06 – Checklist Pengujian End-to-End

Akun: `pj@edusync.test`, `mahasiswa@edusync.test`, `mahasiswa2@edusync.test` (password `password`). Pakai dua profil browser (atau satu biasa dan satu incognito).
Kolom **Hasil**: ✅ = sudah dicoba dan sesuai harapan, ❌ = gagal. Kolom **Tes otomatis** menunjukkan tes di `tests/Feature/AccessTest.php` yang membuktikan skenario yang sama.

| No | Skenario | Akun | Hasil yang diharapkan | Tes otomatis | Hasil |
|---|---|---|---|---|---|
| 1 | Buka `/calendar`, `/courses`, `/rooms` | Tamu | Halaman tampil | `test_guest_can_view_public_pages` | ✅ |
| 2 | Buka `/dashboard`, `/overrides`, `/tasks` | Tamu | Diarahkan ke `/login` | `test_guest_is_redirected_to_login_on_protected_pages` | ✅ |
| 3 | Daftar akun baru di `/register` | Tamu | Akun tersimpan, role = mahasiswa | `test_register_creates_mahasiswa_and_cannot_choose_role` | ✅ |
| 4 | Login dengan password salah | Tamu | Pesan error, tidak masuk | `test_wrong_password_is_rejected_and_logout_works` | ✅ |
| 5 | Buka `/courses/create` dan `/rooms/create` | Mahasiswa | **403** | `test_mahasiswa_gets_403_on_pj_kelas_areas` | ✅ |
| 6 | Kirim usulan kuliah pengganti yang valid | Mahasiswa | Tersimpan, `user_id` terisi, status `pending` | `test_mahasiswa_proposal_is_pending_and_owned_by_login_user_even_if_form_lies` | ✅ |
| 7 | Lihat `/overrides` (dua akun mahasiswa) | Mahasiswa | Hanya usulan sendiri + yang disetujui | `test_mahasiswa_sees_only_own_proposals_and_approved_ones` | ✅ |
| 8 | Buka `/overrides/{id}/edit` milik orang lain | Mahasiswa | **403** | `test_other_students_proposal_edit_is_403` | ✅ (Daftar yang tidak menampilkan usulan orang lain) |
| 9 | Edit usulan sendiri: sebelum dan sesudah disetujui | Mahasiswa | Berhasil saat pending; **403** saat approved | `test_owner_can_edit_while_pending_but_not_after_approved` | ✅ |
| 10 | Lihat dashboard, setujui satu usulan | PJ Kelas | Semua usulan tampil; status jadi approved; kalender berubah | `test_pj_kelas_approves_and_calendar_changes_only_then` | ✅ |
| 11 | Tolak usulan, lalu ajukan jadwal yang sama | PJ Kelas / Mahasiswa | Ruang dan jam bebas kembali, usulan baru diterima | `test_pending_proposal_holds_the_room_and_rejection_frees_it` | ✅ |
| 12 | Tambah, ubah, hapus mata kuliah dan ruang | PJ Kelas | Berhasil, data berubah di DB | `test_pj_kelas_can_manage_courses_and_rooms` | ✅ |
| 13 | Logout lalu buka `/dashboard` | Siapa saja | Diarahkan ke `/login` | `test_wrong_password_is_rejected_and_logout_works` | ✅ |
| 14 | Buka login dan daftar usulan di layar sempit (lebar ±390 px) | Siapa saja | Tidak meluber | – (uji visual manual) | ✅ |

Tambahan yang diuji otomatis: mahasiswa tidak bisa menyetujui/menolak (`test_mahasiswa_cannot_approve_or_reject`), usulan yang sudah diputuskan tidak bisa diputuskan ulang (`test_already_reviewed_proposal_cannot_be_reviewed_again`), tugas bersifat pribadi (`test_task_owner_is_set_from_login_and_tasks_are_private`), tamu tidak melihat tugas siapa pun (`test_guest_sees_no_tasks_in_calendar`), dan tombol mengikuti peran (`test_buttons_follow_role`).

## Hasil `php artisan test`
**107 tes lulus** (387 assertions): 47 tes Pertemuan 5, 20 tes hak akses (`AccessTest`), 23 tes bawaan Breeze, 13 tes perbaikan setelah review (`HardeningTest`), dan 4 tes kalender akhir pekan (`CalendarSaturdayTest`).
Sebelum perbaikan review: 90 tes lulus di komputerku dan di lingkungan uji pembuatan paket.

Baris 8 di tabel: bukti manual berupa daftar yang tidak menampilkan usulan mahasiswa lain; proteksi 403 untuk URL yang diketik langsung dibuktikan tes otomatis `test_other_students_proposal_edit_is_403`.
