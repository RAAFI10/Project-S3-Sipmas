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
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->unsignedInteger('id_pengaduan')->autoIncrement();

            $table->unsignedInteger('id_user');
            $table->unsignedInteger('id_kategori');

            $table->foreign('id_user')
                ->references('id_user')->on('user')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('id_kategori')
                ->references('id_kategori')->on('kategori')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->string('judul_laporan', 150);
            $table->text('isi_laporan');
            $table->string('lokasi', 160)->nullable();
            $table->string('foto', 150)->nullable();
            $table->enum('status', ['baru','diproses','selesai'])->default('baru');
            $table->enum('dilihat_admin', ['ya','tidak'])->default('tidak');
            $table->dateTime('tanggal_pengaduan')->useCurrent();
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
