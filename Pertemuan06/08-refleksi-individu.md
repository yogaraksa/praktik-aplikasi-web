# 08 – Refleksi Individu

Nama: Muhammad Raihandhika Yogaraksa · NIM: 24051130045 · Kelas: TI-J 2024

**1. Apa perbedaan autentikasi dan otorisasi? Contoh pada aplikasi ini.**
Autentikasi menjawab "siapa kamu?" dan otorisasi menjawab "kamu boleh melakukan apa?". Autentikasi (login, session, logout) saya serahkan ke Laravel Breeze. Otorisasi saya buat sendiri untuk aturan EduSync. Contohnya, akun mahasiswa yang sudah berhasil login tetap mendapat 403 saat membuka `/courses/create`, karena perannya bukan PJ Kelas. Di sini sudah terautentikasi, tetapi tidak berwenang.

**2. Mengapa menyembunyikan tombol saja tidak cukup?**
Tombol hanya mengatur tampilan, sedangkan keamanan ada di server. Siapa pun bisa mengetik URL langsung atau mengirim request sendiri tanpa lewat tombol. Karena itu aturan saya pasang di route (middleware `role`) dan di controller (policy). Buktinya ada dua. Pertama, tes `test_other_students_proposal_edit_is_403` membuka edit usulan milik orang lain dan tetap ditolak. Kedua, saya mencobanya sendiri di browser: `/overrides/3/edit` mengembalikan 403 (`bukti/06-mahasiswa-edit-orang-lain-403.png`).

**3. Kapan memakai middleware dan kapan policy?**
Middleware untuk pertanyaan tingkat peran dan area, misalnya "boleh masuk area PJ Kelas?". Jawabannya cukup dari siapa penggunanya. Policy untuk pertanyaan tingkat data, misalnya "boleh mengubah usulan INI?". Jawabannya bergantung pada isi barisnya: siapa pemiliknya dan apa statusnya. Mahasiswa boleh mengubah usulannya selama `pending`, tetapi tidak setelah `approved`.

**4. Mengapa `user_id` diambil dari pengguna yang login, bukan dari input form?**
Input form bisa dipalsukan. Kalau `user_id` dibaca dari form, mahasiswa bisa membuat usulan atas nama orang lain. Maka controller mengisinya dari `$request->user()->id`. Tes `…even_if_form_lies` mengirim `user_id` orang lain dan `status=approved` lewat form. Hasilnya tetap tersimpan atas nama pengirim dengan status `pending`. Alasan yang sama berlaku untuk `role`: akun baru selalu `mahasiswa`, dan peran PJ Kelas hanya bisa diberikan lewat basis data.

**5. Masalah saat memasang Breeze pada proyek yang sudah berjalan?**
Breeze menimpa `routes/web.php` dan `layouts/app.blade.php`. Sesudah instal, `php artisan test` menunjukkan 40 dari 70 tes gagal (404) karena route EduSync hilang. Saya menyusun ulang `routes/web.php` menjadi tiga grup (khusus PJ Kelas, publik, wajib login) dan tetap memuat `routes/auth.php`, lalu mengembalikan layout EduSync. Dua kebiasaan yang menyelamatkan: commit snapshot sebelum instal dan menjalankan tes sesudahnya. Tanpa keduanya saya tidak akan tahu apa yang rusak.

**6. Kontribusi dan bukti commit.**
Ini pekerjaan individu. Branch `feature/auth-role`:
- instal Breeze: `deda467`
- migration, model, seeder: `d3a1b10`
- middleware dan route: `f3d5ba0`
- policy, controller, view, tes: `819fd17`
- dokumentasi dan bukti: `c530802`
- perbaikan cek bentrok dan kalender: `d69123a`

Setelah review, ada perbaikan lagi:
- `95da821`: mengisi hash commit dan merapikan bukti
- `1f83aed`: menyamakan penamaan folder
- `b6ea184`: perbaikan kode (kebocoran `/rooms`, bentrok mata kuliah vs pengganti, PJ Kelas terakhir, terjemahan)
- `0e03b51`: README utama, keputusan dan batasan, serta bukti

Total 103 tes otomatis lulus.

**7. Pelajaran dan hal yang belum sempurna.**
Hal terpenting yang saya pelajari: aturan akses tidak cukup dicoba lewat tampilan. Saya harus menyerangnya lewat request langsung, dan tes otomatis membuktikannya. Saat direview, ternyata masih ada kebocoran: usulan yang belum disetujui terlihat oleh tamu di halaman ruang. Itu saya perbaiki dan saya buatkan tesnya. Keterbatasan yang masih ada saya catat jujur di `07-keputusan-dan-batasan.md`. Yang terbesar, usulan yang ditolak masih memblokir tanggal yang sama sampai dihapus, dan pengecekan bentrok belum memakai transaksi. Ini saya biarkan karena memperbaikinya berisiko mengubah indeks basis data, dan di luar cakupan Pertemuan 6.

**Catatan penggunaan alat bantu.**
Sesuai ketentuan dosen yang memperbolehkan penggunaan AI, saya memakai AI untuk membantu menyusun kerangka kode, tes, dokumen, dan mereview hasilnya. Saya sendiri yang menjalankan semua perintah, menguji manual (bukti ada di `bukti/`) dan otomatis, memeriksa hasil review, mengomit, dan mempelajari alurnya supaya bisa saya jelaskan sendiri saat demo.
