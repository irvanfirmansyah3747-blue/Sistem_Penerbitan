<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // View harus dilepas dulu sebelum struktur tabel diubah.
        DB::unprepared('DROP VIEW IF EXISTS v_monitoring_naskah');

        Schema::table('naskah', function (Blueprint $table) {
            // null = tidak ada revisi | diminta = menunggu berkas penulis | dikirim = berkas revisi sudah masuk
            $table->string('status_revisi', 20)->nullable()->after('catatan_penerbit');
            $table->text('catatan_revisi')->nullable()->after('status_revisi');
        });

        // enum -> string agar jenis berkas 'revisi_penulis' bisa disimpan di MySQL maupun TiDB.
        Schema::table('berkas_naskah', function (Blueprint $table) {
            $table->string('jenis_berkas', 40)->change();
        });

        $this->buatView(true);
    }

    public function down(): void
    {
        DB::unprepared('DROP VIEW IF EXISTS v_monitoring_naskah');

        Schema::table('naskah', function (Blueprint $table) {
            $table->dropColumn(['status_revisi', 'catatan_revisi']);
        });

        $this->buatView(false);
    }

    private function buatView(bool $denganRevisi): void
    {
        $kolomRevisi = $denganRevisi ? "n.status_revisi,\n                n.catatan_revisi," : '';

        DB::unprepared("
            CREATE VIEW v_monitoring_naskah AS
            SELECT
                n.id_naskah,
                n.kode_naskah,
                n.judul_naskah,
                n.catatan_penerbit,
                {$kolomRevisi}
                n.urutan_kartu,
                n.created_at,
                n.updated_at,
                u.id_users AS penulis_id,
                u.nama_lengkap AS nama_penulis,
                u.no_hp AS no_hp_penulis,
                t.id_tahapan,
                t.nama_tahapan,
                t.urutan AS urutan_tahapan,
                t.keterangan_status
            FROM naskah n
            INNER JOIN users u ON n.user_id = u.id_users
            INNER JOIN tahapan t ON n.tahapan_id = t.id_tahapan
        ");
    }
};
