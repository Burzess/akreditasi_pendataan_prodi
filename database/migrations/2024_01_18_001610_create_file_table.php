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
        Schema::create('files', function (Blueprint $table) {
            $table->unsignedBigInteger('api_id')->unique();
            $table->unsignedBigInteger('folder_id')->nullable();
            $table->string('title')->nullable(false);
            $table->string('original_url')->nullable(false);
            $table->string('short_url')->nullable();
            $table->bigInteger('size')->nullable(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('files');
    }
};
