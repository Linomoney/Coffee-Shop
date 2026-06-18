<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Migrasi: Buat tabel meja
     * Tabel ini menyimpan data meja di cafe
     */
    public function up(): void
    {
        Schema::create('meja', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_meja')->unique();
            $table->enum('status_meja', ['kosong', 'terisi'])->default('kosong');
            $table->integer('posisi_x')->default(0);
            $table->integer('posisi_y')->default(0);
            $table->integer('kapasitas')->default(4);
            $table->string('qr_code')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi
     */
    public function down(): void
    {
        Schema::dropIfExists('meja');
    }
};
