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
        Schema::create('tanggapan', function (Blueprint $table) {
            $table->unsignedInteger('id_tanggapan')->autoIncrement();
            $table->unsignedInteger('id_pengaduan');
            $table->unsignedInteger('id_user');

            $table->foreign('id_pengaduan')
                ->references('id_pengaduan')->on('pengaduan')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('id_user')
                ->references('id_user')->on('user')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->text('isi_tanggapan');
            $table->dateTime('tanggal_tanggapan')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tanggapan');
    }
};
