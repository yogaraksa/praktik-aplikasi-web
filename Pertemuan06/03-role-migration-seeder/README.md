# 03 – Role, relasi User–Usulan/Tugas, dan seeder akun

Tiga migration **baru** (migration Pertemuan 5 tidak diubah):
```powershell
php artisan make:migration add_role_to_users_table --table=users
php artisan make:migration add_user_id_to_tasks_table --table=tasks
php artisan make:migration add_status_and_user_id_to_schedule_overrides_table --table=schedule_overrides
php artisan make:seeder UserSeeder
php artisan migrate:fresh --seed
```
(Berkas hasilnya ada di folder ini.)

## Keputusan
| Keputusan | Alasan |
|---|---|
| `user_id` **nullable**, `nullOnDelete` | Data lama (Pertemuan 5) belum punya pemilik; bila akun dihapus, data tidak ikut terhapus |
| `status` default `approved` | Baris lama otomatis dianggap sudah disetujui sehingga kalender tidak berubah |
| `role` default `mahasiswa` | Akun baru dari form registrasi aman secara bawaan |
| `$attributes = ['role' => 'mahasiswa']` pada model | Model baru yang belum dimuat ulang dari DB tetap punya peran (ditemukan saat uji: tanpa ini peran `null` pada pengguna yang baru dibuat) |
| `role` ada di `#[Fillable]` | Agar seeder bisa mengisi. **Konsekuensi:** jangan pernah `User::create($request->all())`. Controller registrasi Breeze mengisi field satu per satu, dan tesnya (`test_register_creates_mahasiswa_and_cannot_choose_role`) membuktikan `role=pj_kelas` dari form diabaikan |
| `user_id` dan `status` **tidak** diambil dari form | Controller mengisinya dari `$request->user()`; tes `…even_if_form_lies` membuktikannya |
| Seeder `updateOrCreate` | Aman dijalankan berulang tanpa duplikat email |

## Akun uji (password: `password`)
| Email | Peran |
|---|---|
| `pj@edusync.test` | PJ Kelas |
| `mahasiswa@edusync.test` | Mahasiswa |
| `mahasiswa2@edusync.test` | Mahasiswa (untuk menguji milik orang lain → 403) |

Hanya untuk latihan; jangan dipakai di server sungguhan.

## Cek lewat tinker
```
php artisan tinker
>>> App\Models\User::pluck('role', 'email');
```
