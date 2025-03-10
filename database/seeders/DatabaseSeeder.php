<?php

namespace Database\Seeders;

use App\Models\PembagianTugas;
use App\Models\PenetapanTimPenyusun;
use App\Models\User;
use App\Models\IdentitasTimPenyusun;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // IdentitasTimPenyusunSeeder::class,
            KriteriaTableSeeder::class,
        ]);
    }
}
