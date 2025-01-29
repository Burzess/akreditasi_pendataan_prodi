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
        Schema::create('penetapans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('periode_id');
            $table->string('RENTRA');
            $table->string('RENOP');
            $table->string('SK');
            $table->string('standar_mutu');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('IKU_id')->nullable();
            $table->unsignedBigInteger('IKT_id')->nullable();
            $table->foreign('periode_id')->references('id')->on('periodes');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('IKU_id')->references('id')->on('IKU')->onDelete('set null');
            $table->foreign('IKT_id')->references('id')->on('IKT')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penetapans');
    }
};
