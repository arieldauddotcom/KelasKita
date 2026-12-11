<?php

namespace Database\Factories;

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

        return [
            'mata_kuliah_id' => MataKuliah::factory(),
            'hari' => $this->faker->numberBetween(1, 5),
            'jam_mulai' => sprintf('%02d:00', $mulai),
            'jam_selesai' => sprintf('%02d:40', $mulai + 1),
            'ruangan' => 'Ruang '.$this->faker->numberBetween(1, 5).'.'.str_pad((string) $this->faker->numberBetween(1, 20), 3, '0', STR_PAD_LEFT),
        ];
    }
}
