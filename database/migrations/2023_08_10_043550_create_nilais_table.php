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
        Schema::create('nilais', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mahasiswa_id');
            $table->unsignedBigInteger('matakuliah_id');
            $table->unsignedBigInteger('dosen_id');
            $table->unsignedBigInteger('prodi_id');
            $table->unsignedBigInteger('kelas_id');
            $table->string('absensi', 10);
            $table->string('tugas_1', 10);
            $table->string('tugas_2', 10);
            $table->string('tugas_3', 10);
            $table->string('tugas_4', 10);
            $table->string('rata_rata', 50);
            $table->string('uts', 10);
            $table->string('uas', 10);
            $table->string('nilai_akhir', 50);
            $table->string('huruf', 5);
            $table->timestamps();

            $table->foreign('mahasiswa_id')
            ->references('id')
            ->on('mahasiswas')
            ->onDelete('restrict');

            $table->foreign('matakuliah_id')
            ->references('id')
            ->on('matakuliahs')
            ->onDelete('restrict');

            $table->foreign('dosen_id')
            ->references('id')
            ->on('dosens')
            ->onDelete('restrict');

            $table->foreign('prodi_id')
            ->references('id')
            ->on('prodis')
            ->onDelete('restrict');

            $table->foreign('kelas_id')
            ->references('id')
            ->on('kelas')
            ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilais');
    }
};
