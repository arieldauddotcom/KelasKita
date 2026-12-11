<?php

namespace Database\Factories;

use App\Enums\StatusTugas;
use App\Models\MataKuliah;
use App\Models\Tugas;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tugas>
 */
class TugasFactory extends Factory
{
    protected $model = Tugas::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'mata_kuliah_id' => MataKuliah::factory(),
            'judul' => ucfirst($this->faker->sentence(4)),
            'deskripsi' => $this->faker->paragraph(),
            'deadline' => CarbonImmutable::now()->addDays($this->faker->numberBetween(0, 14))->setTime(23, 59),
            'status' => StatusTugas::Belum,
        ];
    }

    public function selesai(): static
    {
        return $this->state(fn () => ['status' => StatusTugas::Selesai]);
    }

    public function terlambat(): static
    {
        return $this->state(fn () => [
            'deadline' => CarbonImmutable::now()->subDays(2)->setTime(23, 59),
            'status' => StatusTugas::Belum,
        ]);
    }
}
