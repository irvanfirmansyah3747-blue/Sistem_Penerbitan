<?php

namespace Tests\Feature;

use App\Models\Tahapan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TahapanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedSistem();
    }

    public function test_penerbit_melihat_halaman_pengaturan_tahapan(): void
    {
        $response = $this->actingAs($this->penerbit())->get(route('penerbit.tahapan.index'));

        $response->assertOk();
        $response->assertSee('Tahapan penerbitan');
        $response->assertSee('Tambah tahapan baru');
        $response->assertSee('Naskah Masuk');
        $response->assertSee('Siap Cetak');
        $response->assertViewHas('tahapanList', fn ($list) => $list->count() === 8);
    }

    public function test_penerbit_menambah_tahapan_baru(): void
    {
        $response = $this->actingAs($this->penerbit())
            ->from(route('penerbit.tahapan.index'))
            ->post(route('penerbit.tahapan.store'), [
                'nama_tahapan' => 'Revisi Penulis',
                'urutan' => 9,
                'keterangan_status' => 'Naskah sedang direvisi oleh penulis',
            ]);

        $response->assertRedirect(route('penerbit.tahapan.index'))->assertSessionHas('success');
        $this->assertDatabaseHas('tahapan', [
            'nama_tahapan' => 'Revisi Penulis',
            'urutan' => 9,
            'keterangan_status' => 'Naskah sedang direvisi oleh penulis',
        ]);
        $this->assertSame(9, Tahapan::count());
    }

    public function test_tambah_tahapan_menolak_input_tidak_valid(): void
    {
        $this->actingAs($this->penerbit())
            ->from(route('penerbit.tahapan.index'))
            ->post(route('penerbit.tahapan.store'), [])
            ->assertSessionHasErrors(['nama_tahapan', 'urutan', 'keterangan_status']);

        $this->actingAs($this->penerbit())
            ->from(route('penerbit.tahapan.index'))
            ->post(route('penerbit.tahapan.store'), [
                'nama_tahapan' => 'Tahap Salah',
                'urutan' => 0,
                'keterangan_status' => 'x',
            ])
            ->assertSessionHasErrors('urutan');

        $this->actingAs($this->penerbit())
            ->from(route('penerbit.tahapan.index'))
            ->post(route('penerbit.tahapan.store'), [
                'nama_tahapan' => str_repeat('a', 51),
                'urutan' => 'bukan-angka',
                'keterangan_status' => str_repeat('b', 151),
            ])
            ->assertSessionHasErrors(['nama_tahapan', 'urutan', 'keterangan_status']);

        $this->assertSame(8, Tahapan::count());
    }

    public function test_penerbit_memperbarui_tahapan_dan_teks_status_penulis_ikut_berubah(): void
    {
        $response = $this->actingAs($this->penerbit())
            ->from(route('penerbit.tahapan.index'))
            ->put(route('penerbit.tahapan.update', 4), [
                'nama_tahapan' => 'Layout & Tata Letak',
                'urutan' => 4,
                'keterangan_status' => 'Naskah sedang ditata letak oleh tim Layout',
            ]);

        $response->assertRedirect(route('penerbit.tahapan.index'))->assertSessionHas('success');
        $this->assertDatabaseHas('tahapan', [
            'id_tahapan' => 4,
            'nama_tahapan' => 'Layout & Tata Letak',
            'keterangan_status' => 'Naskah sedang ditata letak oleh tim Layout',
        ]);

        $this->actingAs($this->penulis())
            ->get(route('penulis.dashboard', ['naskah' => 1]))
            ->assertOk()
            ->assertSee('Naskah sedang ditata letak oleh tim Layout');
    }

    public function test_update_tahapan_menolak_input_tidak_valid(): void
    {
        $this->actingAs($this->penerbit())
            ->from(route('penerbit.tahapan.index'))
            ->put(route('penerbit.tahapan.update', 4), ['nama_tahapan' => ''])
            ->assertSessionHasErrors(['nama_tahapan', 'urutan', 'keterangan_status']);

        $this->assertDatabaseHas('tahapan', [
            'id_tahapan' => 4,
            'nama_tahapan' => 'Layout',
        ]);
    }

    public function test_penerbit_menghapus_tahapan_yang_belum_dipakai(): void
    {
        $baru = Tahapan::create([
            'nama_tahapan' => 'Tahap Sementara',
            'urutan' => 9,
            'keterangan_status' => 'Belum dipakai naskah mana pun',
        ]);

        $this->actingAs($this->penerbit())
            ->from(route('penerbit.tahapan.index'))
            ->delete(route('penerbit.tahapan.destroy', $baru))
            ->assertRedirect(route('penerbit.tahapan.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('tahapan', ['id_tahapan' => $baru->id_tahapan]);
        $this->assertSame(8, Tahapan::count());
    }

    public function test_tahapan_yang_masih_dipakai_naskah_atau_riwayat_tidak_bisa_dihapus(): void
    {
        // Tahap 4 masih ditempati naskah NGN-2026-001 dan punya riwayat.
        $this->actingAs($this->penerbit())
            ->from(route('penerbit.tahapan.index'))
            ->delete(route('penerbit.tahapan.destroy', 4))
            ->assertRedirect(route('penerbit.tahapan.index'))
            ->assertSessionHasErrors('tahapan');
        $this->assertDatabaseHas('tahapan', ['id_tahapan' => 4]);

        // Tahap 2 tidak ditempati kartu, tetapi masih dirujuk riwayat tahapan.
        $this->assertDatabaseMissing('naskah', ['tahapan_id' => 2]);
        $this->actingAs($this->penerbit())
            ->from(route('penerbit.tahapan.index'))
            ->delete(route('penerbit.tahapan.destroy', 2))
            ->assertRedirect(route('penerbit.tahapan.index'))
            ->assertSessionHasErrors('tahapan');
        $this->assertDatabaseHas('tahapan', ['id_tahapan' => 2]);

        $this->assertSame(8, Tahapan::count());
    }

    public function test_penulis_dan_tamu_tidak_bisa_mengelola_master_tahapan(): void
    {
        $this->actingAs($this->penulis())->get(route('penerbit.tahapan.index'))->assertForbidden();
        $this->actingAs($this->penulis())->post(route('penerbit.tahapan.store'), [
            'nama_tahapan' => 'Tahap Liar',
            'urutan' => 9,
            'keterangan_status' => 'x',
        ])->assertForbidden();
        $this->actingAs($this->penulis())->put(route('penerbit.tahapan.update', 4), [
            'nama_tahapan' => 'Diubah Penulis',
            'urutan' => 4,
            'keterangan_status' => 'x',
        ])->assertForbidden();
        $this->actingAs($this->penulis())->delete(route('penerbit.tahapan.destroy', 8))->assertForbidden();

        $this->assertDatabaseHas('tahapan', ['id_tahapan' => 4, 'nama_tahapan' => 'Layout']);
        $this->assertDatabaseHas('tahapan', ['id_tahapan' => 8]);
        $this->assertSame(8, Tahapan::count());

        auth()->logout();

        $this->get(route('penerbit.tahapan.index'))->assertRedirect(route('login'));
        $this->post(route('penerbit.tahapan.store'), [])->assertRedirect(route('login'));
        $this->put(route('penerbit.tahapan.update', 4), [])->assertRedirect(route('login'));
        $this->delete(route('penerbit.tahapan.destroy', 4))->assertRedirect(route('login'));
    }

    public function test_hapus_tahapan_tidak_ada_404(): void
    {
        $this->actingAs($this->penerbit())
            ->delete(route('penerbit.tahapan.destroy', 999))
            ->assertNotFound();
    }
}
