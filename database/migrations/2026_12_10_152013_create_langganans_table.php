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
        Schema::create('langganans', function (Blueprint $table) {
            $table->id('id_langganan');
            $table->foreignId('id_umkm')->constrained('umkms', 'id_umkm')->onDelete('cascade');
            $table->foreignId('id_paket')->constrained('paket_langganans', 'id_paket')->onDelete('cascade');
            $table->date('tanggal_mulai');
            $table->date('tanggal_berakhir');
            $table->enum('status_langganan', ['menunggu', 'aktif', 'berakhir', 'ditolak'])->default('menunggu');
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('langganans');
    }
};
