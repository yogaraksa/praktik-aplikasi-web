# Bukti (tangkapan layar)

Semua berkas di folder ini memakai nama bermakna. Kolom **Skenario** merujuk nomor di `../06-test-checklist.md`.

| Nama berkas | Isi | Skenario |
|---|---|---|
| `01-login.png` | Halaman login | – |
| `02-register-dan-tabel-users.png` | Akun baru (dhika) langsung berperan Mahasiswa | 3 |
| `03-tamu-ke-login.png` | Login dengan email atau password salah: pesan error, tidak masuk | 4 |
| `03b-tamu-lihat-ruang-publik.png` | Tamu boleh melihat daftar ruang; hitungan pengganti hanya yang disetujui | 1 |
| `04-mahasiswa-403.png` | Mahasiswa membuka `/courses/create` → 403 | 5 |
| `05-mahasiswa-usulan-pending.png` | Usulan berstatus Menunggu | 6 |
| `05b-mahasiswa-tugas-pribadi.png` | Daftar tugas pribadi mahasiswa | – |
| `05c-mahasiswa-edit-usulan-pending.png` | Mahasiswa berhasil mengubah usulan yang masih menunggu | 9 |
| `06-mahasiswa-edit-orang-lain-403.png` | Mahasiswa membuka `/overrides/3/edit` milik orang lain → 403 | 8 |
| `07-pj-dashboard-tolak-usulan.png` | Dashboard PJ Kelas setelah menolak usulan: ruang dan jam kembali bebas | 10, 11 |
| `07b-pj-daftar-semua-usulan.png` | PJ Kelas melihat semua usulan dengan aksi Edit/Hapus | 10 |
| `07c-mahasiswa-daftar-tanpa-aksi-berlebih.png` | Mahasiswa: usulan disetujui tanpa tombol aksi, yang ditolak hanya Hapus | 7, 9 |
| `08a-kalender-sebelum-disetujui.png` | Kalender sebelum usulan disetujui | 10 |
| `08-kalender-setelah-disetujui.png` | Kalender setelah disetujui: kartu PENGGANTI muncul dan slot semula kosong | 10 |
| `09-tes-lulus.png` | Hasil `php artisan test --compact` (103 lulus) | – |
| `10-route-list.png` | Hasil `php artisan route:list --except-vendor` | – |
