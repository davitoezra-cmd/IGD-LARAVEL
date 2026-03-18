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
        Schema::create('triases', function (Blueprint $table) {
            $table->id('id_triase');
            $table->foreignId('id_registrasi')->constrained('registrasis','id_registrasi')->onDelete('cascade');
            $table->enum('prioritas', ['P1', 'P2', 'P3', 'P4']);
            $table->string('keluhan');
            $table->string('tekanan_darah');
            $table->decimal('suhu', 4, 1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('triases');
    }
};
