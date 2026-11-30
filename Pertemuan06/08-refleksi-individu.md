# 08 – Refleksi Individu

Nama: Muhammad Raihandhika Yogaraksa · NIM: 24051130045 · Kelas: TI-J 2024

**1. Apa perbedaan autentikasi dan otorisasi? Contoh pada aplikasi ini.**
Autentikasi menjawab "siapa Anda?" (login, session, logout; dikerjakan Laravel Breeze). Otorisasi menjawab "apa yang boleh Anda lakukan?". Di EduSync, mahasiswa yang sudah login (terautentikasi) tetap mendapat 403 saat membuka `/courses/create` karena perannya bukan PJ Kelas (otorisasi).

**2. Mengapa menyembunyikan tombol saja tidak cukup?**
Tombol hanya tampilan. Pengguna bisa mengetik URL atau mengirim request sendiri. Karena itu aturan dipasang di route (middleware) dan controller (policy). Tes `test_other_students_proposal_edit_is_403` mengirim request langsung ke edit usulan milik orang lain dan tetap ditolak 403.

**3. Kapan memakai middleware dan kapan policy?**
Middleware untuk pertanyaan tingkat peran dan area ("boleh masuk area PJ Kelas?"), diputuskan hanya dari pengguna. Policy untuk pertanyaan tingkat data ("boleh mengubah usulan INI?"), diputuskan dari pengguna dan isi barisnya (pemilik, status).

**4. Mengapa `user_id` diambil dari pengguna yang login, bukan dari input form?**
Input form bisa dipalsukan. Kalau `user_id` dari form, mahasiswa bisa membuat usulan atas nama orang lain. Controller mengisinya dari `$request->user()->id`, dan tes `…even_if_form_lies` mengirim `user_id` orang lain serta `status=approved` dari form, tetapi yang tersimpan tetap milik pengirim dan `pending`. Alasan yang sama berlaku untuk `role`: akun baru selalu `mahasiswa`.

**5. Masalah saat memasang Breeze pada proyek yang sudah berjalan?**
Breeze menimpa `routes/web.php` dan `layouts/app.blade.php`. Setelah instal, `php artisan test` menunjukkan 40 dari 70 tes gagal (404) karena route EduSync hilang. Perbaikannya: menyusun ulang `routes/web.php` dengan tiga grup (khusus PJ Kelas, publik, wajib login) dan tetap memuat `routes/auth.php`, serta mengembalikan layout EduSync. Dua hal yang membantu: commit snapshot sebelum instal dan menjalankan tes sesudahnya.

**6. Kontribusi dan bukti commit.**
Pekerjaan individu. Branch `feature/auth-role`: instal Breeze (`deda467`), migration/model/seeder (`d3a1b10`), middleware dan route (`f3d5ba0`), policy/controller/view/tes (`819fd17`), dokumentasi dan bukti (`c530802`), dan perbaikan cek bentrok serta kalender (`d69123a`).
Catatan penggunaan alat bantu: kerangka kode paket ini disusun dengan bantuan AI; saya yang menjalankan, menguji manual dan otomatis, memahami alurnya, dan mengomitnya sendiri.
