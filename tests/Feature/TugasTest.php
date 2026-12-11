<?php

namespace Tests\Feature;

use App\Enums\StatusTugas;
use App\Models\MataKuliah;
use App\Models\Tugas;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TugasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(CarbonImmutable::parse('2026-12-11 09:00:00', 'Asia/Makassar'));
    }

    public function test_daftar_tugas_dikelompokkan_berdasarkan_deadline(): void
    {
        $mk = MataKuliah::factory()->create(['kode' => 'IF201', 'nama' => 'Struktur Data']);

        Tugas::factory()->create([
            'mata_kuliah_id' => $mk->id,
            'judul' => 'Tugas Lewat',
            'deadline' => now()->subDay(),
            'status' => StatusTugas::Belum,
        ]);
        Tugas::factory()->create([
            'mata_kuliah_id' => $mk->id,
            'judul' => 'Tugas Sekarang',
            'deadline' => now()->addHour(),
            'status' => StatusTugas::Belum,
        ]);
        Tugas::factory()->create([
            'mata_kuliah_id' => $mk->id,
            'judul' => 'Tugas Esok',
            'deadline' => now()->addDay(),
            'status' => StatusTugas::Belum,
        ]);
        Tugas::factory()->create([
            'mata_kuliah_id' => $mk->id,
            'judul' => 'Tugas Tuntas',
            'deadline' => now()->subDays(3),
            'status' => StatusTugas::Selesai,
        ]);

        $this->get('/tugas')
            ->assertOk()
            ->assertSeeInOrder([
                'Terlambat',
                'Tugas Lewat',
                'Hari ini',
                'Tugas Sekarang',
                'Besok',
                'Tugas Esok',
                'Tugas Tuntas',
            ]);
    }

    public function test_tugas_baru_bisa_disimpan(): void
    {
        $mk = MataKuliah::factory()->create();

        $this->post('/tugas', [
            'mata_kuliah_id' => $mk->id,
            'judul' => 'Laporan Praktikum',
            'deskripsi' => 'Kumpulkan dalam format PDF.',
            'deadline' => '2026-12-15T23:59',
            'status' => 'belum',
        ])->assertRedirect(route('tugas.index'));

        $this->assertDatabaseHas('tugas', [
            'mata_kuliah_id' => $mk->id,
            'judul' => 'Laporan Praktikum',
        ]);
    }

    public function test_tugas_baru_wajib_divalidasi(): void
    {
        $this->post('/tugas', [])
            ->assertSessionHasErrors(['mata_kuliah_id', 'judul', 'deadline', 'status']);
    }

    public function test_tugas_bisa_diperbarui(): void
    {
        $tugas = Tugas::factory()->create(['judul' => 'Judul Lama']);

        $this->put("/tugas/{$tugas->id}", [
            'mata_kuliah_id' => $tugas->mata_kuliah_id,
            'judul' => 'Judul Baru',
            'deadline' => '2026-12-20T10:00',
            'status' => 'proses',
        ])->assertRedirect(route('tugas.index'));

        $tugas->refresh();

        $this->assertSame('Judul Baru', $tugas->judul);
        $this->assertSame(StatusTugas::Proses, $tugas->status);
    }

    public function test_status_tugas_bisa_diubah_cepat(): void
    {
        $tugas = Tugas::factory()->create(['status' => StatusTugas::Belum]);

        $this->patch("/tugas/{$tugas->id}/status", ['status' => 'selesai'])
            ->assertRedirect();

        $this->assertSame(StatusTugas::Selesai, $tugas->fresh()->status);
    }

    public function test_tugas_bisa_dihapus(): void
    {
        $tugas = Tugas::factory()->create();

        $this->delete("/tugas/{$tugas->id}")
            ->assertRedirect(route('tugas.index'));

        $this->assertDatabaseMissing('tugas', ['id' => $tugas->id]);
    }

    public function test_filter_status_menyaring_daftar(): void
    {
        $mk = MataKuliah::factory()->create();

        Tugas::factory()->create([
            'mata_kuliah_id' => $mk->id,
            'judul' => 'Masih Berjalan',
            'status' => StatusTugas::Belum,
        ]);
        Tugas::factory()->create([
            'mata_kuliah_id' => $mk->id,
            'judul' => 'Sudah Tuntas',
            'status' => StatusTugas::Selesai,
        ]);

        $this->get('/tugas?status=selesai')
            ->assertOk()
            ->assertSee('Sudah Tuntas')
            ->assertDontSee('Masih Berjalan');
    }
}
