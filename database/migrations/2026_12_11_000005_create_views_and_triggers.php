<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP VIEW IF EXISTS v_monitoring_naskah');
        DB::unprepared("
            CREATE VIEW v_monitoring_naskah AS
            SELECT
                n.id_naskah,
                n.kode_naskah,
                n.judul_naskah,
                n.catatan_penerbit,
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

        try {
            DB::unprepared('DROP TRIGGER IF EXISTS trg_naskah_after_update_tahapan');
            DB::unprepared("
                CREATE TRIGGER trg_naskah_after_update_tahapan
                AFTER UPDATE ON naskah
                FOR EACH ROW
                BEGIN
                    IF OLD.tahapan_id <> NEW.tahapan_id THEN
                        INSERT INTO riwayat_tahapan (naskah_id, tahapan_id, user_id, catatan_aktivitas, created_at)
                        VALUES (
                            NEW.id_naskah,
                            NEW.tahapan_id,
                            COALESCE(@log_user_id, NEW.user_id),
                            COALESCE(@log_aktivitas, CONCAT('Naskah dipindahkan ke tahapan ID ', NEW.tahapan_id)),
                            NOW()
                        );
                    END IF;
                END
            ");
        } catch (\Throwable $e) {
            // Mesin database tertentu seperti TiDB Cloud tidak mendukung CREATE TRIGGER;
            // pencatatan riwayat_tahapan ditangani otomatis melalui transaksi di KanbanController.
        }
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_naskah_after_update_tahapan');
        DB::unprepared('DROP VIEW IF EXISTS v_monitoring_naskah');
    }
};
