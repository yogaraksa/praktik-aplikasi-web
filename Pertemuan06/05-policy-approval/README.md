# 05 – Policy dan alur persetujuan

```powershell
php artisan make:policy ScheduleOverridePolicy --model=ScheduleOverride
php artisan make:policy TaskPolicy --model=Task
```
Policy dikenali otomatis karena namanya mengikuti konvensi `{Model}Policy`.

## Aturan `ScheduleOverridePolicy`
| Method | Boleh jika |
|---|---|
| `update` | PJ Kelas, **atau** pemilik **dan** status `pending` |
| `delete` | PJ Kelas, **atau** pemilik dan status `pending`/`rejected` (agar bisa mengajukan ulang) |
| `review` (setujui/tolak) | PJ Kelas **dan** status `pending` |

`TaskPolicy`: PJ Kelas atau pemilik.

## Alur persetujuan
```
Mahasiswa mengusulkan → status pending (menahan ruang, kalender belum berubah)
   ├─ PJ Kelas Setujui → approved (kalender berubah)
   └─ PJ Kelas Tolak   → rejected (ruang dan jam bebas kembali; pemilik boleh menghapus lalu mengusulkan ulang)
PJ Kelas yang mempublikasikan sendiri → langsung approved
```

## Catatan penting
- Laravel 11+ tidak lagi memuat trait `AuthorizesRequests` di `Controller`, sehingga `$this->authorize()` error. Dipakai `Gate::authorize()`.
- `Gate::define('manage-class')` di `AppServiceProvider` dipakai di Blade `@can('manage-class')` untuk tombol yang hanya terlihat PJ Kelas.
- Menyembunyikan tombol **bukan** pengamanan; pengamanan ada di route (middleware) dan controller (policy). Tes `test_other_students_proposal_edit_is_403` mengirim request langsung tanpa lewat tombol.
- Query daftar difilter di controller (mahasiswa hanya melihat miliknya + yang disetujui), bukan hanya disembunyikan di tampilan.
- Cek bentrok (`Conflicts::override`) ikut menyesuaikan: `pending` + `approved` menahan ruang, `rejected` tidak.
