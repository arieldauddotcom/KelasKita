<?php

namespace Database\Factories;

use App\Enums\MetodeKuliah;
use App\Models\JadwalKuliah;
use App\Models\MataKuliah;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JadwalKuliah>
 */
class JadwalKuliahFactory extends Factory
{
    protected $model = JadwalKuliah::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $mulai = $this->faker->numberBetween(7, 15);
        $online = $this->faker->boolean(30);

        return [
            'mata_kuliah_id' => MataKuliah::factory(),
            'tanggal' => now()->addDays($this->faker->numberBetween(1, 6))->toDateString(),
            'jam_mulai' => sprintf('%02d:00', $mulai),
            'jam_selesai' => sprintf('%02d:40', $mulai + 1),
            'metode' => $online ? MetodeKuliah::Online : MetodeKuliah::TatapMuka,
            'ruangan' => $online ? null : 'Ruang '.$this->faker->numberBetween(1, 5).'.'.str_pad((string) $this->faker->numberBetween(1, 20), 3, '0', STR_PAD_LEFT),
            'tautan' => $online ? 'https://meet.example.com/'.$this->faker->slug(2) : null,
            'catatan' => null,
        ];
    }
}
