<?php

namespace Tests\Feature;

use App\Models\JadwalKuliah;
use App\Models\MataKuliah;
use App\Models\Tugas;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MataKuliahTest extends TestCase
{
    use RefreshDatabase;

    public function test_mata_kuliah_bisa_ditambahkan(): void
    {
        $this->post('/mata-kuliah', [
            'kode' => 'IF201',
            'nama' => 'Struktur Data',
            'dosen' => 'Dr. Andi',
            'sks' => 3,
            'warna' => '#6366f1',
        ])->assertRedirect(route('mata-kuliah.index'));

        $this->assertDatabaseHas('mata_kuliah', ['kode' => 'IF201']);
    }

    public function test_kode_mata_kuliah_harus_unik(): void
    {
        MataKuliah::factory()->create(['kode' => 'IF201']);

        $this->post('/mata-kuliah', [
            'kode' => 'IF201',
            'nama' => 'Struktur Data',
            'warna' => '#6366f1',
        ])->assertSessionHasErrors('kode');
    }

    public function test_mata_kuliah_bisa_diperbarui(): void
    {
        $mk = MataKuliah::factory()->create(['nama' => 'Nama Lama']);

        $this->put("/mata-kuliah/{$mk->id}", [
            'kode' => $mk->kode,
            'nama' => 'Nama Baru',
            'warna' => '#0ea5e9',
        ])->assertRedirect(route('mata-kuliah.index'));

        $this->assertSame('Nama Baru', $mk->fresh()->nama);
    }

    public function test_jadwal_bisa_ditambahkan(): void
    {
        $mk = MataKuliah::factory()->create();

        $this->post("/mata-kuliah/{$mk->id}/jadwal", [
            'hari' => 1,
            'jam_mulai' => '08:00',
            'jam_selesai' => '09:40',
            'ruangan' => 'Lab 1',
        ])->assertRedirect();

        $this->assertDatabaseHas('jadwal_kuliah', [
            'mata_kuliah_id' => $mk->id,
            'hari' => 1,
            'ruangan' => 'Lab 1',
        ]);
    }

    public function test_jam_selesai_harus_setelah_jam_mulai(): void
    {
        $mk = MataKuliah::factory()->create();

        $this->post("/mata-kuliah/{$mk->id}/jadwal", [
            'hari' => 1,
            'jam_mulai' => '10:00',
            'jam_selesai' => '09:00',
        ])->assertSessionHasErrors('jam_selesai');

        $this->assertDatabaseCount('jadwal_kuliah', 0);
    }

    public function test_jadwal_bisa_dihapus(): void
    {
        $jadwal = JadwalKuliah::factory()->create();

        $this->delete("/mata-kuliah/{$jadwal->mata_kuliah_id}/jadwal/{$jadwal->id}")
            ->assertRedirect();

        $this->assertDatabaseMissing('jadwal_kuliah', ['id' => $jadwal->id]);
    }

    public function test_jadwal_dari_mata_kuliah_lain_tidak_bisa_dihapus_lewat_url_lain(): void
    {
        $jadwal = JadwalKuliah::factory()->create();
        $lain = MataKuliah::factory()->create();

        $this->delete("/mata-kuliah/{$lain->id}/jadwal/{$jadwal->id}")
            ->assertNotFound();

        $this->assertDatabaseHas('jadwal_kuliah', ['id' => $jadwal->id]);
    }

    public function test_menghapus_mata_kuliah_ikut_menghapus_jadwal_dan_tugas(): void
    {
        $mk = MataKuliah::factory()->create();
        $jadwal = JadwalKuliah::factory()->create(['mata_kuliah_id' => $mk->id]);
        $tugas = Tugas::factory()->create(['mata_kuliah_id' => $mk->id]);

        $this->delete("/mata-kuliah/{$mk->id}")->assertRedirect();

        $this->assertDatabaseMissing('mata_kuliah', ['id' => $mk->id]);
        $this->assertDatabaseMissing('jadwal_kuliah', ['id' => $jadwal->id]);
        $this->assertDatabaseMissing('tugas', ['id' => $tugas->id]);
    }
}
