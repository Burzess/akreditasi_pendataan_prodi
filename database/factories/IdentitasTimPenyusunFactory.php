<?php

namespace Database\Factories;

use App\Models\IdentitasTimPenyusun;
use Illuminate\Database\Eloquent\Factories\Factory;

class IdentitasTimPenyusunFactory extends Factory
{
    protected $model = IdentitasTimPenyusun::class;

    public function definition()
    {
        return [
            'periode_id' => $this->faker->numberBetween(1, 10), // Sesuaikan dengan ID periode yang ada
            'nama' => $this->faker->name,
            'NIP' => $this->faker->unique()->numerify('NIP#####'),
            'jabatan' => $this->faker->word,
            'created_by' => $this->faker->numberBetween(1, 10), // Sesuaikan dengan ID pengguna yang ada
            'updated_by' => $this->faker->numberBetween(1, 10), // Sesuaikan dengan ID pengguna yang ada
        ];
    }
} 