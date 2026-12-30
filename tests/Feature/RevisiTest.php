<?php

namespace Tests\Feature;

use App\Models\BerkasNaskah;
use App\Models\Naskah;
use App\Models\RiwayatTahapan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RevisiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedSistem();
        Storage::fake('local');
    }

    private function naskahLayout(): Naskah
    {
        return Naskah::where('kode_naskah', 'NGN-2026-001')->firstOrFail();
    }

    public function test_penerbit_meminta_revisi_tanpa_memundurkan_tahap(): void
    {
        $naskah = $this->naskahLayout();
        $tahapAwal = $naskah->tahapan_id;

        $this->actingAs($this->penerbit())
            ->post(route('penerbit.naskah.revisi', $naskah), ['alasan_revisi' => 'Typo halaman 42'])
            ->assertRedirect();

        $naskah->refresh();
        $this->assertSame('diminta', $naskah->status_revisi);
        $this->assertSame('Typo halaman 42', $naskah->catatan_revisi);
        $this->assertSame($tahapAwal, $naskah->tahapan_id);
        $this->assertTrue(
            RiwayatTahapan::where('naskah_id', $naskah->id_naskah)
                ->where('catatan_aktivitas', 'like', 'Revisi diminta%')->exists()
        );
    }

    public function test_alasan_revisi_wajib_diisi(): void
    {
        $naskah = $this->naskahLayout();

        $this->actingAs($this->penerbit())
            ->post(route('penerbit.naskah.revisi', $naskah), ['alasan_revisi' => ''])
            ->assertSessionHasErrors('alasan_revisi', null, 'revisi');

        $this->assertNull($naskah->fresh()->status_revisi);
    }

    public function test_penulis_mengirim_berkas_revisi_pada_naskahnya(): void
    {
        $naskah = $this->naskahLayout();
        $naskah->update(['status_revisi' => 'diminta', 'catatan_revisi' => 'Typo']);

        $this->actingAs($this->penulis())
            ->post(route('penulis.naskah.revisi', $naskah), [
                'file_revisi' => $this->berkas('revisi.docx', 100, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'),
                'catatan_penulis' => 'Sudah diperbaiki',
            ])
            ->assertRedirect();

        $this->assertSame('dikirim', $naskah->fresh()->status_revisi);
        $this->assertTrue(
            BerkasNaskah::where('naskah_id', $naskah->id_naskah)->where('jenis_berkas', 'revisi_penulis')->exists()
        );
        $this->assertTrue(
            RiwayatTahapan::where('naskah_id', $naskah->id_naskah)
                ->where('catatan_aktivitas', 'like', 'Penulis mengirim berkas revisi%')->exists()
        );
    }

    public function test_penulis_tidak_bisa_kirim_revisi_jika_tidak_diminta(): void
    {
        $naskah = $this->naskahLayout();

        $this->actingAs($this->penulis())
            ->post(route('penulis.naskah.revisi', $naskah), [
                'file_revisi' => $this->berkas('revisi.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHas('error');

        $this->assertFalse(BerkasNaskah::where('jenis_berkas', 'revisi_penulis')->exists());
    }

    public function test_penulis_lain_tidak_boleh_mengirim_revisi_naskah_orang(): void
    {
        $naskah = $this->naskahLayout();
        $naskah->update(['status_revisi' => 'diminta', 'catatan_revisi' => 'Typo']);

        $this->actingAs($this->penulisLain())
            ->post(route('penulis.naskah.revisi', $naskah), [
                'file_revisi' => $this->berkas('revisi.pdf', 100, 'application/pdf'),
            ])
            ->assertForbidden();
    }

    public function test_penerbit_menyelesaikan_revisi(): void
    {
        $naskah = $this->naskahLayout();
        $naskah->update(['status_revisi' => 'dikirim', 'catatan_revisi' => 'Typo']);

        $this->actingAs($this->penerbit())
            ->post(route('penerbit.naskah.revisi.selesai', $naskah))
            ->assertRedirect();

        $naskah->refresh();
        $this->assertNull($naskah->status_revisi);
        $this->assertNull($naskah->catatan_revisi);
    }

    public function test_kartu_direvisi_tidak_bisa_pindah_tahap_tetapi_setelah_selesai_bisa(): void
    {
        $naskah = $this->naskahLayout();
        $naskah->update(['status_revisi' => 'diminta', 'catatan_revisi' => 'Typo']);
        $tahapBerikut = \App\Models\Tahapan::where('urutan', $naskah->tahapan->urutan + 1)->firstOrFail();

        $this->actingAs($this->penerbit())
            ->postJson(route('penerbit.naskah.move', $naskah), ['tahapan_id' => $tahapBerikut->id_tahapan])
            ->assertStatus(422);
        $this->assertNotSame($tahapBerikut->id_tahapan, $naskah->fresh()->tahapan_id);

        $naskah->update(['status_revisi' => null, 'catatan_revisi' => null]);

        $this->actingAs($this->penerbit())
            ->postJson(route('penerbit.naskah.move', $naskah), ['tahapan_id' => $tahapBerikut->id_tahapan])
            ->assertOk();
        $this->assertSame($tahapBerikut->id_tahapan, $naskah->fresh()->tahapan_id);
    }

    public function test_badge_revisi_tampil_di_kanban_dan_portal_penulis(): void
    {
        $naskah = $this->naskahLayout();
        $naskah->update(['status_revisi' => 'diminta', 'catatan_revisi' => 'Typo halaman 42']);

        $this->actingAs($this->penerbit())->get(route('penerbit.kanban'))
            ->assertOk()->assertSee('data-revisi="diminta"', false);

        $this->actingAs($this->penulis())->get(route('penulis.dashboard', ['naskah' => $naskah->id_naskah]))
            ->assertOk()
            ->assertSee('Revisi diminta')
            ->assertSee('Typo halaman 42')
            ->assertSee('Kirim revisi');
    }
}
