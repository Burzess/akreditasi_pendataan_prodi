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
        Schema::create('kriterias', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kriteria');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        // Update other tables to add kriteria_id as foreign key
        $relatedTables = ['penetapans', 'pelaksanaans', 'evaluasis', 'pengendalians', 'peningkatans'];

        foreach ($relatedTables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->unsignedBigInteger('kriteria_id')->nullable()->after('id');

                $table->foreign('kriteria_id')
                      ->references('id')
                      ->on('kriterias')
                      ->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $relatedTables = ['penetapans', 'pelaksanaans', 'evaluasis', 'pengendalians', 'peningkatans'];

        foreach ($relatedTables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropForeign([$table->getTable().'_kriteria_id_foreign']);
                $table->dropColumn('kriteria_id');
            });
        }

        Schema::dropIfExists('kriterias');
    }
};
