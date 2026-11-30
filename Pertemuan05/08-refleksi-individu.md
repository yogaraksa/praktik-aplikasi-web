# 08 – Refleksi Individu Pertemuan 5

Nama: Muhammad Raihandhika Yogaraksa · NIM: 24051130045 · Kelas: TI-J 2024

1. **Perbedaan data statis (Pertemuan 4) dan dinamis (Pertemuan 5)?**
   Pada Pertemuan 4 data berupa array di `store.js` dan disimpan di `localStorage`, sehingga hanya ada di satu browser dan hilang saat data browser dihapus. Sekarang data ada di database lewat model Eloquent, sehingga satu sumber kebenaran dan bisa divalidasi di server.
2. **Mengapa migration lebih baik daripada membuat tabel manual?**
   Struktur tabel tercatat di kode dan masuk Git, urutannya jelas (`rooms` sebelum tabel yang merujuknya), dan bisa diulang dengan `migrate:fresh` di komputer mana pun, tanpa mengingat klik-klik manual.
3. **Bagaimana relasi Room dan Booking diterapkan?**
   `rooms` memiliki banyak `courses` dan `schedule_overrides` (kuliah pengganti). Kuliah pengganti merujuk `course_id` dan `room_id` lewat kunci asing, dan daftar pengganti menampilkan nama mata kuliah dan ruang dengan `with(['course', 'room'])`.
4. **Validasi apa yang paling penting?**
   Pengecekan bentrok ruang dan kapasitas. Tanpa itu dua kelas bisa memakai ruang yang sama atau ruang yang tidak muat. Kunci unik (`course_id`, `original_date`) mencegah satu pertemuan punya dua pengganti, dan `restrict` pada FK ruang mencegah ruang yang masih dipakai terhapus.
5. **Masalah saat menghubungkan UI dengan database dan perbaikannya?**
   (a) Perbandingan jam sebagai teks membuat slot yang bersambung terdeteksi bentrok; diperbaiki dengan menyimpan semua jam `HH:MM:SS` lewat mutator model. (b) Kolom "Catatan" tugas pada versi statis tidak pernah tersimpan; sekarang tersimpan di kolom `note`. (c) Beberapa tes awal ternyata tidak menguji apa-apa karena teks yang dicari tidak pernah muncul; diganti dengan penghitungan elemen yang pasti.
6. **Kontribusi dan bukti commit?**
   Mengerjakan Pertemuan 5 secara individu: skema database, model, seeder, CRUD, validasi dan bentrok, tampilan Blade, tes, dan dokumentasi. Bukti: branch `feature/database-crud`, hash commit: `9354f8f` (kode) dan `abe1d06` (dokumentasi)
