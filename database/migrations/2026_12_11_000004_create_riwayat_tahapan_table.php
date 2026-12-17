<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_tahapan', function (Blueprint $table) {
            $table->id('id_riwayat_tahapan');
            $table->unsignedBigInteger('naskah_id');
            $table->unsignedBigInteger('tahapan_id');
            $table->unsignedBigInteger('user_id');
            $table->text('catatan_aktivitas');
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('naskah_id')->references('id_naskah')->on('naskah')->onDelete('cascade');
            $table->foreign('tahapan_id')->references('id_tahapan')->on('tahapan')->onDelete('restrict');
            $table->foreign('user_id')->references('id_users')->on('users')->onDelete('restrict');
            $table->index(['naskah_id', 'created_at'], 'idx_riwayat_naskah');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_tahapan');
    }
};
