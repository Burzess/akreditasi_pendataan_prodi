<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\IdentitasTimPenyusun;

class IdentitasTimPenyusunSeeder extends Seeder
{
    public function run()
    {
        IdentitasTimPenyusun::factory()->count(20)->create();
    }
} 