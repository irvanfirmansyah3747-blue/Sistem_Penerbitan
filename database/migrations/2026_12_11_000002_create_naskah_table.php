<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('naskah', function (Blueprint $table) {
            $table->id('id_naskah');
            $table->string('kode_naskah', 30)->unique();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('tahapan_id');
            $table->string('judul_naskah', 200);
            $table->text('catatan_penerbit')->nullable();
            $table->integer('urutan_kartu')->default(1);
            $table->timestamps();

            $table->foreign('user_id')->references('id_users')->on('users')->onDelete('restrict');
            $table->foreign('tahapan_id')->references('id_tahapan')->on('tahapan')->onDelete('restrict');
            $table->index(['tahapan_id', 'urutan_kartu'], 'idx_naskah_kanban');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('naskah');
    }
};
