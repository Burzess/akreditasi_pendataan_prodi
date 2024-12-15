<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('penetapan_tim_penyusuns', function (Blueprint $table) {
            $table->id();
            $tablse->string('nama_PIC');
            $tablse->string('surat_tugas');
            $tablse->text('kriteria');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penetapan_tim_penyusuns');
    }
};
