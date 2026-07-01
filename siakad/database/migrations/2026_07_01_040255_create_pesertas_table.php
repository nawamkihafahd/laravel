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
        Schema::create('pesertas', function (Blueprint $table) {
            $table->unsignedBigInteger('id_ujian');
            $table->string('peserta', 20);
            $table->foreign('id_ujian')->references('id_ujian')->on('ujians')->onDelete('cascade');
            $table->foreign('peserta')->references('nis')->on('siswas')->onDelete('cascade');
            $table->integer('nilai');


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesertas');
    }
};
