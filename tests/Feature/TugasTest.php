<?php

namespace Tests\Feature;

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
        ]);
        Tugas::factory()->create([
            'mata_kuliah_id' => $mk->id,
            'judul' => 'Tugas Sekarang',
            'deadline' => now()->addHour(),
        ]);
        Tugas::factory()->create([
            'mata_kuliah_id' => $mk->id,
            'judul' => 'Tugas Esok',
            'deadline' => now()->addDay(),
        ]);

        $this->get('/tugas')
            ->assertOk()
            ->assertSeeInOrder([
                'Tenggat lewat',
                'Tugas Lewat',
                'Hari ini',
                'Tugas Sekarang',
                'Besok',
                'Tugas Esok',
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
        ])->assertRedirect(route('tugas.index'));

        $this->assertDatabaseHas('tugas', [
            'mata_kuliah_id' => $mk->id,
            'judul' => 'Laporan Praktikum',
        ]);
    }

    public function test_tugas_baru_wajib_divalidasi(): void
    {
        $this->post('/tugas', [])
            ->assertSessionHasErrors(['mata_kuliah_id', 'judul', 'deadline']);
    }

    public function test_tugas_bisa_diperbarui(): void
    {
        $tugas = Tugas::factory()->create(['judul' => 'Judul Lama']);

        $this->put("/tugas/{$tugas->id}", [
            'mata_kuliah_id' => $tugas->mata_kuliah_id,
            'judul' => 'Judul Baru',
            'deadline' => '2026-12-20T10:00',
        ])->assertRedirect(route('tugas.index'));

        $this->assertSame('Judul Baru', $tugas->fresh()->judul);
    }

    public function test_tugas_bisa_dihapus(): void
    {
        $tugas = Tugas::factory()->create();

        $this->delete("/tugas/{$tugas->id}")
            ->assertRedirect(route('tugas.index'));

        $this->assertDatabaseMissing('tugas', ['id' => $tugas->id]);
    }

    public function test_filter_mata_kuliah_menyaring_daftar(): void
    {
        $if201 = MataKuliah::factory()->create(['kode' => 'IF201']);
        $if305 = MataKuliah::factory()->create(['kode' => 'IF305']);

        Tugas::factory()->create(['mata_kuliah_id' => $if201->id, 'judul' => 'Tugas Cloud']);
        Tugas::factory()->create(['mata_kuliah_id' => $if305->id, 'judul' => 'Tugas Database']);

        $this->get("/tugas?mata_kuliah={$if305->id}")
            ->assertOk()
            ->assertSee('Tugas Database')
            ->assertDontSee('Tugas Cloud');
    }
}
