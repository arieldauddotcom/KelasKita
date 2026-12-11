<?php

namespace Database\Seeders;

use App\Enums\StatusTugas;
use App\Models\JadwalKuliah;
use App\Models\MataKuliah;
use App\Models\Tugas;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $daftar = [
            [
                'kode' => 'IF201',
                'nama' => 'Struktur Data',
                'dosen' => 'Dr. Andi Saputra',
                'sks' => 3,
                'warna' => '#6366f1',
                'jadwal' => [
                    ['hari' => 1, 'jam_mulai' => '08:00', 'jam_selesai' => '09:40', 'ruangan' => 'Lab Komputer 1'],
                    ['hari' => 3, 'jam_mulai' => '10:00', 'jam_selesai' => '11:40', 'ruangan' => 'Ruang B.201'],
                ],
            ],
            [
                'kode' => 'IF305',
                'nama' => 'Basis Data Lanjut',
                'dosen' => 'Siti Rahmawati, M.Kom.',
                'sks' => 3,
                'warna' => '#0ea5e9',
                'jadwal' => [
                    ['hari' => 2, 'jam_mulai' => '13:00', 'jam_selesai' => '14:40', 'ruangan' => 'Lab Basis Data'],
                    ['hari' => 4, 'jam_mulai' => '08:00', 'jam_selesai' => '09:40', 'ruangan' => 'Ruang C.105'],
                ],
            ],
            [
                'kode' => 'IF412',
                'nama' => 'Pemrograman Web',
                'dosen' => 'Budi Hartono, S.Kom.',
                'sks' => 4,
                'warna' => '#10b981',
                'jadwal' => [
                    ['hari' => 3, 'jam_mulai' => '15:00', 'jam_selesai' => '16:40', 'ruangan' => 'Lab Multimedia'],
                    ['hari' => 5, 'jam_mulai' => '09:00', 'jam_selesai' => '11:30', 'ruangan' => 'Lab Komputer 2'],
                ],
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

        $hariIni = CarbonImmutable::now()->startOfDay();

        $tugas = [
            [
                'kode' => 'IF201',
                'judul' => 'Implementasi Binary Search Tree',
                'deskripsi' => 'Buat program BST dengan operasi insert, delete, dan traversal in-order.',
                'deadline' => $hariIni->subDays(2)->setTime(23, 59),
                'status' => StatusTugas::Belum,
            ],
            [
                'kode' => 'IF305',
                'judul' => 'Normalisasi Skema Inventaris',
                'deskripsi' => 'Normalisasi sampai 3NF dan buat diagram relasinya.',
                'deadline' => $hariIni->setTime(21, 0),
                'status' => StatusTugas::Proses,
            ],
            [
                'kode' => 'IF412',
                'judul' => 'Landing Page Portfolio',
                'deskripsi' => 'Halaman responsif dengan HTML dan Tailwind CSS.',
                'deadline' => $hariIni->addDay()->setTime(23, 59),
                'status' => StatusTugas::Belum,
            ],
            [
                'kode' => 'IF201',
                'judul' => 'Latihan Kompleksitas Algoritma',
                'deskripsi' => 'Analisis notasi Big-O untuk 10 algoritma sorting.',
                'deadline' => $hariIni->addDays(4)->setTime(23, 59),
                'status' => StatusTugas::Belum,
            ],
            [
                'kode' => 'IF305',
                'judul' => 'Kuis Query Lanjutan',
                'deadline' => $hariIni->addDays(9)->setTime(9, 0),
                'status' => StatusTugas::Belum,
            ],
            [
                'kode' => 'IF412',
                'judul' => 'Setup Repository Proyek Akhir',
                'deadline' => $hariIni->subDays(5)->setTime(23, 59),
                'status' => StatusTugas::Selesai,
            ],
        ];

        foreach ($tugas as $entri) {
            $mataKuliahTugas = $mataKuliah[$entri['kode']];
            unset($entri['kode']);

            Tugas::create([...$entri, 'mata_kuliah_id' => $mataKuliahTugas->id]);
        }
    }
}
