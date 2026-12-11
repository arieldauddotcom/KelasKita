# KelasKita

Papan informasi kelas untuk satu angkatan: **jadwal kuliah** beberapa hari ke depan dan **daftar tugas** berdeadline, dalam satu beranda. Tanpa login, tanpa akun — semua orang di kelas melihat informasi yang sama dan siapa pun bisa menambah atau mengubahnya.

Zona waktu aplikasi: **Asia/Makassar (WITA)**. Semua tanggal dan jam yang ditampilkan memakai WITA, tidak mengikuti zona waktu perangkat.

## Fitur

- **Beranda dua kolom**
  - Jadwal kuliah **besok sampai 7 hari ke depan**, dikelompokkan per tanggal dengan label relatif ("Besok", "Lusa", "3 hari lagi", …). Hari tanpa jadwal tidak ditampilkan.
  - Daftar tugas di sidebar, dikelompokkan jadi Hari ini, Besok, Minggu ini, dan Nanti. Tugas yang deadlinenya sudah lewat tidak ditampilkan di beranda (lihat **Riwayat tugas** di `/tugas`).
- **Jadwal per tanggal, bukan per hari minggu.** Jam kuliah sering bergeser dan metode bisa berubah, jadi setiap entri jadwal menyimpan tanggal, jam mulai/selesai, dan metode:
  - **Tatap muka** → wajib isi ruangan.
  - **Online** → wajib isi tautan (URL) kelas.
  - Kolom catatan opsional untuk info seperti "kelas pengganti" atau "link aktif 10 menit sebelum mulai".
  - Kalau mata kuliah punya lebih dari satu dosen, form jadwal menampilkan pilihan dosen pengampu untuk sesi itu; kalau hanya satu, dosen terisi otomatis.
- **Data master mata kuliah**: kode, nama, dosen (wajib, bisa lebih dari satu untuk team teaching), SKS. Menghapus mata kuliah ikut menghapus jadwal dan tugasnya.
- **Kelola tugas**: judul, mata kuliah, deskripsi opsional, deadline. Tugas tidak punya status — aplikasi ini untuk kelas bersama, bukan daftar tugas pribadi, jadi penanda "selesai" tidak bermakna. Tugas aktif diurutkan per deadline; tugas yang deadlinenya sudah lewat dikumpulkan di section **Riwayat tugas** di bagian bawah `/tugas`.
- **Filter daftar tugas per mata kuliah** di `/tugas`.

## Stack

- Laravel 13.46 (PHP 8.3+), Blade, Tailwind CSS v4 + Vite
- Database: SQLite (default `.env.example`) atau MySQL/MariaDB
- Tes: PHPUnit 12

## Menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Atur koneksi database di `.env`. Untuk SQLite:

```bash
touch database/database.sqlite
# .env: DB_CONNECTION=sqlite
```

Lalu:

```bash
php artisan migrate --seed   # skema + data demo (3 mata kuliah, 6 jadwal, 6 tugas)
npm install
npm run dev                  # atau: npm run build
php artisan serve
```

Buka `http://localhost:8000`.

> Data demo di `database/seeders/DemoDataSeeder.php` memakai tanggal relatif terhadap hari ini, jadi jadwal dan tugasnya selalu terlihat "dekat".

## Halaman

| URL | Isi |
| --- | --- |
| `/` | Beranda: papan jadwal 7 hari + daftar tugas |
| `/tugas` | Semua tugas, filter per mata kuliah |
| `/tugas/create`, `/tugas/{id}/edit` | Form tambah/ubah tugas |
| `/mata-kuliah` | Daftar mata kuliah + jadwal per tanggal, form tambah jadwal inline |
| `/mata-kuliah/create`, `/mata-kuliah/{id}/edit` | Form tambah/ubah mata kuliah |

## Struktur penting

```
app/Enums/MetodeKuliah.php          TatapMuka / Online + label & warna badge
app/Http/Controllers/               PapanJadwalController, TugasController, MataKuliahController
app/Http/Requests/                  JadwalKuliahRequest, StoreTugasRequest, …
app/Models/                         MataKuliah, JadwalKuliah, Tugas
app/Support/Tanggal.php             Label tanggal relatif & format panjang (WITA)
app/Support/GrupTugas.php           Pengelompokan tugas berdasarkan deadline
database/seeders/DemoDataSeeder.php Data demo
```

Tabel: `mata_kuliah` → `jadwal_kuliah` (1:N) dan `tugas` (1:N), keduanya `cascadeOnDelete`.

## Tes

```bash
php artisan test
```

Mencakup pengelompokan tanggal di beranda, urutan jam, tampilan online vs tatap muka, validasi jadwal dan tugas, filter mata kuliah, serta penghapusan berantai.

## Catatan

- **Tanpa autentikasi.** Siapa pun yang bisa membuka aplikasi bisa menambah, mengubah, dan menghapus data. Jangan taruh kredensial atau data sensitif di sini.
- Migrasi awal sempat diubah langsung saat pengembangan. Kalau punya database lama, jalankan `php artisan migrate:fresh --seed` — jangan `migrate` biasa.
- `database/*.sqlite` di-`.gitignore`.
- Setelah mengubah `resources/views/**`, jalankan `npm run build` agar kelas Tailwind baru ikut ter-compile (Tailwind v4 memindai saat build).

## Lisensi

MIT.
