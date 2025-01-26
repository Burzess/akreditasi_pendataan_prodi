<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KriteriaTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('kriterias')->insert([
            ['nama_kriteria' => 'Visi, Misi, Tujuan, dan Strategi', 'deskripsi' => 'Deskripsi singkat Visi, Misi, Tujuan, dan Strategi'],
            ['nama_kriteria' => 'Tata Pamong, Tata Kelola, dan Kerjasama', 'deskripsi' => 'Deskripsi singkat Tata Pamong, Tata Kelola, dan Kerjasama'],
            ['nama_kriteria' => 'Mahasiswa', 'deskripsi' => 'Deskripsi singkat Mahasiswa'],
            ['nama_kriteria' => 'Sumber Daya Manusia', 'deskripsi' => 'Deskripsi singkat Sumber Daya Manusia'],
            ['nama_kriteria' => 'Keuangan, Sarana, dan Prasarana', 'deskripsi' => 'Deskripsi singkat Keuangan, Sarana, dan Prasarana'],
            ['nama_kriteria' => 'Pendidikan', 'deskripsi' => 'Deskripsi singkat Pendidikan'],
            ['nama_kriteria' => 'Penelitian', 'deskripsi' => 'Deskripsi singkat Penelitian'],
            ['nama_kriteria' => 'Pengabdian kepada Masyarakat', 'deskripsi' => 'Deskripsi singkat Pengabdian kepada Masyarakat'],
            ['nama_kriteria' => 'Luaran dan Capaian Tridarma', 'deskripsi' => 'Deskripsi singkat Luaran dan Capaian Tridarma']
        ]);
    }
} 