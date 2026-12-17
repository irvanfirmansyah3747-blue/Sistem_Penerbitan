<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('berkas_naskah', function (Blueprint $table) {
            $table->id('id_berkas_naskah');
            $table->unsignedBigInteger('naskah_id');
            $table->unsignedBigInteger('uploaded_by');
            $table->unsignedBigInteger('tahapan_id')->nullable();
            $table->enum('jenis_berkas', [
                'naskah_awal',
                'surat_keaslian',
                'biografi_penulis',
                'hasil_editing',
                'hasil_layout',
                'label_isbn',
                'desain_sampul',
            ]);
            $table->string('nama_file_asli', 255);
            $table->string('path_file', 255);
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('naskah_id')->references('id_naskah')->on('naskah')->onDelete('cascade');
            $table->foreign('uploaded_by')->references('id_users')->on('users')->onDelete('restrict');
            $table->foreign('tahapan_id')->references('id_tahapan')->on('tahapan')->onDelete('set null');
            $table->index('naskah_id', 'idx_berkas_naskah_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('berkas_naskah');
    }
};
