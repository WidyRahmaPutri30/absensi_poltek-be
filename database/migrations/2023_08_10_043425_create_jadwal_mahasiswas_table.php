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
        Schema::create('jadwal_mahasiswas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('jadwal_id');
            $table->unsignedBigInteger('kelasmhs_id');
            $table->string('status_absen', 50);
            $table->timestamps();

            $table->foreign('jadwal_id')
            ->references('id')
            ->on('jadwals')
            ->onDelete('restrict');

            $table->foreign('kelasmhs_id')
            ->references('id')
            ->on('kelas_mahasiswas')
            ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_mahasiswas');
    }
};
