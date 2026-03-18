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
        Schema::create('rekam_tindakans', function (Blueprint $table) {
            $table->id('id_rekam');
            $table->foreignId('id_tindakan')->constrained('tindakans', 'id_tindakan')->onDelete('cascade');
            $table->foreignId('id_registrasi')->constrained('registrasis','id_registrasi')->onDelete('cascade');
            $table->dateTime('tanggal_tindakan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekam_tindakans');
    }
};
