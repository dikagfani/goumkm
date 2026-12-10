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
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->foreignId('id_langganan')->constrained('langganans', 'id_langganan')->onDelete('cascade');
            $table->date('tanggal_pembayaran');
            $table->decimal('jumlah_pembayaran', 12, 2);
            $table->string('bukti_pembayaran', 255); // path file
            $table->enum('status_pembayaran', ['menunggu', 'berhasil', 'ditolak'])->default('menunggu');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
