<?php

namespace Tests\Feature;

use App\Enums\StatusTugas;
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
            'hari' => $this->sekarang->addDay()->dayOfWeekIso,
            'jam_mulai' => '08:00',
            'jam_selesai' => '09:40',
        ]);

        JadwalKuliah::factory()->create([
            'mata_kuliah_id' => $mk->id,
            'hari' => $this->sekarang->addDays(2)->dayOfWeekIso,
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
            'hari' => $this->sekarang->dayOfWeekIso,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Hari ini')
            ->assertDontSee('Besok')
            ->assertSee('7 hari lagi')
            ->assertSee('Algoritma');
    }

    public function test_jadwal_diurutkan_berdasarkan_jam_mulai(): void
    {
        $mk = MataKuliah::factory()->create(['nama' => 'Basis Data']);
        $hari = $this->sekarang->addDay()->dayOfWeekIso;

        JadwalKuliah::factory()->create([
            'mata_kuliah_id' => $mk->id,
            'hari' => $hari,
            'jam_mulai' => '13:00',
            'jam_selesai' => '14:40',
        ]);

        JadwalKuliah::factory()->create([
            'mata_kuliah_id' => $mk->id,
            'hari' => $hari,
            'jam_mulai' => '08:00',
            'jam_selesai' => '09:40',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['08:00', '13:00']);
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
            'status' => StatusTugas::Belum,
        ]);

        Tugas::factory()->create([
            'mata_kuliah_id' => $mk->id,
            'judul' => 'Tugas Beres',
            'deadline' => now()->subDay(),
            'status' => StatusTugas::Selesai,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Tugas')
            ->assertSee('Tugas Mendesak')
            ->assertSeeInOrder(['Besok', 'Tugas Mendesak'])
            ->assertDontSee('Tugas Beres');
    }
}
