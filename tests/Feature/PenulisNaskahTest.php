<?php

namespace Tests\Feature;

use App\Models\BerkasNaskah;
use App\Models\Naskah;
use App\Models\RiwayatTahapan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PenulisNaskahTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedSistem();
    }

    public function test_penulis_mengajukan_naskah_baru_membentuk_kartu_tiga_berkas_dan_riwayat(): void
    {
        $response = $this->actingAs($this->penulis())
            ->post(route('penulis.naskah.store'), $this->payloadNaskah());

        $naskah = Naskah::where('judul_naskah', 'Buku Uji Coba Baru')->firstOrFail();

        $response->assertRedirect(route('penulis.dashboard', ['naskah' => $naskah->id_naskah]));
        $response->assertSessionHas('success');

        $this->assertSame(1, $naskah->user_id);
        $this->assertSame(1, $naskah->tahapan_id);
        $this->assertSame(1, $naskah->urutan_kartu);
        $this->assertSame(sprintf('NGN-%s-%03d', date('Y'), $naskah->id_naskah), $naskah->kode_naskah);

        $berkas = $naskah->berkas()->orderBy('id_berkas_naskah')->get();
        $this->assertCount(3, $berkas);
        $this->assertEqualsCanonicalizing(
            ['naskah_awal', 'surat_keaslian', 'biografi_penulis'],
            $berkas->pluck('jenis_berkas')->all()
        );

        foreach ($berkas as $b) {
            $this->assertSame($naskah->id_naskah, $b->naskah_id);
            $this->assertSame(1, $b->uploaded_by);
            $this->assertSame(1, $b->tahapan_id);
            $this->assertStringStartsWith("naskah/{$naskah->kode_naskah}/", $b->path_file);
            Storage::disk('local')->assertExists($b->path_file);
        }

        $this->assertDatabaseHas('riwayat_tahapan', [
            'naskah_id' => $naskah->id_naskah,
            'tahapan_id' => 1,
            'user_id' => 1,
            'catatan_aktivitas' => 'Penulis mengunggah naskah baru beserta 3 berkas syarat awal',
        ]);
    }

    public function test_pengajuan_berurutan_menghasilkan_kode_dan_urutan_kartu_berlanjut(): void
    {
        $this->actingAs($this->penulis())
            ->post(route('penulis.naskah.store'), $this->payloadNaskah(['judul_naskah' => 'Buku Pertama']))
            ->assertSessionHasNoErrors();
        $this->actingAs($this->penulis())
            ->post(route('penulis.naskah.store'), $this->payloadNaskah(['judul_naskah' => 'Buku Kedua']))
            ->assertSessionHasNoErrors();
        $lain = $this->penulisLain();
        $this->actingAs($lain)
            ->post(route('penulis.naskah.store'), $this->payloadNaskah(['judul_naskah' => 'Buku Ketiga']))
            ->assertSessionHasNoErrors();

        $pertama = Naskah::where('judul_naskah', 'Buku Pertama')->firstOrFail();
        $kedua = Naskah::where('judul_naskah', 'Buku Kedua')->firstOrFail();
        $ketiga = Naskah::where('judul_naskah', 'Buku Ketiga')->firstOrFail();

        $this->assertSame(sprintf('NGN-%s-%03d', date('Y'), $pertama->id_naskah), $pertama->kode_naskah);
        $this->assertSame(sprintf('NGN-%s-%03d', date('Y'), $kedua->id_naskah), $kedua->kode_naskah);
        $this->assertSame(sprintf('NGN-%s-%03d', date('Y'), $ketiga->id_naskah), $ketiga->kode_naskah);
        $tahun = date('Y');
        $this->assertSame([
            "NGN-{$tahun}-004",
            "NGN-{$tahun}-005",
            "NGN-{$tahun}-006",
        ], [
            $pertama->kode_naskah,
            $kedua->kode_naskah,
            $ketiga->kode_naskah,
        ]);

        $this->assertSame([1, 2, 3], [$pertama->urutan_kartu, $kedua->urutan_kartu, $ketiga->urutan_kartu]);
        $this->assertSame([1, 1, 1], [$pertama->tahapan_id, $kedua->tahapan_id, $ketiga->tahapan_id]);
        $this->assertSame($lain->id_users, $ketiga->user_id);
    }

    public function test_pengajuan_tanpa_berkas_wajib_ditolak_dan_tidak_menyimpan_apa_pun(): void
    {
        $response = $this->actingAs($this->penulis())
            ->from(route('penulis.dashboard'))
            ->post(route('penulis.naskah.store'), ['judul_naskah' => 'Tanpa Berkas']);

        $response->assertRedirect(route('penulis.dashboard'))
            ->assertSessionHasErrors(['naskah_awal', 'surat_keaslian', 'biografi_penulis']);

        $this->assertDatabaseCount('naskah', 3);
        $this->assertDatabaseCount('berkas_naskah', 17);
        $this->assertDatabaseCount('riwayat_tahapan', 12);
    }

    public function test_pengajuan_menolak_judul_kosong_dan_format_berkas_salah(): void
    {
        $this->actingAs($this->penulis())
            ->from(route('penulis.dashboard'))
            ->post(route('penulis.naskah.store'), $this->payloadNaskah(['judul_naskah' => '']))
            ->assertSessionHasErrors('judul_naskah');

        $this->actingAs($this->penulis())
            ->from(route('penulis.dashboard'))
            ->post(route('penulis.naskah.store'), $this->payloadNaskah([
                'naskah_awal' => $this->berkas('naskah_awal.exe', 50, 'application/x-msdownload'),
            ]))
            ->assertSessionHasErrors('naskah_awal');

        $this->actingAs($this->penulis())
            ->from(route('penulis.dashboard'))
            ->post(route('penulis.naskah.store'), $this->payloadNaskah([
                'surat_keaslian' => $this->berkas('surat_keaslian.png', 50, 'image/png'),
            ]))
            ->assertSessionHasErrors('surat_keaslian');

        $this->actingAs($this->penulis())
            ->from(route('penulis.dashboard'))
            ->post(route('penulis.naskah.store'), $this->payloadNaskah([
                'biografi_penulis' => $this->berkas('profil_penulis.zip', 50, 'application/zip'),
            ]))
            ->assertSessionHasErrors('biografi_penulis');

        $this->assertDatabaseCount('naskah', 3);
        $this->assertDatabaseCount('berkas_naskah', 17);
        $this->assertDatabaseCount('riwayat_tahapan', 12);
    }

    public function test_tamu_dan_penerbit_tidak_bisa_mengajukan_naskah(): void
    {
        $this->post(route('penulis.naskah.store'), $this->payloadNaskah())
            ->assertRedirect(route('login'));

        $this->actingAs($this->penerbit())
            ->post(route('penulis.naskah.store'), $this->payloadNaskah())
            ->assertForbidden();

        $this->assertDatabaseCount('naskah', 3);
        $this->assertDatabaseCount('berkas_naskah', 17);
    }

    public function test_dasbor_penulis_menampilkan_naskah_miliknya_dan_tahap_terkini(): void
    {
        $penulis = $this->penulis();

        $response = $this->actingAs($penulis)->get(route('penulis.dashboard'));
        $response->assertOk();
        foreach (['NGN-2026-001', 'NGN-2026-002', 'NGN-2026-003'] as $kode) {
            $response->assertSee($kode);
        }
        // Naskah dengan pembaruan paling akhir (NGN-2026-003) dipilih otomatis.
        $this->assertSame(3, $response->viewData('selectedNaskah')->id_naskah);
        $response->assertSee('Pengembangan Pendidikan Tinggi Islam');
        $response->assertSee('Naskah sedang diajukan permohonan nomor ISBN ke Perpusnas');

        $response = $this->actingAs($penulis)->get(route('penulis.dashboard', ['naskah' => 1]));
        $response->assertOk();
        $this->assertSame(1, $response->viewData('selectedNaskah')->id_naskah);
        $response->assertSee('Manajemen Sekolah Berbasis Kearifan Lokal Tri Kaya Parisudha');
        $response->assertSee('Mohon periksa margin bab 3 (Ukuran Cetak: Unesco).');
        $response->assertSee('Naskah sedang ditata tata letak isinya oleh Layouter');
    }

    public function test_penulis_tidak_bisa_melihat_naskah_milik_penulis_lain(): void
    {
        $lain = $this->penulisLain();
        $asing = Naskah::create([
            'kode_naskah' => 'NGN-2026-900',
            'user_id' => $lain->id_users,
            'tahapan_id' => 1,
            'judul_naskah' => 'Rahasia Penulis Lain',
            'urutan_kartu' => 4,
        ]);

        $this->actingAs($this->penulis())
            ->get(route('penulis.dashboard', ['naskah' => $asing->id_naskah]))
            ->assertOk()
            ->assertViewHas('selectedNaskah', null)
            ->assertDontSee('Rahasia Penulis Lain');

        $this->actingAs($lain)
            ->get(route('penulis.dashboard', ['naskah' => 1]))
            ->assertOk()
            ->assertViewHas('selectedNaskah', null)
            ->assertDontSee('Manajemen Sekolah Berbasis Kearifan Lokal Tri Kaya Parisudha');
    }

    public function test_penulis_mengunduh_berkas_miliknya_dan_ditolak_untuk_berkas_orang_lain(): void
    {
        $this->actingAs($this->penulis())
            ->get(route('berkas.download', 1))
            ->assertOk()
            ->assertDownload('Naskah_Manajemen_Sekolah.doc');

        $this->actingAs($this->penulisLain())
            ->get(route('berkas.download', 1))
            ->assertForbidden();

        $this->actingAs($this->penerbit())
            ->get(route('berkas.download', 1))
            ->assertOk()
            ->assertDownload('Naskah_Manajemen_Sekolah.doc');

        auth()->logout();
        $this->get(route('berkas.download', 1))->assertRedirect(route('login'));
    }

    public function test_penulis_dan_penerbit_bisa_mengunduh_template_surat_keaslian(): void
    {
        $this->actingAs($this->penulis())
            ->get(route('template.surat-keaslian'))
            ->assertOk()
            ->assertDownload('Template_Surat_Keaslian_Karya_NGN.doc');

        $this->actingAs($this->penerbit())
            ->get(route('template.surat-keaslian'))
            ->assertOk()
            ->assertDownload('Template_Surat_Keaslian_Karya_NGN.doc');

        auth()->logout();
        $this->get(route('template.surat-keaslian'))->assertRedirect(route('login'));
    }

    public function test_penulis_bisa_menghapus_berkas_miliknya_tetapi_tidak_berkas_penerbit(): void
    {
        $berkasSendiri = BerkasNaskah::findOrFail(1); // diunggah penulis (uploaded_by = 1)
        $pathSendiri = $berkasSendiri->path_file;
        Storage::disk('local')->assertExists($pathSendiri);

        $this->actingAs($this->penulis())
            ->from(route('penulis.dashboard'))
            ->delete(route('berkas.destroy', 1))
            ->assertRedirect(route('penulis.dashboard'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('berkas_naskah', ['id_berkas_naskah' => 1]);
        Storage::disk('local')->assertMissing($pathSendiri);

        // Berkas hasil kerja penerbit tidak boleh dihapus penulis.
        $this->actingAs($this->penulis())
            ->delete(route('berkas.destroy', 4))
            ->assertForbidden();
        $this->assertDatabaseHas('berkas_naskah', ['id_berkas_naskah' => 4]);

        // Penulis lain juga tidak boleh menghapus berkas milik penulis pertama.
        $this->actingAs($this->penulisLain())
            ->delete(route('berkas.destroy', 2))
            ->assertForbidden();
        $this->assertDatabaseHas('berkas_naskah', ['id_berkas_naskah' => 2]);

        // Penerbit boleh menghapus berkas pada naskah.
        $pathKedua = BerkasNaskah::findOrFail(2)->path_file;
        $this->actingAs($this->penerbit())
            ->from(route('penerbit.kanban'))
            ->delete(route('berkas.destroy', 2))
            ->assertRedirect(route('penerbit.kanban'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('berkas_naskah', ['id_berkas_naskah' => 2]);
        Storage::disk('local')->assertMissing($pathKedua);
    }

    public function test_pemantauan_penulis_berubah_setelah_kartu_dipindahkan_penerbit(): void
    {
        $this->actingAs($this->penerbit())
            ->postJson(route('penerbit.naskah.move', 1), [
                'tahapan_id' => 5,
                'catatan_aktivitas' => 'Layout selesai, lanjut ke desain sampul',
            ])
            ->assertOk();

        $response = $this->actingAs($this->penulis())
            ->get(route('penulis.dashboard', ['naskah' => 1]));

        $response->assertOk();
        $response->assertSee('Naskah sedang dibuatkan desain sampul (cover) oleh Layouter');
        $response->assertSee('Layout selesai, lanjut ke desain sampul');
        $this->assertSame(5, $response->viewData('selectedNaskah')->tahapan_id);
        $this->assertDatabaseHas('riwayat_tahapan', [
            'naskah_id' => 1,
            'tahapan_id' => 5,
            'catatan_aktivitas' => 'Layout selesai, lanjut ke desain sampul',
        ]);
    }
}
