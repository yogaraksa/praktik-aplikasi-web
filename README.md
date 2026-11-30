# EduSync – Jadwal dan Tugas Kuliah

Proyek mata kuliah **Praktik Aplikasi Web (INF60295)** · Muhammad Raihandhika Yogaraksa · NIM 24051130045 · TI-J 2024 · pekerjaan individu
Dibangun dengan **Laravel 13**, Blade, SQLite, dan Laravel Breeze.

## Masalah yang diselesaikan
Perubahan jadwal kuliah dan tenggat tugas biasanya tenggelam di grup chat, sehingga mahasiswa salah ruangan atau terlambat mengumpulkan tugas. EduSync menampilkan **kalender mingguan** yang memisahkan jadwal rutin dari **kuliah pengganti**, lengkap dengan alur persetujuan oleh PJ Kelas dan daftar tugas pribadi.

## Fitur menurut peran
| Fitur | Tamu | Mahasiswa | PJ Kelas |
|---|---|---|---|
| Lihat kalender, mata kuliah, ruang | ✅ | ✅ | ✅ |
| Usulkan kuliah pengganti / kelas ditiadakan | – | ✅ (status Menunggu) | ✅ (langsung Disetujui) |
| Setujui atau tolak usulan | – | – | ✅ |
| Kelola mata kuliah dan ruang | – | – (403) | ✅ |
| Tugas pribadi + tampil di kalender | – | ✅ | ✅ |

Matriks lengkap: [`Pertemuan06/01-matriks-akses.md`](Pertemuan06/01-matriks-akses.md).

## Menjalankan di komputer lokal
Prasyarat: PHP ≥ 8.3, Composer, Node.js. Di PowerShell, dari folder repo:

```powershell
git clone https://github.com/yogaraksa/praktik-aplikasi-web.git
cd praktik-aplikasi-web
composer install
npm install
npm run build
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```
- Bila ditanya membuat berkas basis data SQLite, jawab **yes**.
- Buka **http://127.0.0.1:8000** (otomatis menuju `/calendar`). Server hanya hidup selama terminal itu terbuka; hentikan dengan `Ctrl+C`.
- `npm run build` diperlukan untuk halaman bawaan Breeze (lupa password, verifikasi email).

### Akun uji (password: `password`)
| Email | Peran |
|---|---|
| `pj@edusync.test` | PJ Kelas |
| `mahasiswa@edusync.test` | Mahasiswa |
| `mahasiswa2@edusync.test` | Mahasiswa |

Hanya untuk latihan; jangan dipakai di server sungguhan.

### Menjalankan tes
```powershell
php artisan test --compact
```
Hasil yang diharapkan: **103 tes lulus**. Bila ada tampilan aneh setelah mengganti berkas, jalankan `php artisan optimize:clear`.

## Alur kerja inti
```
Request → Route → Middleware (auth, role) → Controller → Policy → Model → Respons
```
Middleware menjawab "boleh masuk area ini?", Policy menjawab "boleh mengubah data ini?". Usulan mahasiswa berstatus `pending` (menahan ruang) sampai PJ Kelas menyetujui atau menolaknya; hanya yang `approved` mengubah kalender.

## Struktur repositori
| Lokasi | Isi |
|---|---|
| `app/`, `routes/`, `database/`, `resources/`, `tests/` | Aplikasi Laravel (Pertemuan 5–6) |
| `edusync/` | Prototipe statis HTML/CSS/JS (Pertemuan 4); buka `edusync/index.html` di browser. Kode kelas `TIJ-2024`, kode Komti `KOMTI-24` |
| `Pertemuan02/` | Problem statement, persona, user story, backlog |
| `Pertemuan03/` | Sitemap, user flow, wireframe, prototipe klik ([`edusync-prototype.html`](Pertemuan03/edusync-prototype.html)), walkthrough |
| `Pertemuan04/` | Design token, inventaris komponen, uji antarmuka |
| `Pertemuan05/` | Model data, migration, seeder, CRUD, validasi bentrok ([README](Pertemuan05/README.md)) |
| `Pertemuan06/` | Autentikasi, peran, middleware, policy, persetujuan ([README](Pertemuan06/README.md)) |

## Catatan
- Istilah **Komti** pada dokumen Pertemuan 2–4 sama dengan **PJ Kelas** mulai Pertemuan 5.
- Keputusan desain, perbaikan setelah review, dan batasan yang diketahui: [`Pertemuan06/07-keputusan-dan-batasan.md`](Pertemuan06/07-keputusan-dan-batasan.md).
- Seluruh pengujian memakai SQLite; uji MySQL belum dilakukan.
