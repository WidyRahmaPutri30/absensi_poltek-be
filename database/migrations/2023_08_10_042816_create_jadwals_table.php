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
        Schema::create('jadwals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kelas_id');
            $table->string('kode_kelas', 20);
            $table->enum('kelas_kategori', ['Reguler', 'Karyawan'])->nullable();
            $table->unsignedBigInteger('prodi_id');
            $table->string('semester', 30);
            $table->unsignedBigInteger('matakuliah_id');
            $table->integer('sks')->nullable();
            $table->integer('jam')->nullable();
            $table->unsignedBigInteger('dosen_id');
            $table->string('ruangan', 30);
            $table->timestamps();

            $table->foreign('kelas_id')
            ->references('id')
            ->on('kelas')
            ->onDelete('restrict');

            $table->foreign('prodi_id')
            ->references('id')
            ->on('prodis')
            ->onDelete('restrict');

            $table->foreign('matakuliah_id')
            ->references('id')
            ->on('matakuliahs')
            ->onDelete('restrict');

            $table->foreign('dosen_id')
            ->references('id')
            ->on('dosens')
            ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwals');
    }
};
