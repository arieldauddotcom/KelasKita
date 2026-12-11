<?php

namespace Database\Seeders;

use App\Enums\MetodeKuliah;
use App\Models\JadwalKuliah;
use App\Models\MataKuliah;
use App\Models\Tugas;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $hariIni = CarbonImmutable::now()->startOfDay();

        $daftar = [
            [
                'kode' => 'IF201',
                'nama' => 'Struktur Data',
                'dosen' => ['Dr. Andi Saputra'],
                'sks' => 3,
                'warna' => '#6366f1',
                'jadwal' => [
                    [
                        'tanggal' => $hariIni->addDay(),
                        'jam_mulai' => '08:00',
                        'jam_selesai' => '09:40',
                        'metode' => MetodeKuliah::TatapMuka,
                        'ruangan' => 'Lab Komputer 1',
                    ],
                    [
                        'tanggal' => $hariIni->addDays(3),
                        'jam_mulai' => '10:00',
                        'jam_selesai' => '11:40',
                        'metode' => MetodeKuliah::Online,
                        'tautan' => 'https://meet.google.com/abc-defg-hij',
                        'catatan' => 'Kelas pengganti, link aktif 10 menit sebelum mulai',
                    ],
                ],
            ],
            [
                'kode' => 'IF305',
                'nama' => 'Basis Data Lanjut',
                'dosen' => ['Siti Rahmawati, M.Kom.', 'Ahmad Fauzi, M.T.'],
                'sks' => 3,
                'warna' => '#0ea5e9',
                'jadwal' => [
                    [
                        'tanggal' => $hariIni->addDays(2),
                        'jam_mulai' => '13:00',
                        'jam_selesai' => '14:40',
                        'metode' => MetodeKuliah::TatapMuka,
                        'dosen' => 'Siti Rahmawati, M.Kom.',
                        'ruangan' => 'Lab Basis Data',
                    ],
                    [
                        'tanggal' => $hariIni->addDays(5),
                        'jam_mulai' => '08:00',
                        'jam_selesai' => '09:40',
                        'metode' => MetodeKuliah::TatapMuka,
                        'dosen' => 'Ahmad Fauzi, M.T.',
                        'ruangan' => 'Ruang C.105',
                    ],
                ],
            ],
            [
                'kode' => 'IF412',
                'nama' => 'Pemrograman Web',
                'dosen' => ['Budi Hartono, S.Kom.'],
                'sks' => 4,
                'warna' => '#10b981',
                'jadwal' => [
                    [
                        'tanggal' => $hariIni->addDays(4),
                        'jam_mulai' => '15:00',
                        'jam_selesai' => '16:40',
                        'metode' => MetodeKuliah::Online,
                        'tautan' => 'https://zoom.us/j/9876543210',
                    ],
                    [
                        'tanggal' => $hariIni->addDays(6),
                        'jam_mulai' => '09:00',
                        'jam_selesai' => '11:30',
                        'metode' => MetodeKuliah::TatapMuka,
                        'ruangan' => 'Lab Multimedia',
                    ],
                ],
            ],
            [
                'kode' => 'A5',
                'nama' => 'Data Pengelolaan Jaringan',
                'dosen' => ['Fulan', 'Usman'],
                'sks' => 3,
                'warna' => '#6366f1',
                'jadwal' => [],
            ],
        ];

        $mataKuliah = collect($daftar)->mapWithKeys(function (array $data) {
            $jadwal = $data['jadwal'];
            unset($data['jadwal']);

            $mataKuliah = MataKuliah::create($data);

            foreach ($jadwal as $entri) {
                JadwalKuliah::create([...$entri, 'mata_kuliah_id' => $mataKuliah->id]);
            }

            return [$mataKuliah->kode => $mataKuliah];
        });

        $tugas = [
            [
                'kode' => 'IF201',
                'judul' => 'Implementasi Binary Search Tree',
                'deskripsi' => 'Buat program BST dengan operasi insert, delete, dan traversal in-order.',
                'deadline' => $hariIni->subDays(2)->setTime(23, 59),
            ],
            [
                'kode' => 'IF305',
                'judul' => 'Normalisasi Skema Inventaris',
                'deskripsi' => 'Normalisasi sampai 3NF dan buat diagram relasinya.',
                'deadline' => $hariIni->setTime(21, 0),
            ],
            [
                'kode' => 'IF412',
                'judul' => 'Landing Page Portfolio',
                'deskripsi' => 'Halaman responsif dengan HTML dan Tailwind CSS.',
                'deadline' => $hariIni->addDay()->setTime(23, 59),
            ],
            [
                'kode' => 'IF201',
                'judul' => 'Latihan Kompleksitas Algoritma',
                'deskripsi' => 'Analisis notasi Big-O untuk 10 algoritma sorting.',
                'deadline' => $hariIni->addDays(4)->setTime(23, 59),
            ],
            [
                'kode' => 'IF305',
                'judul' => 'Kuis Query Lanjutan',
                'deadline' => $hariIni->addDays(9)->setTime(9, 0),
            ],
            [
                'kode' => 'IF412',
                'judul' => 'Setup Repository Proyek Akhir',
                'deadline' => $hariIni->subDays(5)->setTime(23, 59),
            ],
        ];

        foreach ($tugas as $entri) {
            $mataKuliahTugas = $mataKuliah[$entri['kode']];
            unset($entri['kode']);

            Tugas::create([...$entri, 'mata_kuliah_id' => $mataKuliahTugas->id]);
        }
    }
}
