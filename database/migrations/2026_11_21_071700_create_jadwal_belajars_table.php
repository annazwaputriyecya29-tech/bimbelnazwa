<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_belajars', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kelas_bimbel_id')
                ->constrained('kelas_bimbels')
                ->cascadeOnDelete();

            $table->string('hari');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('nama_pengajar');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_belajars');
    }
};