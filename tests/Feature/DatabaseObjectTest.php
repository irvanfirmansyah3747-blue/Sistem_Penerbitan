<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DatabaseObjectTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedSistem();
    }

    public function test_view_m_monitoring_naskah_menggabungkan_naskah_penulis_dan_tahapan(): void
    {
        $this->assertSame(3, DB::table('v_monitoring_naskah')->count());

        $row = DB::table('v_monitoring_naskah')->where('kode_naskah', 'NGN-2026-001')->first();

        $this->assertNotNull($row);
        $this->assertSame(1, (int) $row->id_naskah);
        $this->assertSame('Manajemen Sekolah Berbasis Kearifan Lokal Tri Kaya Parisudha', $row->judul_naskah);
        $this->assertSame('Dr. Anak Agung Gede Agung, M.Pd.', $row->nama_penulis);
        $this->assertSame('081234567890', $row->no_hp_penulis);
        $this->assertSame('Layout', $row->nama_tahapan);
        $this->assertSame(4, (int) $row->urutan_tahapan);
        $this->assertSame('Naskah sedang ditata tata letak isinya oleh Layouter', $row->keterangan_status);
    }

    public function test_view_m_monitoring_naskah_ikut_berubah_saat_kartu_dipindahkan(): void
    {
        $this->actingAs($this->penerbit())
            ->postJson(route('penerbit.naskah.move', 1), ['tahapan_id' => 5])
            ->assertOk();

        $row = DB::table('v_monitoring_naskah')->where('id_naskah', 1)->first();

        $this->assertSame('Desain Sampul', $row->nama_tahapan);
        $this->assertSame(5, (int) $row->urutan_tahapan);
    }

    public function test_user_yang_masih_memiliki_naskah_tidak_bisa_dihapus(): void
    {
        $this->expectException(QueryException::class);

        User::findOrFail(1)->delete();
    }
}
