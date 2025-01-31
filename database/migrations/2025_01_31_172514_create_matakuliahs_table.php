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
        Schema::create('matakuliahs', function (Blueprint $table) {
            $table->id();
            $table->string('semester');
            $table->string('nama_mata_kuliah');
            $table->integer('teori')->nullable();
            $table->integer('praktikum')->nullable();
            $table->integer('sks');
            $table->text('keterangan');
            $table->unsignedBigInteger('suplemen_program_studi_id');
            $table->foreign('suplemen_program_studi_id')->references('id')->on('suplemen_program_studis');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matakuliahs');
    }
};
