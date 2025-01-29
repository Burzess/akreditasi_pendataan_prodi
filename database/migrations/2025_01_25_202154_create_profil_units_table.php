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
        Schema::create('profil_units', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('periode_id');
            $table->text('sejarah')->nullable();
            $table->text('visi_misi')->nullable();
            $table->text('organisasi_tata_kerja')->nullable();
            $table->text('mahasiswa_lulusan')->nullable();
            $table->text('dosen_tenaga')->nullable();
            $table->text('keuangan_sarana')->nullable();
            $table->text('sistem_mutu')->nullable();
            $table->text('kinerja_unit')->nullable();
            $table->json('metadata')->nullable();
            $table->foreign('periode_id')->references('id')->on('periodes');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profil_units');
    }
};
