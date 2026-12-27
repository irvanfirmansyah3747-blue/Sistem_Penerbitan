<?php

namespace Tests\Feature;

use App\Models\BerkasNaskah;
use App\Models\Naskah;
use App\Models\RiwayatTahapan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KanbanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedSistem();
    }

    private function move(Naskah $naskah, int $tahapanId, array $extra = [])
    {
        return $this->actingAs($this->penerbit())->postJson(
            route('penerbit.naskah.move', $naskah),
            array_merge(['tahapan_id' => $tahapanId], $extra)
        );
    }

    public function test_penerbit_melihat_papan_kanban_dengan_seluruh_tahapan_dan_kartu(): void
    {
        $response = $this->actingAs($this->penerbit())->get(route('penerbit.kanban'));

        $response->assertOk();
        foreach (['Naskah Masuk', 'Tinjauan Marketing', 'Editing', 'Layout', 'Desain Sampul', 'Pengajuan ISBN', 'Penginputan ISBN', 'Siap Cetak'] as $nama) {
            $response->assertSee($nama);
        }
        $response->assertSee('NGN-2026-001');
        $response->assertSee('Manajemen Sekolah Berbasis Kearifan Lokal Tri Kaya Parisudha');
        $response->assertSee('Panduan Praktikum Sistem Informasi');
        $response->assertSee('Pengembangan Pendidikan Tinggi Islam');
        $response->assertViewHas('totalNaskah', 3);
    }

    public function test_pencarian_kartu_berdasarkan_kode_judul_dan_nama_penulis(): void
    {
        $penerbit = $this->penerbit();

        $this->actingAs($penerbit)
            ->get(route('penerbit.kanban', ['q' => 'Panduan Praktikum']))
            ->assertOk()
            ->assertViewHas('totalNaskah', 1);
        $this->actingAs($penerbit)
            ->get(route('penerbit.kanban', ['q' => 'NGN-2026-003']))
            ->assertOk()
            ->assertViewHas('totalNaskah', 1);
        $this->actingAs($penerbit)
            ->get(route('penerbit.kanban', ['q' => 'Anak Agung']))
            ->assertOk()
            ->assertViewHas('totalNaskah', 3);
        $this->actingAs($penerbit)
            ->get(route('penerbit.kanban', ['q' => 'tidak-ada-yang-cocok']))
            ->assertOk()
            ->assertViewHas('totalNaskah', 0);
    }

    public function test_kartu_tidak_bisa_dipindahkan_mundur(): void
    {
        $naskah = Naskah::findOrFail(1); // sedang di Layout (urutan 4)
        $riwayatAwal = $naskah->riwayat()->count();

        $response = $this->move($naskah, 3); // mundur ke Editing (urutan 3)

        $response->assertStatus(422)->assertJson(['status' => 'error']);
        $this->assertSame(4, $naskah->fresh()->tahapan_id);
        $this->assertSame($riwayatAwal, $naskah->riwayat()->count());
    }

    public function test_kartu_bisa_dipindahkan_maju_dan_tercatat_di_riwayat(): void
    {
        $naskah = Naskah::findOrFail(1);

        $response = $this->move($naskah, 5, ['catatan_aktivitas' => 'Layout dimulai oleh Layouter']);

        $response->assertOk()->assertJson([
            'status' => 'ok',
            'kode_naskah' => 'NGN-2026-001',
            'nama_tahapan' => 'Desain Sampul',
        ]);
        $this->assertDatabaseHas('naskah', [
            'id_naskah' => 1,
            'tahapan_id' => 5,
            'urutan_kartu' => 1,
        ]);
        $this->assertDatabaseHas('riwayat_tahapan', [
            'naskah_id' => 1,
            'tahapan_id' => 5,
            'user_id' => 2,
            'catatan_aktivitas' => 'Layout dimulai oleh Layouter',
        ]);
    }

    public function test_catatan_aktivitas_default_dibuat_saat_kartu_pindah_tahap(): void
    {
        $naskah = Naskah::findOrFail(1);

        $this->move($naskah, 5)->assertOk();

        $this->assertDatabaseHas('riwayat_tahapan', [
            'naskah_id' => 1,
            'tahapan_id' => 5,
            'user_id' => 2,
            'catatan_aktivitas' => 'Naskah dipindahkan ke tahap Desain Sampul',
        ]);
    }

    public function test_kartu_maju_diletakkan_di_urutan_terakhir_tujuan_dan_kolom_asal_dirapikan(): void
    {
        $n1 = Naskah::findOrFail(1); // tahap 4
        $n3 = Naskah::findOrFail(3); // tahap 6, urutan 1

        // Pindahkan n1 ke tahap 6: n3 sudah di sana di urutan 1, n1 harus mendapat urutan 2.
        $this->move($n1, 6)->assertOk();
        $this->assertDatabaseHas('naskah', ['id_naskah' => 1, 'tahapan_id' => 6, 'urutan_kartu' => 2]);
        $this->assertDatabaseHas('naskah', ['id_naskah' => 3, 'tahapan_id' => 6, 'urutan_kartu' => 1]);

        // Pindahkan n3 (urutan 1 di tahap 6) ke tahap 8 yang sudah berisi n2 di urutan 1.
        $this->move($n3, 8)->assertOk();

        $this->assertDatabaseHas('naskah', ['id_naskah' => 3, 'tahapan_id' => 8, 'urutan_kartu' => 2]);
        $this->assertDatabaseHas('naskah', ['id_naskah' => 2, 'tahapan_id' => 8, 'urutan_kartu' => 1]);
        // Sisa kartu di kolom asal (n1) harus dirapikan dari 2 menjadi 1.
        $this->assertDatabaseHas('naskah', ['id_naskah' => 1, 'tahapan_id' => 6, 'urutan_kartu' => 1]);
    }

    public function test_urutan_kartu_bisa_diatur_ulang_lewat_ordered_ids(): void
    {
        $n1 = Naskah::findOrFail(1); // tahap 4
        $n3 = Naskah::findOrFail(3); // tahap 6, urutan 1

        $this->move($n1, 6, ['ordered_ids' => [1, 3]])->assertOk();
        $this->assertDatabaseHas('naskah', ['id_naskah' => 1, 'tahapan_id' => 6, 'urutan_kartu' => 1]);
        $this->assertDatabaseHas('naskah', ['id_naskah' => 3, 'tahapan_id' => 6, 'urutan_kartu' => 2]);

        $riwayatSebelum = RiwayatTahapan::where('naskah_id', 3)->count();

        // Urutkan ulang di dalam kolom yang sama.
        $this->move($n3, 6, ['ordered_ids' => [3, 1]])->assertOk();
        $this->assertDatabaseHas('naskah', ['id_naskah' => 3, 'tahapan_id' => 6, 'urutan_kartu' => 1]);
        $this->assertDatabaseHas('naskah', ['id_naskah' => 1, 'tahapan_id' => 6, 'urutan_kartu' => 2]);
        $this->assertSame($riwayatSebelum, RiwayatTahapan::where('naskah_id', 3)->count());
    }

    public function test_pindah_ke_tahapan_tidak_valid_ditolak(): void
    {
        $naskah = Naskah::findOrFail(1);

        $this->move($naskah, 999)
            ->assertStatus(422)
            ->assertJsonValidationErrors('tahapan_id');

        $this->actingAs($this->penerbit())
            ->postJson(route('penerbit.naskah.move', $naskah), [])
            ->assertStatus(422)
            ->assertJsonValidationErrors('tahapan_id');

        $this->assertSame(4, $naskah->fresh()->tahapan_id);
    }

    public function test_penulis_tidak_bisa_mengakses_atau_mengubah_papan_kanban(): void
    {
        $penulis = $this->penulis();
        $naskah = Naskah::findOrFail(1);

        $this->actingAs($penulis)->get(route('penerbit.kanban'))->assertForbidden();
        $this->actingAs($penulis)->getJson(route('penerbit.naskah.show', $naskah))->assertForbidden();
        $this->actingAs($penulis)->postJson(route('penerbit.naskah.move', $naskah), ['tahapan_id' => 5])->assertForbidden();
        $this->actingAs($penulis)->post(route('penerbit.naskah.catatan', $naskah), ['catatan_penerbit' => 'x'])->assertForbidden();
        $this->actingAs($penulis)->post(route('penerbit.naskah.berkas', $naskah), ['jenis_berkas' => 'hasil_layout'])->assertForbidden();
        $this->actingAs($penulis)->delete(route('penerbit.naskah.destroy', $naskah))->assertForbidden();

        $this->assertDatabaseHas('naskah', ['id_naskah' => 1, 'tahapan_id' => 4]);
    }

    public function test_tamu_diarahkan_ke_login_untuk_aksi_penerbit(): void
    {
        $naskah = Naskah::findOrFail(1);

        $this->get(route('penerbit.kanban'))->assertRedirect(route('login'));
        $this->post(route('penerbit.naskah.move', $naskah), ['tahapan_id' => 5])->assertRedirect(route('login'));
        $this->post(route('penerbit.naskah.catatan', $naskah), ['catatan_penerbit' => 'x'])->assertRedirect(route('login'));
        $this->delete(route('penerbit.naskah.destroy', $naskah))->assertRedirect(route('login'));

        $this->assertDatabaseHas('naskah', ['id_naskah' => 1, 'tahapan_id' => 4, 'catatan_penerbit' => 'Mohon periksa margin bab 3 (Ukuran Cetak: Unesco).']);
    }

    public function test_detail_kartu_json_memuat_identitas_berkas_dan_riwayat(): void
    {
        $response = $this->actingAs($this->penerbit())
            ->getJson(route('penerbit.naskah.show', 1));

        $response->assertOk()
            ->assertJson([
                'id_naskah' => 1,
                'kode_naskah' => 'NGN-2026-001',
                'judul_naskah' => 'Manajemen Sekolah Berbasis Kearifan Lokal Tri Kaya Parisudha',
                'tahapan_id' => 4,
                'nama_tahapan' => 'Layout',
                'penulis' => 'Dr. Anak Agung Gede Agung, M.Pd.',
                'no_hp' => '081234567890',
            ])
            ->assertJsonCount(4, 'berkas')
            ->assertJsonCount(4, 'riwayat')
            ->assertJsonPath('berkas.0.jenis_berkas', 'hasil_editing')
            ->assertJsonPath('berkas.0.kategori', 'Hasil Penerbit')
            ->assertJsonPath('riwayat.0.tahapan', 'Layout');
    }

    public function test_catatan_penerbit_bisa_disimpan_dan_tampil_di_dasbor_penulis(): void
    {
        $response = $this->actingAs($this->penerbit())
            ->from(route('penerbit.kanban'))
            ->post(route('penerbit.naskah.catatan', 1), [
                'catatan_penerbit' => 'Mohon perbaiki daftar pustaka bab 2.',
            ]);

        $response->assertRedirect(route('penerbit.kanban'))->assertSessionHas('success');
        $this->assertDatabaseHas('naskah', [
            'id_naskah' => 1,
            'catatan_penerbit' => 'Mohon perbaiki daftar pustaka bab 2.',
        ]);

        $this->actingAs($this->penulis())
            ->get(route('penulis.dashboard', ['naskah' => 1]))
            ->assertOk()
            ->assertSee('Mohon perbaiki daftar pustaka bab 2.');
    }

    public function test_catatan_penerbit_menolak_teks_kosong_dan_terlalu_panjang(): void
    {
        $this->actingAs($this->penerbit())
            ->postJson(route('penerbit.naskah.catatan', 1), ['catatan_penerbit' => str_repeat('a', 2001)])
            ->assertStatus(422)
            ->assertJsonValidationErrors('catatan_penerbit');

        $this->assertDatabaseHas('naskah', [
            'id_naskah' => 1,
            'catatan_penerbit' => 'Mohon periksa margin bab 3 (Ukuran Cetak: Unesco).',
        ]);
    }

    public function test_penerbit_mengunggah_berkas_hasil_sesuai_tahapan_kartu(): void
    {
        $response = $this->actingAs($this->penerbit())
            ->from(route('penerbit.kanban'))
            ->post(route('penerbit.naskah.berkas', 1), [
                'jenis_berkas' => 'hasil_layout',
                'file' => $this->berkas('Hasil_Layout_Revisi.pdf', 250, 'application/pdf'),
            ]);

        $response->assertRedirect(route('penerbit.kanban'))->assertSessionHas('success');

        $berkas = BerkasNaskah::where('naskah_id', 1)
            ->where('jenis_berkas', 'hasil_layout')
            ->firstOrFail();

        $this->assertSame(1, $berkas->naskah_id);
        $this->assertSame(2, $berkas->uploaded_by);
        $this->assertSame(4, $berkas->tahapan_id);
        $this->assertSame('Hasil_Layout_Revisi.pdf', $berkas->nama_file_asli);
        $this->assertStringStartsWith('naskah/NGN-2026-001/', $berkas->path_file);
        Storage::disk('local')->assertExists($berkas->path_file);
    }

    public function test_unggah_berkas_menolak_jenis_tidak_dikenal_dan_format_salah(): void
    {
        $penerbit = $this->penerbit();

        $this->actingAs($penerbit)
            ->from(route('penerbit.kanban'))
            ->post(route('penerbit.naskah.berkas', 1), [
                'jenis_berkas' => 'naskah_awal',
                'file' => $this->berkas('salah.pdf', 20, 'application/pdf'),
            ])
            ->assertSessionHasErrors('jenis_berkas');

        $this->actingAs($penerbit)
            ->from(route('penerbit.kanban'))
            ->post(route('penerbit.naskah.berkas', 1), [
                'jenis_berkas' => 'hasil_editing',
                'file' => $this->berkas('virus.exe', 20, 'application/x-msdownload'),
            ])
            ->assertSessionHasErrors('file');

        $this->actingAs($penerbit)
            ->from(route('penerbit.kanban'))
            ->post(route('penerbit.naskah.berkas', 1), ['jenis_berkas' => 'hasil_editing'])
            ->assertSessionHasErrors('file');

        $this->assertSame(17, BerkasNaskah::count());
    }

    public function test_penerbit_menghapus_naskah_beserta_berkas_riwayat_dan_merapikan_urutan(): void
    {
        // Buat tahap 6 berisi dua kartu: n3 (urutan 1) dan n1 (urutan 2).
        $this->move(Naskah::findOrFail(1), 6)->assertOk();
        $this->assertDatabaseHas('naskah', ['id_naskah' => 1, 'tahapan_id' => 6, 'urutan_kartu' => 2]);

        $berkasN3 = BerkasNaskah::where('naskah_id', 3)->get();
        $this->assertCount(6, $berkasN3);
        $pathContoh = $berkasN3->first()->path_file;
        Storage::disk('local')->assertExists($pathContoh);

        $this->actingAs($this->penerbit())
            ->delete(route('penerbit.naskah.destroy', 3))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('naskah', ['id_naskah' => 3]);
        $this->assertSame(0, BerkasNaskah::where('naskah_id', 3)->count());
        $this->assertSame(0, RiwayatTahapan::where('naskah_id', 3)->count());
        Storage::disk('local')->assertMissing($pathContoh);

        // Kartu tersisa di kolom yang sama harus dinomori ulang dari 1.
        $this->assertDatabaseHas('naskah', ['id_naskah' => 1, 'tahapan_id' => 6, 'urutan_kartu' => 1]);
        $this->assertDatabaseHas('naskah', ['id_naskah' => 2, 'tahapan_id' => 8]);
    }

    public function test_penulis_tidak_bisa_menghapus_naskah_dan_hapus_naskah_tidak_ada_404(): void
    {
        $this->actingAs($this->penulis())
            ->delete(route('penerbit.naskah.destroy', 1))
            ->assertForbidden();
        $this->assertDatabaseHas('naskah', ['id_naskah' => 1]);

        $this->actingAs($this->penerbit())
            ->delete(route('penerbit.naskah.destroy', 999))
            ->assertNotFound();
    }
}
