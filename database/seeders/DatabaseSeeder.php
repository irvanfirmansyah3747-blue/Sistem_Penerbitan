<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('users')->insert([
            [
                'id_users' => 1,
                'nama_lengkap' => 'Dr. Anak Agung Gede Agung, M.Pd.',
                'no_hp' => '081234567890',
                'password' => Hash::make('password123'),
                'role' => 'penulis',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_users' => 2,
                'nama_lengkap' => 'Iqbal Fatkhul Akbar',
                'no_hp' => '082345678901',
                'password' => Hash::make('password123'),
                'role' => 'penerbit',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('tahapan')->insert([
            ['id_tahapan' => 1, 'nama_tahapan' => 'Naskah Masuk', 'urutan' => 1, 'keterangan_status' => 'Naskah telah diterima sistem dan menunggu peninjauan awal'],
            ['id_tahapan' => 2, 'nama_tahapan' => 'Tinjauan Marketing', 'urutan' => 2, 'keterangan_status' => 'Naskah sedang ditinjau oleh Divisi Marketing'],
            ['id_tahapan' => 3, 'nama_tahapan' => 'Editing', 'urutan' => 3, 'keterangan_status' => 'Naskah dalam proses penyuntingan oleh Editor'],
            ['id_tahapan' => 4, 'nama_tahapan' => 'Layout', 'urutan' => 4, 'keterangan_status' => 'Naskah sedang ditata tata letak isinya oleh Layouter'],
            ['id_tahapan' => 5, 'nama_tahapan' => 'Desain Sampul', 'urutan' => 5, 'keterangan_status' => 'Naskah sedang dibuatkan desain sampul (cover) oleh Layouter'],
            ['id_tahapan' => 6, 'nama_tahapan' => 'Pengajuan ISBN', 'urutan' => 6, 'keterangan_status' => 'Naskah sedang diajukan permohonan nomor ISBN ke Perpusnas'],
            ['id_tahapan' => 7, 'nama_tahapan' => 'Penginputan ISBN', 'urutan' => 7, 'keterangan_status' => 'Nomor dan barcode ISBN sedang diinputkan ke desain sampul dan halaman copyright'],
            ['id_tahapan' => 8, 'nama_tahapan' => 'Siap Cetak', 'urutan' => 8, 'keterangan_status' => 'Naskah final ber-ISBN telah selesai dan siap dikirim untuk dicetak'],
        ]);

        DB::table('naskah')->insert([
            [
                'id_naskah' => 1,
                'kode_naskah' => 'NGN-2026-001',
                'user_id' => 1,
                'tahapan_id' => 4,
                'judul_naskah' => 'Manajemen Sekolah Berbasis Kearifan Lokal Tri Kaya Parisudha',
                'catatan_penerbit' => 'Mohon periksa margin bab 3 (Ukuran Cetak: Unesco).',
                'urutan_kartu' => 1,
                'created_at' => $now->copy()->subDays(4),
                'updated_at' => $now->copy()->subDays(1),
            ],
            [
                'id_naskah' => 2,
                'kode_naskah' => 'NGN-2026-002',
                'user_id' => 1,
                'tahapan_id' => 8,
                'judul_naskah' => 'Panduan Praktikum Sistem Informasi',
                'catatan_penerbit' => 'ISBN 978-634-7669-83-4 sudah terbit dan terpasang di cover.',
                'urutan_kartu' => 1,
                'created_at' => $now->copy()->subDays(10),
                'updated_at' => $now->copy()->subDays(2),
            ],
            [
                'id_naskah' => 3,
                'kode_naskah' => 'NGN-2026-003',
                'user_id' => 1,
                'tahapan_id' => 6,
                'judul_naskah' => 'Pengembangan Pendidikan Tinggi Islam',
                'catatan_penerbit' => 'Desain sampul selesai, sedang menunggu persetujuan ISBN dari Perpusnas.',
                'urutan_kartu' => 1,
                'created_at' => $now->copy()->subDays(6),
                'updated_at' => $now->copy()->subHours(12),
            ],
        ]);

        $sampleFiles = [
            // NGN-2026-001 (Tahap 4: Layout -> 4 berkas)
            ['naskah_id' => 1, 'kode' => 'NGN-2026-001', 'uploaded_by' => 1, 'tahapan_id' => 1, 'jenis_berkas' => 'naskah_awal', 'nama_file_asli' => 'Naskah_Manajemen_Sekolah.doc', 'created_at' => $now->copy()->subDays(4)],
            ['naskah_id' => 1, 'kode' => 'NGN-2026-001', 'uploaded_by' => 1, 'tahapan_id' => 1, 'jenis_berkas' => 'surat_keaslian', 'nama_file_asli' => 'Surat_Keaslian_Anak_Agung.doc', 'created_at' => $now->copy()->subDays(4)],
            ['naskah_id' => 1, 'kode' => 'NGN-2026-001', 'uploaded_by' => 1, 'tahapan_id' => 1, 'jenis_berkas' => 'biografi_penulis', 'nama_file_asli' => 'Profil_Penulis_Anak_Agung.doc', 'created_at' => $now->copy()->subDays(4)],
            ['naskah_id' => 1, 'kode' => 'NGN-2026-001', 'uploaded_by' => 2, 'tahapan_id' => 3, 'jenis_berkas' => 'hasil_editing', 'nama_file_asli' => 'Hasil_Editing_Manajemen_Sekolah_v1.doc', 'created_at' => $now->copy()->subDays(1)],

            // NGN-2026-002 (Tahap 8: Siap Cetak -> 7 berkas lengkap)
            ['naskah_id' => 2, 'kode' => 'NGN-2026-002', 'uploaded_by' => 1, 'tahapan_id' => 1, 'jenis_berkas' => 'naskah_awal', 'nama_file_asli' => 'Naskah_Panduan_Praktikum_SI.doc', 'created_at' => $now->copy()->subDays(10)],
            ['naskah_id' => 2, 'kode' => 'NGN-2026-002', 'uploaded_by' => 1, 'tahapan_id' => 1, 'jenis_berkas' => 'surat_keaslian', 'nama_file_asli' => 'Surat_Keaslian_Praktikum_SI.doc', 'created_at' => $now->copy()->subDays(10)],
            ['naskah_id' => 2, 'kode' => 'NGN-2026-002', 'uploaded_by' => 1, 'tahapan_id' => 1, 'jenis_berkas' => 'biografi_penulis', 'nama_file_asli' => 'Profil_Penulis_Praktikum_SI.doc', 'created_at' => $now->copy()->subDays(10)],
            ['naskah_id' => 2, 'kode' => 'NGN-2026-002', 'uploaded_by' => 2, 'tahapan_id' => 3, 'jenis_berkas' => 'hasil_editing', 'nama_file_asli' => 'Hasil_Editing_Praktikum_SI.doc', 'created_at' => $now->copy()->subDays(7)],
            ['naskah_id' => 2, 'kode' => 'NGN-2026-002', 'uploaded_by' => 2, 'tahapan_id' => 4, 'jenis_berkas' => 'hasil_layout', 'nama_file_asli' => 'Hasil_Layout_Praktikum_SI.doc', 'created_at' => $now->copy()->subDays(5)],
            ['naskah_id' => 2, 'kode' => 'NGN-2026-002', 'uploaded_by' => 2, 'tahapan_id' => 6, 'jenis_berkas' => 'label_isbn', 'nama_file_asli' => 'Label_ISBN_978-634-7669-83-4.doc', 'created_at' => $now->copy()->subDays(3)],
            ['naskah_id' => 2, 'kode' => 'NGN-2026-002', 'uploaded_by' => 2, 'tahapan_id' => 7, 'jenis_berkas' => 'desain_sampul', 'nama_file_asli' => 'Sampul_Final_Ber_ISBN_Praktikum_SI.doc', 'created_at' => $now->copy()->subDays(2)],

            // NGN-2026-003 (Tahap 6: Pengajuan ISBN -> 6 berkas termasuk desain sampul awal)
            ['naskah_id' => 3, 'kode' => 'NGN-2026-003', 'uploaded_by' => 1, 'tahapan_id' => 1, 'jenis_berkas' => 'naskah_awal', 'nama_file_asli' => 'Naskah_Pendidikan_Tinggi_Islam.doc', 'created_at' => $now->copy()->subDays(6)],
            ['naskah_id' => 3, 'kode' => 'NGN-2026-003', 'uploaded_by' => 1, 'tahapan_id' => 1, 'jenis_berkas' => 'surat_keaslian', 'nama_file_asli' => 'Surat_Keaslian_PTI.doc', 'created_at' => $now->copy()->subDays(6)],
            ['naskah_id' => 3, 'kode' => 'NGN-2026-003', 'uploaded_by' => 1, 'tahapan_id' => 1, 'jenis_berkas' => 'biografi_penulis', 'nama_file_asli' => 'Profil_Penulis_PTI.doc', 'created_at' => $now->copy()->subDays(6)],
            ['naskah_id' => 3, 'kode' => 'NGN-2026-003', 'uploaded_by' => 2, 'tahapan_id' => 3, 'jenis_berkas' => 'hasil_editing', 'nama_file_asli' => 'Hasil_Editing_PTI.doc', 'created_at' => $now->copy()->subDays(4)],
            ['naskah_id' => 3, 'kode' => 'NGN-2026-003', 'uploaded_by' => 2, 'tahapan_id' => 4, 'jenis_berkas' => 'hasil_layout', 'nama_file_asli' => 'Hasil_Layout_PTI.doc', 'created_at' => $now->copy()->subDays(2)],
            ['naskah_id' => 3, 'kode' => 'NGN-2026-003', 'uploaded_by' => 2, 'tahapan_id' => 5, 'jenis_berkas' => 'desain_sampul', 'nama_file_asli' => 'Draf_Sampul_PTI.doc', 'created_at' => $now->copy()->subDays(1)],
        ];

        $berkasRows = [];
        foreach ($sampleFiles as $sf) {
            $relPath = "naskah/{$sf['kode']}/{$sf['jenis_berkas']}_{$sf['nama_file_asli']}";
            Storage::disk('local')->put(
                $relPath,
                "<html><body><h2>PT. Nafal Global Nusantara — Dokumen Sampel</h2>"
                . "<p><strong>Kode Naskah:</strong> {$sf['kode']}</p>"
                . "<p><strong>Jenis Berkas:</strong> {$sf['jenis_berkas']}</p>"
                . "<p><strong>Nama File:</strong> {$sf['nama_file_asli']}</p>"
                . "<p>Dokumen ini merupakan berkas contoh terintegrasi pada repositori Kartu Naskah.</p></body></html>"
            );

            $berkasRows[] = [
                'naskah_id' => $sf['naskah_id'],
                'uploaded_by' => $sf['uploaded_by'],
                'tahapan_id' => $sf['tahapan_id'],
                'jenis_berkas' => $sf['jenis_berkas'],
                'nama_file_asli' => $sf['nama_file_asli'],
                'path_file' => $relPath,
                'created_at' => $sf['created_at'],
            ];
        }

        DB::table('berkas_naskah')->insert($berkasRows);

        DB::table('riwayat_tahapan')->insert([
            ['naskah_id' => 1, 'tahapan_id' => 1, 'user_id' => 1, 'catatan_aktivitas' => 'Penulis mengunggah naskah baru beserta 3 berkas syarat awal', 'created_at' => $now->copy()->subDays(4)],
            ['naskah_id' => 1, 'tahapan_id' => 2, 'user_id' => 2, 'catatan_aktivitas' => 'Naskah diterima dan mulai ditinjau Marketing', 'created_at' => $now->copy()->subDays(3)],
            ['naskah_id' => 1, 'tahapan_id' => 3, 'user_id' => 2, 'catatan_aktivitas' => 'Naskah layak terbit, diteruskan ke tahap Editing', 'created_at' => $now->copy()->subDays(2)],
            ['naskah_id' => 1, 'tahapan_id' => 4, 'user_id' => 2, 'catatan_aktivitas' => 'Penyuntingan selesai, naskah diteruskan ke tahap Layout', 'created_at' => $now->copy()->subDays(1)],

            ['naskah_id' => 2, 'tahapan_id' => 1, 'user_id' => 1, 'catatan_aktivitas' => 'Penulis mengunggah naskah awal, surat keaslian, dan profil penulis', 'created_at' => $now->copy()->subDays(10)],
            ['naskah_id' => 2, 'tahapan_id' => 5, 'user_id' => 2, 'catatan_aktivitas' => 'Layout selesai, lanjut pembuatan Desain Sampul', 'created_at' => $now->copy()->subDays(5)],
            ['naskah_id' => 2, 'tahapan_id' => 6, 'user_id' => 2, 'catatan_aktivitas' => 'Desain sampul selesai, diajukan permohonan ISBN ke Perpusnas', 'created_at' => $now->copy()->subDays(4)],
            ['naskah_id' => 2, 'tahapan_id' => 7, 'user_id' => 2, 'catatan_aktivitas' => 'ISBN terbit, proses penginputan nomor & barcode ISBN ke sampul', 'created_at' => $now->copy()->subDays(3)],
            ['naskah_id' => 2, 'tahapan_id' => 8, 'user_id' => 2, 'catatan_aktivitas' => 'Penginputan ISBN selesai, naskah siap dikirim ke Penerbit Pusat', 'created_at' => $now->copy()->subDays(2)],

            ['naskah_id' => 3, 'tahapan_id' => 1, 'user_id' => 1, 'catatan_aktivitas' => 'Penulis mengunggah naskah baru beserta 3 berkas syarat awal', 'created_at' => $now->copy()->subDays(6)],
            ['naskah_id' => 3, 'tahapan_id' => 5, 'user_id' => 2, 'catatan_aktivitas' => 'Layout selesai, diteruskan ke tahap Desain Sampul', 'created_at' => $now->copy()->subDays(1)],
            ['naskah_id' => 3, 'tahapan_id' => 6, 'user_id' => 2, 'catatan_aktivitas' => 'Desain sampul selesai, diajukan ke portal ISBN Perpusnas', 'created_at' => $now->copy()->subHours(12)],
        ]);
    }
}
