<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tahapan', function (Blueprint $table) {
            $table->id('id_tahapan');
            $table->string('nama_tahapan', 50);
            $table->integer('urutan');
            $table->string('keterangan_status', 150);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tahapan');
    }
};
