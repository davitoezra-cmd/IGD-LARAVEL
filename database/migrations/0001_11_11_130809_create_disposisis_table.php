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
        Schema::create('disposisis', function (Blueprint $table) {
            $table->id('id_disposisi');
            $table->foreignId('id_registrasi')->constrained('registrasis', 'id_registrasi')->onDelete('cascade');
            $table->enum('jenis_disposisi', ['Rujuk', 'Rawat_Inap', 'Rawat_Jalan']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disposisis');
    }
};
