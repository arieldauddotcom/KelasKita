# KelasKita

Papan informasi kelas untuk satu angkatan: **jadwal kuliah** beberapa hari ke depan dan **daftar tugas** berdeadline, dalam satu beranda. Tanpa login, tanpa akun — semua orang di kelas melihat informasi yang sama dan siapa pun bisa menambah atau mengubahnya.

Zona waktu aplikasi: **Asia/Makassar (WITA)**. Semua tanggal dan jam yang ditampilkan memakai WITA, tidak mengikuti zona waktu perangkat.

## Fitur

- **Beranda dua kolom**
  - Jadwal kuliah **besok sampai 7 hari ke depan**, dikelompokkan per tanggal dengan label relatif ("Besok", "Lusa", "3 hari lagi", …). Hari tanpa jadwal tidak ditampilkan.
  - Daftar tugas di sidebar, dikelompokkan jadi Hari ini, Besok, Minggu ini, dan Nanti. Tugas yang deadlinenya sudah lewat tidak ditampilkan di beranda (lihat **Riwayat tugas** di `/tugas`).
- **Jadwal per tanggal, bukan per hari minggu.** Jam kuliah sering bergeser dan metode bisa berubah, jadi setiap entri jadwal menyimpan tanggal, jam mulai/selesai, metode, dan dosen pengampu sesi itu:
  - **Tatap muka** → wajib isi ruangan.
  - **Online** → wajib isi tautan (URL) kelas.
  - Catatan opsional untuk info seperti "kelas pengganti" atau "link aktif 10 menit sebelum mulai".
  - Kalau mata kuliah punya lebih dari satu dosen, form jadwal menampilkan pilihan dosen pengampu; kalau hanya satu, dosen terisi otomatis.
- **Data master mata kuliah**: kode, nama, dosen (wajib, bisa lebih dari satu untuk team teaching), SKS. Menghapus mata kuliah ikut menghapus jadwal dan tugasnya.
- **Kelola tugas**: judul, mata kuliah, deskripsi opsional, deadline. Tugas tidak punya status — aplikasi ini untuk kelas bersama, bukan daftar tugas pribadi, jadi penanda "selesai" tidak bermakna. Tugas aktif diurutkan per deadline; yang deadlinenya sudah lewat masuk section **Riwayat tugas** di bagian bawah `/tugas`.
- **Filter tugas per mata kuliah** di `/tugas`, langsung jalan begitu pilihan dropdown berubah (butuh JavaScript; tanpa JS filter tidak diterapkan).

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

> Data demo di `database/seeders/DemoDataSeeder.php` memakai tanggal relatif terhadap hari ini, jadi jadwal dan tugasnya selalu terlihat "dekat". IF305 sengaja dibuat team teaching (dua dosen) sebagai contoh pemilihan dosen per sesi.

## Halaman

| URL | Isi |
| --- | --- |
| `/` | Beranda: papan jadwal 7 hari + daftar tugas |
| `/tugas` | Semua tugas, filter per mata kuliah |
| `/tugas/create`, `/tugas/{id}/edit` | Form tambah/ubah tugas |
| `/mata-kuliah` | Daftar mata kuliah + jadwal per tanggal, form tambah jadwal inline |
| `/mata-kuliah/create`, `/mata-kuliah/{id}/edit` | Form tambah/ubah mata kuliah (dosen bisa lebih dari satu baris) |

## Struktur penting

```
app/Enums/MetodeKuliah.php          TatapMuka / Online + label & warna badge
app/Http/Controllers/               PapanJadwalController, TugasController, MataKuliahController
app/Http/Requests/                  MataKuliahRequest, JadwalKuliahRequest, StoreTugasRequest
app/Models/                         MataKuliah, JadwalKuliah, Tugas
app/Support/Tanggal.php             Label tanggal relatif & format panjang (WITA)
app/Support/GrupTugas.php           Pengelompokan tugas berdasarkan deadline
database/seeders/DemoDataSeeder.php Data demo
```

## Skema data

| Tabel | Kolom penting |
| --- | --- |
| `mata_kuliah` | `kode` (unik), `nama`, `dosen` (JSON array nama), `sks`, `warna` (default `#6366f1`) |
| `jadwal_kuliah` | `mata_kuliah_id`, `tanggal`, `jam_mulai`, `jam_selesai`, `metode`, `dosen` (nullable), `ruangan`, `tautan`, `catatan` |
| `tugas` | `mata_kuliah_id`, `judul`, `deskripsi`, `deadline` |

`mata_kuliah` → `jadwal_kuliah` (1:N) dan `tugas` (1:N), keduanya `cascadeOnDelete`. Dosen disimpan sebagai array di mata kuliah dan sebagai nama tunggal di tiap sesi jadwal, sehingga menghapus satu dosen dari mata kuliah tidak merusak jadwal lama.

## Tes

```bash
php artisan test
```

32 tes mencakup pengelompokan tanggal di beranda, urutan jam, tampilan online vs tatap muka, dosen wajib & team teaching, validasi jadwal dan tugas, filter mata kuliah, serta penghapusan berantai.

## Catatan

- **Tanpa autentikasi.** Siapa pun yang bisa membuka aplikasi bisa menambah, mengubah, dan menghapus data. Jangan taruh kredensial atau data sensitif di sini.
- Migrasi awal sempat diubah langsung saat pengembangan. Kalau punya database lama, jalankan `php artisan migrate:fresh --seed` — jangan `migrate` biasa.
- `database/*.sqlite` di-`.gitignore`.
- Setelah mengubah `resources/views/**`, jalankan `npm run build` agar kelas Tailwind baru ikut ter-compile (Tailwind v4 memindai saat build).

## Lisensi

MIT.
