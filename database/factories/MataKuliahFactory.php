<?php

namespace Database\Factories;

use App\Models\MataKuliah;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MataKuliah>
 */
class MataKuliahFactory extends Factory
{
    protected $model = MataKuliah::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode' => strtoupper($this->faker->unique()->bothify('??###')),
            'nama' => 'Mata Kuliah '.$this->faker->unique()->words(2, true),
            'dosen' => [$this->faker->name()],
            'sks' => $this->faker->numberBetween(2, 4),
            'warna' => $this->faker->randomElement(['#6366f1', '#0ea5e9', '#f97316', '#10b981', '#ec4899']),
        ];
    }
}
