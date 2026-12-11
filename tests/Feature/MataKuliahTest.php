<?php

namespace Tests\Feature;

use App\Enums\MetodeKuliah;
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
            'dosen' => ['Dr. Andi'],
            'sks' => 3,
        ])->assertRedirect(route('mata-kuliah.index'));

        $this->assertDatabaseHas('mata_kuliah', ['kode' => 'IF201']);
    }

    public function test_dosen_wajib_diisi_dan_bisa_lebih_dari_satu(): void
    {
        $this->post('/mata-kuliah', [
            'kode' => 'IF201',
            'nama' => 'Struktur Data',
        ])->assertSessionHasErrors('dosen');

        $this->assertDatabaseCount('mata_kuliah', 0);

        $this->post('/mata-kuliah', [
            'kode' => 'IF305',
            'nama' => 'Basis Data Lanjut',
            'dosen' => ['Siti Rahmawati', 'Ahmad Fauzi'],
        ])->assertRedirect(route('mata-kuliah.index'));

        $mk = MataKuliah::sole();

        $this->assertSame(['Siti Rahmawati', 'Ahmad Fauzi'], $mk->daftarDosen());
        $this->assertSame('Siti Rahmawati, Ahmad Fauzi', $mk->labelDosen());
    }

    public function test_jadwal_wajib_pilih_dosen_saat_dosen_lebih_dari_satu(): void
    {
        $mk = MataKuliah::factory()->create(['dosen' => ['Siti Rahmawati', 'Ahmad Fauzi']]);

        $this->post("/mata-kuliah/{$mk->id}/jadwal", [
            'tanggal' => now()->addDay()->toDateString(),
            'jam_mulai' => '08:00',
            'jam_selesai' => '09:40',
            'metode' => 'tatap-muka',
            'ruangan' => 'Lab 1',
        ])->assertSessionHasErrors('dosen');

        $this->post("/mata-kuliah/{$mk->id}/jadwal", [
            'tanggal' => now()->addDay()->toDateString(),
            'jam_mulai' => '08:00',
            'jam_selesai' => '09:40',
            'metode' => 'tatap-muka',
            'ruangan' => 'Lab 1',
            'dosen' => 'Ahmad Fauzi',
        ])->assertRedirect();

        $this->assertSame('Ahmad Fauzi', JadwalKuliah::sole()->dosen);
    }

    public function test_jadwal_dengan_satu_dosen_langsung_memakai_dosen_itu(): void
    {
        $mk = MataKuliah::factory()->create(['dosen' => ['Dr. Andi']]);

        $this->post("/mata-kuliah/{$mk->id}/jadwal", [
            'tanggal' => now()->addDay()->toDateString(),
            'jam_mulai' => '08:00',
            'jam_selesai' => '09:40',
            'metode' => 'tatap-muka',
            'ruangan' => 'Lab 1',
        ])->assertRedirect();

        $this->assertSame('Dr. Andi', JadwalKuliah::sole()->dosen);
    }

    public function test_kode_mata_kuliah_harus_unik(): void
    {
        MataKuliah::factory()->create(['kode' => 'IF201']);

        $this->post('/mata-kuliah', [
            'kode' => 'IF201',
            'nama' => 'Struktur Data',
            'dosen' => ['Dr. Andi'],
        ])->assertSessionHasErrors('kode');
    }

    public function test_mata_kuliah_bisa_diperbarui(): void
    {
        $mk = MataKuliah::factory()->create(['nama' => 'Nama Lama']);

        $this->put("/mata-kuliah/{$mk->id}", [
            'kode' => $mk->kode,
            'nama' => 'Nama Baru',
            'dosen' => ['Dr. Andi'],
        ])->assertRedirect(route('mata-kuliah.index'));

        $this->assertSame('Nama Baru', $mk->fresh()->nama);
    }

    public function test_jadwal_tatap_muka_bisa_ditambahkan(): void
    {
        $mk = MataKuliah::factory()->create();
        $tanggal = now()->addDays(2)->toDateString();

        $this->post("/mata-kuliah/{$mk->id}/jadwal", [
            'tanggal' => $tanggal,
            'jam_mulai' => '08:00',
            'jam_selesai' => '09:40',
            'metode' => 'tatap-muka',
            'ruangan' => 'Lab 1',
        ])->assertRedirect();

        $jadwal = JadwalKuliah::sole();

        $this->assertSame($tanggal, $jadwal->tanggal->toDateString());
        $this->assertSame(MetodeKuliah::TatapMuka, $jadwal->metode);
        $this->assertSame('Lab 1', $jadwal->ruangan);
        $this->assertNull($jadwal->tautan);
    }

    public function test_jadwal_online_bisa_ditambahkan_dengan_tautan(): void
    {
        $mk = MataKuliah::factory()->create();

        $this->post("/mata-kuliah/{$mk->id}/jadwal", [
            'tanggal' => now()->addDay()->toDateString(),
            'jam_mulai' => '13:00',
            'jam_selesai' => '14:40',
            'metode' => 'online',
            'tautan' => 'https://meet.google.com/abc-defg-hij',
            'ruangan' => 'Ruangan yang tidak dipakai',
            'catatan' => 'Kelas pengganti',
        ])->assertRedirect();

        $jadwal = JadwalKuliah::sole();

        $this->assertSame(MetodeKuliah::Online, $jadwal->metode);
        $this->assertSame('https://meet.google.com/abc-defg-hij', $jadwal->tautan);
        $this->assertNull($jadwal->ruangan);
        $this->assertSame('Kelas pengganti', $jadwal->catatan);
    }

    public function test_ruangan_wajib_untuk_kelas_tatap_muka(): void
    {
        $mk = MataKuliah::factory()->create();

        $this->post("/mata-kuliah/{$mk->id}/jadwal", [
            'tanggal' => now()->addDay()->toDateString(),
            'jam_mulai' => '08:00',
            'jam_selesai' => '09:40',
            'metode' => 'tatap-muka',
        ])->assertSessionHasErrors('ruangan');

        $this->assertDatabaseCount('jadwal_kuliah', 0);
    }

    public function test_tautan_wajib_dan_harus_url_valid_untuk_kelas_online(): void
    {
        $mk = MataKuliah::factory()->create();

        $this->post("/mata-kuliah/{$mk->id}/jadwal", [
            'tanggal' => now()->addDay()->toDateString(),
            'jam_mulai' => '08:00',
            'jam_selesai' => '09:40',
            'metode' => 'online',
        ])->assertSessionHasErrors('tautan');

        $this->post("/mata-kuliah/{$mk->id}/jadwal", [
            'tanggal' => now()->addDay()->toDateString(),
            'jam_mulai' => '08:00',
            'jam_selesai' => '09:40',
            'metode' => 'online',
            'tautan' => 'bukan-url',
        ])->assertSessionHasErrors('tautan');

        $this->assertDatabaseCount('jadwal_kuliah', 0);
    }

    public function test_tanggal_dan_jam_selesai_divalidasi(): void
    {
        $mk = MataKuliah::factory()->create();

        $this->post("/mata-kuliah/{$mk->id}/jadwal", [
            'jam_mulai' => '10:00',
            'jam_selesai' => '09:00',
            'metode' => 'tatap-muka',
            'ruangan' => 'Lab 1',
        ])->assertSessionHasErrors(['tanggal', 'jam_selesai']);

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
