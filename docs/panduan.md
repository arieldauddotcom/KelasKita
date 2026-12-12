# 1. Ringkasan

KelasKita adalah papan informasi kelas untuk satu angkatan: **jadwal kuliah** beberapa hari ke depan dan **daftar tugas** berdeadline, dalam satu beranda. Tanpa login, tanpa akun — semua orang di kelas melihat informasi yang sama dan siapa pun bisa menambah atau mengubahnya.

Aplikasi ini hanya punya dua pertanyaan yang harus dijawab cepat:

> **Besok kuliah apa, di mana, jam berapa, siapa dosennya?**
> **Tugas apa yang tenggatnya paling dekat?**

Semua tanggal dan jam memakai **WITA (Asia/Makassar)**, tidak mengikuti zona waktu perangkat.

# 2. Latar belakang

Informasi kelas biasanya tersebar: jadwal di grup chat, perubahan jam atau ruangan di pesan yang tenggelam, tugas di caption unggahan, dan pengingat deadline di kepala masing-masing. Akibatnya satu orang telat tahu kelas dipindah, yang lain lupa tenggat, dan tidak ada satu tempat yang bisa dicek bersama.

Jadwal kuliah juga jarang benar-benar tetap. Kelas pengganti, jam yang bergeser, sesi mendadak online, atau dosen pengampu yang berganti tiap pertemuan (*team teaching*) membuat format "jadwal pelajaran tetap per hari" cepat basi. Sementara daftar tugas pribadi dengan penanda "selesai" tidak cocok untuk kelas yang dipakai bersama — status tiap orang berbeda, sedangkan yang dibutuhkan hanya satu tenggat yang sama.

# 3. Solusi

KelasKita menyatukan dua hal yang paling sering dicari ke satu beranda: **jadwal beberapa hari ke depan** dan **tugas yang tenggatnya mendekat**.

- **Satu sumber informasi.** Cukup satu tautan untuk seluruh kelas; tidak perlu login, tidak ada data yang harus dibagikan ulang di grup chat.
- **Jadwal disimpan per tanggal**, bukan per pola mingguan. Kelas pengganti atau sesi online ditambahkan sebagai entri baru, dan tiap entri mencatat metode, ruangan/tautan, serta dosen yang mengajar saat itu.
- **Tenggat, bukan status.** Tugas diurutkan menurut deadline dan dikelompokkan Hari ini, Besok, Minggu ini, Nanti; yang sudah lewat dipindah ke Riwayat tugas supaya daftar utama tetap bersih.
- **Beranda yang langsung menjawab "besok kuliah apa?".** Papan jadwal hanya menampilkan 7 hari ke depan, jadi yang tampil selalu relevan.
- **Waktu tunggal.** Semua tanggal dan jam memakai WITA agar tidak ada selisih antara pengguna yang berbeda perangkat.
- **Tanpa hambatan masuk.** Siapa pun di kelas bisa langsung menambah atau membetulkan data dari HP atau laptop, tanpa akun dan tanpa aplikasi tambahan.

# 4. Fitur

## Beranda dua kolom

- Jadwal kuliah **besok sampai 7 hari ke depan**, dikelompokkan per tanggal dengan label relatif ("Besok", "Lusa", "3 hari lagi", …). Hari tanpa jadwal tidak ditampilkan.
- Daftar tugas di sidebar, dikelompokkan jadi Hari ini, Besok, Minggu ini, dan Nanti. Tugas yang deadlinenya sudah lewat tidak ditampilkan di beranda (lihat **Riwayat tugas** di `/tugas`).

## Jadwal per tanggal, bukan per hari minggu

Jam kuliah sering bergeser dan metode bisa berubah, jadi setiap entri jadwal menyimpan tanggal, jam mulai/selesai, metode, dan dosen pengampu sesi itu:

- **Tatap muka** — wajib isi ruangan.
- **Online** — wajib isi tautan (URL) kelas.
- Catatan opsional untuk info seperti "kelas pengganti" atau "link aktif 10 menit sebelum mulai".
- Kalau mata kuliah punya lebih dari satu dosen, form jadwal menampilkan pilihan dosen pengampu; kalau hanya satu, dosen terisi otomatis.

## Data master mata kuliah

Kode, nama, dosen (wajib, bisa lebih dari satu untuk *team teaching*), dan SKS. Menghapus mata kuliah ikut menghapus jadwal dan tugasnya.

## Kelola tugas

Judul, mata kuliah, deskripsi opsional, dan deadline. Tugas tidak punya status — aplikasi ini untuk kelas bersama, bukan daftar tugas pribadi, jadi penanda "selesai" tidak bermakna. Tugas aktif diurutkan per deadline; yang deadlinenya sudah lewat masuk section **Riwayat tugas** di bagian bawah `/tugas`.

## Filter tugas per mata kuliah

Di `/tugas`, filter langsung jalan begitu pilihan dropdown berubah (butuh JavaScript; tanpa JS filter tidak diterapkan).

# 5. Alur kerja aplikasi

## 5.1 Tiga jenis data

Aplikasi hanya mengenal tiga jenis data, dan semuanya diisi lewat form biasa:

| Data | Isi | Contoh |
| --- | --- | --- |
| Mata kuliah | kode, nama, dosen (1 atau lebih), SKS | `IF305` — Pemrograman Web, 3 SKS |
| Jadwal | tanggal, jam, metode, ruangan/tautan, dosen sesi, catatan | Selasa 10.00–12.00, Online, dosen B |
| Tugas | judul, mata kuliah, deadline, deskripsi | "Laporan praktikum 3" — besok 23.59 |

## 5.2 Rantai data

Urutan pengisian selalu dari data master ke turunannya. Satu mata kuliah bisa punya banyak jadwal dan banyak tugas.

> **Mata kuliah** (data master) → **Jadwal** dan **Tugas** (menempel pada mata kuliah) → **Beranda** (membaca jadwal 7 hari ke depan + semua tugas aktif)

Konsekuensinya: jadwal dan tugas tidak bisa dibuat sebelum mata kuliahnya ada, dan menghapus mata kuliah akan menghapus seluruh jadwal serta tugas miliknya.

## 5.3 Alur satu kali penyiapan

Dilakukan sekali di awal semester, atau tiap kali ada mata kuliah baru.

1. **Tambah mata kuliah** di `/mata-kuliah` — kode, nama, dosen, SKS.
2. **Tambah jadwal** untuk tiap pertemuan yang sudah pasti, langsung dari kartu mata kuliah.
3. **Tambah tugas** di `/tugas` begitu dosen mengumumkan tenggat.

Setelah tiga langkah itu, beranda sudah bisa dipakai bersama; sisanya hanya pembaruan.

## 5.4 Alur harian

1. **Buka beranda** `/` — cek jadwal besok sampai 7 hari ke depan, lalu lihat tugas terdekat di sidebar.
2. **Ada perubahan?** Tambah entri jadwal baru (kelas pengganti, jam geser, sesi online) atau betulkan entri yang salah. Tidak ada template mingguan yang perlu disunting.
3. **Ada tugas baru?** Tambahkan di `/tugas` dengan deadline WITA.
4. **Tenggat lewat** — tugas berpindah sendiri ke **Riwayat tugas** di bawah `/tugas`; tidak ada yang perlu ditandai selesai.
5. **Cek menyeluruh** — buka `/tugas`, saring per mata kuliah bila perlu.

## 5.5 Aturan yang dijaga aplikasi

- **Jadwal per tanggal.** Tidak ada jadwal berulang; setiap sesi adalah baris sendiri, jadi kelas pengganti cukup ditambah, bukan menimpa jadwal lama.
- **Lokasi tidak bertentangan.** Kelas tatap muka menyimpan ruangan dan mengosongkan tautan; kelas online menyimpan tautan dan mengosongkan ruangan.
- **Dosen per sesi.** Daftar dosen mata kuliah disimpan sebagai array JSON; tiap entri jadwal menyimpan nama dosen pengampunya sendiri. Kalau mata kuliah hanya punya satu dosen, nama itu diisi otomatis.
- **Pengelompokan tugas murni dari deadline**, dibandingkan dengan waktu sekarang: lewat → Riwayat tugas, hari ini, besok, sampai akhir minggu ini, lalu Nanti.
- **Beranda hanya 7 hari.** Jadwal yang lebih jauh dari itu tetap tersimpan, hanya tidak ditampilkan di beranda.
- **Tanpa status tugas.** Satu tenggat untuk semua orang; tidak ada centang per orang.

# 6. Cara memakai aplikasi

## 6.1 Menambah mata kuliah

1. Buka `/mata-kuliah`, klik **+ Tambah mata kuliah**.
2. Isi kode (mis. `IF201`), nama, minimal satu dosen, dan SKS.
3. Untuk *team teaching*, klik **+ Tambah dosen** dan isi baris berikutnya; baris bisa dihapus lagi.
4. Simpan. Mata kuliah tampil sebagai kartu di `/mata-kuliah`.

## 6.2 Menambah jadwal

1. Di kartu mata kuliah pada `/mata-kuliah`, isi baris form jadwal:
   - tanggal kuliah (default besok),
   - jam mulai dan jam selesai,
   - metode: **Tatap muka** (isi ruangan) atau **Online** (isi tautan kelas),
   - dosen — hanya muncul kalau mata kuliah punya lebih dari satu dosen,
   - catatan bila perlu (mis. "kelas pengganti").
2. Klik **+ Jadwal**. Entri langsung tampil di bawah mata kuliah, dan di beranda kalau tanggalnya masuk 7 hari ke depan.

## 6.3 Menambah tugas

1. Buka `/tugas`, klik **+ Tambah tugas**.
2. Pilih mata kuliah, isi judul, deadline (WITA), dan deskripsi opsional.
3. Simpan. Tugas tanpa deskripsi tetap sah, dan setelah tersimpan kembali ke daftar dengan pesan sukses.

## 6.4 Membaca beranda

`/` menampilkan jadwal per hari (Besok, Lusa, …) beserta metode, ruangan/tautan, dosen, dan catatan; sidebar kanan menampilkan tugas terdekat. Tugas yang deadlinenya sudah lewat tidak muncul di sini.

## 6.5 Memantau semua tugas

`/tugas` menampilkan seluruh tugas: Hari ini, Besok, Minggu ini, Nanti, dan **Riwayat tugas** (deadline sudah lewat) di bagian paling bawah. Pilih mata kuliah di dropdown untuk menyaring — daftar langsung berubah tanpa tombol terapkan — dan tautan **Reset filter** mengembalikannya.

## 6.6 Memperbaiki atau menghapus data

- Tombol **Ubah** tersedia di tiap tugas dan mata kuliah.
- Jadwal dihapus lewat tombol **Hapus** pada baris jadwal.
- Menghapus mata kuliah sekaligus menghapus semua jadwal dan tugasnya, jadi pastikan itu memang yang diinginkan.

## 6.7 Ringkasan tombol

| Tombol | Letak | Fungsi |
| --- | --- | --- |
| **+ Tambah mata kuliah** | `/mata-kuliah` | Buka form mata kuliah baru |
| **+ Tambah dosen** | Form mata kuliah | Tambah baris dosen (*team teaching*) |
| **+ Jadwal** | Kartu mata kuliah | Simpan entri jadwal untuk tanggal tertentu |
| **+ Tambah tugas** | `/tugas` | Buka form tugas baru |
| **Ubah** | Tiap tugas dan mata kuliah | Buka form perubahan |
| **Hapus** | Tiap tugas, mata kuliah, dan baris jadwal | Hapus data |
| **Reset filter** | `/tugas` | Batalkan penyaringan mata kuliah |
| Ikon info di navbar | Semua halaman | Modal identitas penyusun, menutup sendiri setelah 6 detik |

# 7. Halaman

| URL | Isi |
| --- | --- |
| `/` | Beranda: papan jadwal 7 hari + daftar tugas |
| `/tugas` | Semua tugas, filter per mata kuliah |
| `/tugas/create`, `/tugas/{id}/edit` | Form tambah/ubah tugas |
| `/mata-kuliah` | Daftar mata kuliah + jadwal per tanggal, form tambah jadwal inline |
| `/mata-kuliah/create`, `/mata-kuliah/{id}/edit` | Form tambah/ubah mata kuliah (dosen bisa lebih dari satu baris) |

# 8. Tampilan

Gambar diambil dari aplikasi yang berjalan di `127.0.0.1:8000`; berkas aslinya ada di folder [`Screenshoot/`](../Screenshoot).

## Beranda

Jadwal 7 hari ke depan di kiri, tugas terdekat di kanan.

![Beranda KelasKita: papan jadwal dan daftar tugas](../Screenshoot/Screenshot%202026-12-12%20at%2002.53.08.png)

## Daftar tugas

Tugas dikelompokkan per jarak deadline, dengan filter mata kuliah di atas dan tombol Ubah/Hapus per tugas.

![Daftar tugas dengan filter mata kuliah](../Screenshoot/Screenshot%202026-12-12%20at%2002.53.12.png)

## Mata kuliah

Data master beserta jadwal per tanggal dan form tambah jadwal inline di tiap kartu.

![Halaman mata kuliah dengan jadwal dan form tambah jadwal](../Screenshoot/Screenshot%202026-12-12%20at%2002.53.15.png)

## Tambah tugas

Form kosong dan form terisi sebelum disimpan.

![Form tambah tugas kosong](../Screenshoot/Screenshot%202026-12-12%20at%2002.53.20.png)

![Form tambah tugas terisi](../Screenshoot/Screenshot%202026-12-12%20at%2002.54.28.png)

## Setelah tugas disimpan

Kembali ke daftar tugas dengan pesan sukses di atas.

![Daftar tugas setelah tugas berhasil ditambahkan](../Screenshoot/Screenshot%202026-12-12%20at%2002.54.40.png)

## Tambah mata kuliah

Form kosong, lalu form dengan dua dosen (*team teaching*) — baris dosen bisa ditambah dan dihapus.

![Form tambah mata kuliah kosong](../Screenshoot/Screenshot%202026-12-12%20at%2003.03.13.png)

![Form tambah mata kuliah dengan dua dosen](../Screenshoot/Screenshot%202026-12-12%20at%2003.04.03.png)

## Mata kuliah dengan dua dosen

Kalau mata kuliah punya lebih dari satu dosen, form jadwal menampilkan dropdown **Dosen**; mata kuliah dengan satu dosen tidak menampilkannya.

![Daftar mata kuliah dengan dropdown dosen pada form jadwal](../Screenshoot/Screenshot%202026-12-12%20at%2003.04.13.png)

# 9. Menjalankan sendiri

Prasyarat: PHP 8.3+, Composer, Node.js, dan SQLite (default) atau MySQL/MariaDB.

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

> Data demo di `database/seeders/DemoDataSeeder.php` memakai tanggal relatif terhadap hari ini, jadi jadwal dan tugasnya selalu terlihat "dekat". IF305 sengaja dibuat *team teaching* (dua dosen) sebagai contoh pemilihan dosen per sesi.

**Stack:** Laravel 13.46 (PHP 8.3+), Blade, Tailwind CSS v4 + Vite, SQLite/MySQL, PHPUnit 12.

# 10. Struktur dan skema data

## Berkas penting

```
app/Enums/MetodeKuliah.php          TatapMuka / Online + label & warna badge
app/Http/Controllers/               PapanJadwalController, TugasController, MataKuliahController
app/Http/Requests/                  MataKuliahRequest, JadwalKuliahRequest, StoreTugasRequest
app/Models/                         MataKuliah, JadwalKuliah, Tugas
app/Support/Tanggal.php             Label tanggal relatif & format panjang (WITA)
app/Support/GrupTugas.php           Pengelompokan tugas berdasarkan deadline
database/seeders/DemoDataSeeder.php Data demo
```

## Tabel

| Tabel | Kolom penting |
| --- | --- |
| `mata_kuliah` | `kode` (unik), `nama`, `dosen` (JSON array nama), `sks`, `warna` (default `#6366f1`) |
| `jadwal_kuliah` | `mata_kuliah_id`, `tanggal`, `jam_mulai`, `jam_selesai`, `metode`, `dosen` (nullable), `ruangan`, `tautan`, `catatan` |
| `tugas` | `mata_kuliah_id`, `judul`, `deskripsi`, `deadline` |

`mata_kuliah` → `jadwal_kuliah` (1:N) dan `tugas` (1:N), keduanya `cascadeOnDelete`. Dosen disimpan sebagai array di mata kuliah dan sebagai nama tunggal di tiap sesi jadwal, sehingga menghapus satu dosen dari mata kuliah tidak merusak jadwal lama.

# 11. Tes dan catatan

```bash
php artisan test
```

32 tes mencakup pengelompokan tanggal di beranda, urutan jam, tampilan online vs tatap muka, dosen wajib & *team teaching*, validasi jadwal dan tugas, filter mata kuliah, serta penghapusan berantai.

- **Tanpa autentikasi.** Siapa pun yang bisa membuka aplikasi bisa menambah, mengubah, dan menghapus data. Jangan taruh kredensial atau data sensitif di sini.
- Migrasi awal sempat diubah langsung saat pengembangan. Kalau punya database lama, jalankan `php artisan migrate:fresh --seed` — jangan `migrate` biasa.
- `database/*.sqlite` di-`.gitignore`.
- Setelah mengubah `resources/views/**`, jalankan `npm run build` agar kelas Tailwind baru ikut ter-compile (Tailwind v4 memindai saat build).

# 12. Identitas

| | |
| --- | --- |
| Nama | MOHAMAD NAZRIL R. DAUD |
| NIM | 531424083 |
| Kelas | D |
| Demo live | <https://kelaskita.arieldaud.com> |
