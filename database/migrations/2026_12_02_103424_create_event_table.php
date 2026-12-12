<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')
                ->constrained('kategori')
                ->cascadeOnDelete();
            $table->string('judul', 150);
            $table->text('deskripsi');
            $table->string('lokasi', 150);
            $table->dateTime('tanggal_mulai');
            $table->dateTime('batas_daftar');
            $table->unsignedInteger('kuota');
            $table->string('poster')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event');
    }
};
