<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PembagianTugas>
 */
class PembagianTugasFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = \App\Models\PembagianTugas::class;

    public function definition()
    {
        return [
            'nama_PIC' => $this->faker->name(),
            'nama_anggota'=> $this->faker->name(),
            'kriteria_tugas' => $this->faker->sentence(),
            // 'created_by' => $this->faker->name(),
            // 'updated_by' => $this->faker->name()
        ];
    }
}
