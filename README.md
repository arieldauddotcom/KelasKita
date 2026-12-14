# KelasKita

Papan informasi kelas untuk satu angkatan: **jadwal kuliah** beberapa hari ke depan dan **daftar tugas** berdeadline, dalam satu beranda. Tanpa login, tanpa akun — semua orang di kelas melihat informasi yang sama dan siapa pun bisa menambah atau mengubahnya.

Zona waktu aplikasi: **Asia/Makassar (WITA)**. Semua tanggal dan jam yang ditampilkan memakai WITA, tidak mengikuti zona waktu perangkat.

**Demo live:** <https://kelaskita.arieldaud.com> — aplikasi yang sudah berjalan di homeserver pribadi, bisa langsung dipakai tanpa memasang apa pun.
**Demo live (Backup):** <https://kelaskita.infinityfree.me/> — terpasang di infinityfree

## Latar belakang

Informasi kelas biasanya tersebar: jadwal di grup chat, perubahan jam atau ruangan di pesan yang tenggelam, tugas di caption unggahan, dan pengingat deadline di kepala masing-masing. Akibatnya satu orang telat tahu kelas dipindah, yang lain lupa tenggat, dan tidak ada satu tempat yang bisa dicek bersama.

Jadwal kuliah juga jarang benar-benar tetap. Kelas pengganti, jam yang bergeser, sesi mendadak online, atau dosen pengampu yang berganti tiap pertemuan (team teaching) membuat format "jadwal pelajaran tetap per hari" cepat basi. Sementara daftar tugas pribadi dengan penanda "selesai" tidak cocok untuk kelas yang dipakai bersama — status tiap orang berbeda, sedangkan yang dibutuhkan hanya satu tenggat yang sama.

## Solusi

KelasKita menyatukan dua hal yang paling sering dicari ke satu beranda: **jadwal beberapa hari ke depan** dan **tugas yang tenggatnya mendekat**.

- **Satu sumber informasi.** Cukup satu tautan untuk seluruh kelas; tidak perlu login, tidak ada data yang harus dibagikan ulang di grup chat.
- **Jadwal disimpan per tanggal**, bukan per pola mingguan. Kelas pengganti atau sesi online ditambahkan sebagai entri baru, dan tiap entri mencatat metode, ruangan/tautan, serta dosen yang mengajar saat itu.
- **Tenggat, bukan status.** Tugas diurutkan menurut deadline dan dikelompokkan Hari ini, Besok, Minggu ini, Nanti; yang sudah lewat dipindah ke Riwayat tugas supaya daftar utama tetap bersih.
- **Beranda yang langsung menjawab "besok kuliah apa?".** Papan jadwal hanya menampilkan 7 hari ke depan, jadi yang tampil selalu relevan.
- **Waktu tunggal.** Semua tanggal dan jam memakai WITA agar tidak ada selisih antara pengguna yang berbeda perangkat.
- **Tanpa hambatan masuk.** Siapa pun di kelas bisa langsung menambah atau membetulkan data dari HP atau laptop, tanpa akun dan tanpa aplikasi tambahan.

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

## Tampilan

Gambar diambil dari aplikasi yang berjalan di `127.0.0.1:8000`; berkas aslinya ada di folder [`Screenshoot/`](Screenshoot).

### Beranda

Jadwal 7 hari ke depan di kiri, tugas terdekat di kanan.

![Beranda KelasKita: papan jadwal dan daftar tugas](Screenshoot/Screenshot%202026-12-12%20at%2002.53.08.png)

### Daftar tugas

Tugas dikelompokkan per jarak deadline, dengan filter mata kuliah di atas dan tombol Ubah/Hapus per tugas.

![Daftar tugas dengan filter mata kuliah](Screenshoot/Screenshot%202026-12-12%20at%2002.53.12.png)

### Mata kuliah

Data master beserta jadwal per tanggal dan form tambah jadwal inline di tiap kartu.

![Halaman mata kuliah dengan jadwal dan form tambah jadwal](Screenshoot/Screenshot%202026-12-12%20at%2002.53.15.png)

### Tambah tugas

Form kosong dan form terisi sebelum disimpan.

![Form tambah tugas kosong](Screenshoot/Screenshot%202026-12-12%20at%2002.53.20.png)

![Form tambah tugas terisi](Screenshoot/Screenshot%202026-12-12%20at%2002.54.28.png)

### Setelah tugas disimpan

Kembali ke daftar tugas dengan pesan sukses di atas.

![Daftar tugas setelah tugas berhasil ditambahkan](Screenshoot/Screenshot%202026-12-12%20at%2002.54.40.png)

### Tambah mata kuliah

Form kosong, lalu form dengan dua dosen (team teaching) — baris dosen bisa ditambah dan dihapus.

![Form tambah mata kuliah kosong](Screenshoot/Screenshot%202026-12-12%20at%2003.03.13.png)

![Form tambah mata kuliah dengan dua dosen](Screenshoot/Screenshot%202026-12-12%20at%2003.04.03.png)

### Mata kuliah dengan dua dosen

Kalau mata kuliah punya lebih dari satu dosen, form jadwal menampilkan dropdown **Dosen**; mata kuliah dengan satu dosen tidak menampilkannya.

![Daftar mata kuliah dengan dropdown dosen pada form jadwal](Screenshoot/Screenshot%202026-12-12%20at%2003.04.13.png)

## Cara kerja

1. **Semua data masuk lewat form biasa.** Tidak ada login, jadi setiap request dianggap anonim; pengamanannya hanya CSRF token pada form dan validasi di `app/Http/Requests/*`.
2. **Jadwal disimpan per tanggal, bukan sebagai jadwal mingguan berulang.** Saat menambah jadwal, tanggal dan jam dicatat apa adanya ke `jadwal_kuliah`. Karena itu kelas pengganti, jam yang bergeser, atau sesi online dadakan cukup ditambah sebagai entri baru — tidak ada template mingguan yang harus disunting.
3. **Beranda membaca jendela 7 hari.** `PapanJadwalController` mengambil jadwal dengan `whereDate` dari besok sampai 6 hari setelahnya, mengelompokkannya per `tanggal`, mengurutkan tiap hari berdasarkan jam mulai, lalu membuang hari yang kosong. Tugas diambil semua, dikelompokkan `GrupTugas`, dan kelompok **Riwayat tugas** dibuang dari beranda.
4. **Pengelompokan tugas murni dari deadline**, dibandingkan dengan waktu sekarang: lewat → Riwayat tugas, hari ini, besok, sampai akhir minggu ini, lalu Nanti. Tidak ada status yang perlu diubah manual.
5. **Zona waktu.** `config/app.php` memakai `Asia/Makassar`, jadi `now()` dan semua tanggal yang diformat (`Tanggal::labelRelatif`, `Tanggal::lengkap`) otomatis WITA. Tanggal dan jam disimpan tanpa konversi zona.
6. **Dosen per sesi.** Daftar dosen mata kuliah disimpan sebagai array JSON. Tiap entri jadwal menyimpan nama dosen pengampunya sendiri; kalau mata kuliah hanya punya satu dosen, nama itu diisi otomatis oleh controller.
7. **Normalisasi di controller.** `storeJadwal` mengosongkan `ruangan` untuk kelas online dan mengosongkan `tautan` untuk kelas tatap muka, supaya tidak ada data lokasi yang bertentangan.
8. **JavaScript hanya untuk kenyamanan.** Toggle ruangan/tautan mengikuti metode, tombol tambah/hapus baris dosen, dan filter yang langsung submit saat dropdown berubah. Semua form tetap bisa dipakai tanpa JS, kecuali filter otomatis tadi.
9. **Render Blade + Tailwind.** Tidak ada API atau SPA; setiap halaman dirender server-side.

## Cara penggunaan

Contoh alur dari nol sampai papan terisi.

1. **Tambah mata kuliah** — buka `/mata-kuliah` → **+ Tambah mata kuliah**. Isi kode (mis. `IF201`), nama, minimal satu dosen (klik **+ Tambah dosen** kalau team teaching), dan SKS. Simpan.
2. **Tambah jadwal** — di kartu mata kuliah pada `/mata-kuliah`, isi baris form jadwal:
   - tanggal kuliah (default besok),
   - jam mulai dan selesai,
   - metode: **Tatap muka** (isi ruangan) atau **Online** (isi tautan kelas),
   - dosen, hanya muncul kalau mata kuliah punya lebih dari satu dosen,
   - catatan bila perlu (mis. "kelas pengganti"),

   lalu klik **+ Jadwal**. Entri langsung tampil di bawah mata kuliah dan di beranda kalau tanggalnya masuk 7 hari ke depan.
3. **Tambah tugas** — buka `/tugas` → **+ Tambah tugas**. Pilih mata kuliah, isi judul, deadline (WITA), deskripsi opsional. Tugas tanpa deskripsi tetap sah.
4. **Baca beranda** — `/` menampilkan jadwal per hari (Besok, Lusa, …) beserta metode, ruangan/tautan, dosen, dan catatan; sidebar kanan menampilkan tugas terdekat. Tugas yang deadlinenya sudah lewat tidak muncul di sini.
5. **Pantau semua tugas** — `/tugas` menampilkan seluruh tugas: Hari ini, Besok, Minggu ini, Nanti, dan **Riwayat tugas** (deadline sudah lewat) di bagian paling bawah. Pilih mata kuliah di dropdown untuk menyaring; daftar langsung berubah tanpa tombol terapkan, dan tautan **Reset filter** mengembalikannya.
6. **Perbaiki data** — tombol **Ubah** tersedia di tiap tugas dan mata kuliah. Jadwal dihapus lewat tombol **Hapus** pada baris jadwal; menghapus mata kuliah sekaligus menghapus semua jadwal dan tugasnya, jadi pastikan itu memang yang diinginkan.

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
php artisan migrate --seed   # skema + data demo (4 mata kuliah, 6 jadwal, 6 tugas)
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

## Identitas

- Nama : MOHAMAD NAZRIL R. DAUD
- NIM : 531424083
- Kelas : D
