<?php

namespace Tests\Feature;

use App\Enums\MetodeKuliah;
use App\Models\JadwalKuliah;
use App\Models\MataKuliah;
use App\Models\Tugas;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PapanJadwalTest extends TestCase
{
    use RefreshDatabase;

    private CarbonImmutable $sekarang;

    protected function setUp(): void
    {
        parent::setUp();

        $this->sekarang = CarbonImmutable::parse('2026-12-11 09:00:00', 'Asia/Makassar');
        $this->travelTo($this->sekarang);
    }

    public function test_papan_menampilkan_kuliah_besok_dan_lusa(): void
    {
        $mk = MataKuliah::factory()->create(['kode' => 'IF201', 'nama' => 'Struktur Data']);

        JadwalKuliah::factory()->create([
            'mata_kuliah_id' => $mk->id,
            'tanggal' => $this->sekarang->addDay()->toDateString(),
            'jam_mulai' => '08:00',
            'jam_selesai' => '09:40',
        ]);

        JadwalKuliah::factory()->create([
            'mata_kuliah_id' => $mk->id,
            'tanggal' => $this->sekarang->addDays(2)->toDateString(),
            'jam_mulai' => '10:00',
            'jam_selesai' => '11:40',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['Besok', 'Lusa'])
            ->assertSee('Struktur Data');
    }

    public function test_papan_dimulai_dari_besok_bukan_hari_ini(): void
    {
        $mk = MataKuliah::factory()->create(['nama' => 'Algoritma']);

        JadwalKuliah::factory()->create([
            'mata_kuliah_id' => $mk->id,
            'tanggal' => $this->sekarang->toDateString(),
        ]);

        JadwalKuliah::factory()->create([
            'mata_kuliah_id' => MataKuliah::factory()->create(['nama' => 'Jaringan'])->id,
            'tanggal' => $this->sekarang->addDays(7)->toDateString(),
        ]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Hari ini')
            ->assertDontSee('Algoritma')
            ->assertSee('7 hari lagi')
            ->assertSee('Jaringan');
    }

    public function test_jadwal_diurutkan_berdasarkan_jam_mulai(): void
    {
        $mk = MataKuliah::factory()->create(['nama' => 'Basis Data']);
        $tanggal = $this->sekarang->addDay()->toDateString();

        JadwalKuliah::factory()->create([
            'mata_kuliah_id' => $mk->id,
            'tanggal' => $tanggal,
            'jam_mulai' => '13:00',
            'jam_selesai' => '14:40',
        ]);

        JadwalKuliah::factory()->create([
            'mata_kuliah_id' => $mk->id,
            'tanggal' => $tanggal,
            'jam_mulai' => '08:00',
            'jam_selesai' => '09:40',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['08:00', '13:00']);
    }

    public function test_kelas_online_menampilkan_tautan_dan_kelas_offline_menampilkan_ruangan(): void
    {
        $mk = MataKuliah::factory()->create(['nama' => 'Pemrograman Web']);

        JadwalKuliah::factory()->create([
            'mata_kuliah_id' => $mk->id,
            'tanggal' => $this->sekarang->addDay()->toDateString(),
            'jam_mulai' => '08:00',
            'jam_selesai' => '09:40',
            'metode' => MetodeKuliah::Online,
            'ruangan' => null,
            'tautan' => 'https://meet.google.com/xyz-abcd',
        ]);

        JadwalKuliah::factory()->create([
            'mata_kuliah_id' => MataKuliah::factory()->create(['nama' => 'Struktur Data'])->id,
            'tanggal' => $this->sekarang->addDay()->toDateString(),
            'jam_mulai' => '10:00',
            'jam_selesai' => '11:40',
            'metode' => MetodeKuliah::TatapMuka,
            'ruangan' => 'Lab Komputer 1',
            'tautan' => null,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Online')
            ->assertSee('Tatap muka')
            ->assertSee('https://meet.google.com/xyz-abcd', false)
            ->assertSee('Lab Komputer 1');
    }

    public function test_papan_menampilkan_kondisi_kosong(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Belum ada jadwal kuliah')
            ->assertSee('Belum ada tugas aktif');
    }

    public function test_beranda_juga_menampilkan_tugas_aktif(): void
    {
        $mk = MataKuliah::factory()->create(['kode' => 'IF201', 'nama' => 'Struktur Data']);

        Tugas::factory()->create([
            'mata_kuliah_id' => $mk->id,
            'judul' => 'Tugas Mendesak',
            'deadline' => now()->addDay(),
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Tugas')
            ->assertSee('Tugas Mendesak')
            ->assertSeeInOrder(['Besok', 'Tugas Mendesak']);
    }

    public function test_beranda_tidak_menampilkan_tugas_yang_tenggatnya_lewat(): void
    {
        $mk = MataKuliah::factory()->create(['kode' => 'IF201', 'nama' => 'Struktur Data']);

        Tugas::factory()->create([
            'mata_kuliah_id' => $mk->id,
            'judul' => 'Tugas Kemarin',
            'deadline' => now()->subDay(),
        ]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Riwayat tugas')
            ->assertDontSee('Tugas Kemarin');

        $this->get('/tugas')
            ->assertOk()
            ->assertSee('Riwayat tugas')
            ->assertSee('Tugas Kemarin');
    }
}
