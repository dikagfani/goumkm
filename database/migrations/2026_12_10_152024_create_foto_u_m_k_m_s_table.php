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
        Schema::create('foto_umkms', function (Blueprint $table) {
            $table->id('id_foto');
            $table->foreignId('id_umkm')->constrained('umkms', 'id_umkm')->onDelete('cascade');
            $table->string('nama_file', 255);
            $table->string('keterangan', 255)->nullable();
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('foto_u_m_k_m_s');
    }
};
