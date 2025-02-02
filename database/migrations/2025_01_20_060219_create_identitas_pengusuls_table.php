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
        Schema::create('identitas_pengusuls', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('periode_id');
            $table->string('perguruan_tinggi');
            $table->string('unit_pengelola_program_studi');
            $table->string('jenis_program');
            $table->string('nama_program_studi');
            $table->string('alamat');
            $table->string('nomor_telpon');
            $table->string('email');
            $table->string('website');
            $table->string('nomor_SK_pendirian_PT');
            $table->string('tanggal_SK_pendirian_PT');
            $table->string('pejabat_penandatangan');
            $table->string('nomor_SK_pembukaan_PS');
            $table->string('tanggal_SK_pembukaan_PS');
            $table->string('pejabat_penandatangan_PS');
            $table->string('tahun_pertama_kali_menerima_mahasiswa');
            $table->string('peringkat_terbaru');
            $table->string('akreditasi_PS');
            $table->string('nomor_SK_BAN_PT');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('periode_id')->references('id')->on('periodes');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('identitas_pengusuls');
    }
};
