<?php
// database/migrations/2025_01_01_000003_create_pengaduan_table.php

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
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id('id_pengaduan');
            $table->string('nama_pengaduan', 200);
            $table->text('deskripsi');
            $table->string('lokasi', 200);
            $table->string('foto', 200)->nullable();
            $table->enum('status', ['Diajukan', 'Disetujui', 'Ditolak', 'Diproses', 'Selesai'])->default('Diajukan');
            $table->unsignedBigInteger('id_user');
            $table->unsignedBigInteger('id_petugas')->nullable();
            $table->unsignedBigInteger('id_item')->nullable();
            $table->date('tgl_pengajuan');
            $table->date('tgl_selesai')->nullable();
            $table->text('saran_petugas')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('id_user')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('id_petugas')->references('id_petugas')->on('petugas')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
    }
};