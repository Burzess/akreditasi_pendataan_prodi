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
            $table->string('RENTRA');
            $table->string('RENOP');
            $table->string('SK');
            $table->string('standar_mutu');
            $table->text('IKU');
            $table->text('IKT');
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
