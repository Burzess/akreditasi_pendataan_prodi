<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PenetapanTimPenyusun>
 */
class PenetapanTimPenyusunFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = \App\Models\PenetapanTimPenyusun::class;

    public function definition()
    {
        return [
            'nama_PIC' => $this->faker->name(),
            'surat_tugas' => 'Lampiran 2 Peraturan BAN-PT Nomor 8 2022 tentang IAPS Sarjana Infokom_Penyusunan LED.pdf',
            'kriteria' => $this->faker->sentence(),
        ];
    }
}
