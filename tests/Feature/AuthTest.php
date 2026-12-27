<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedSistem();
    }

    public function test_tamu_diarahkan_ke_halaman_masuk_saat_membuka_halaman_terproteksi(): void
    {
        $this->get(route('penulis.dashboard'))->assertRedirect(route('login'));
        $this->get(route('penerbit.kanban'))->assertRedirect(route('login'));
        $this->get(route('penerbit.tahapan.index'))->assertRedirect(route('login'));
    }

    public function test_pengguna_terautentikasi_diarahkan_sesuai_peran_saat_membuka_halaman_awal(): void
    {
        $this->actingAs($this->penulis())
            ->get('/')
            ->assertRedirect(route('penulis.dashboard'));

        $this->actingAs($this->penerbit())
            ->get('/')
            ->assertRedirect(route('penerbit.kanban'));
    }

    public function test_login_penulis_dan_penerbit_diarahkan_ke_portal_masing_masing(): void
    {
        $this->post('/login', [
            'no_hp' => '081234567890',
            'password' => 'password123',
        ])->assertRedirect(route('penulis.dashboard'));
        $this->assertAuthenticatedAs($this->penulis());

        $this->post('/logout');

        $this->post('/login', [
            'no_hp' => '082345678901',
            'password' => 'password123',
        ])->assertRedirect(route('penerbit.kanban'));
        $this->assertAuthenticatedAs($this->penerbit());
    }

    public function test_login_gagal_dengan_password_salah_atau_nomor_tidak_terdaftar(): void
    {
        $this->from('/login')->post('/login', [
            'no_hp' => '081234567890',
            'password' => 'password-salah',
        ])->assertRedirect('/login')->assertSessionHasErrors('no_hp');
        $this->assertGuest();

        $this->from('/login')->post('/login', [
            'no_hp' => '080000000000',
            'password' => 'password123',
        ])->assertRedirect('/login')->assertSessionHasErrors('no_hp');
        $this->assertGuest();
    }

    public function test_login_menolak_input_kosong(): void
    {
        $this->post('/login', [])
            ->assertSessionHasErrors(['no_hp', 'password']);

        $this->assertGuest();
    }

    public function test_registrasi_membuat_akun_penulis_dengan_password_ter_hash(): void
    {
        $this->post('/register', [
            'nama_lengkap' => 'Penulis Baru',
            'no_hp' => '085712345678',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('penulis.dashboard'));

        $user = User::where('no_hp', '085712345678')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertSame('penulis', $user->role);
        $this->assertSame('Penulis Baru', $user->nama_lengkap);
        $this->assertNotSame('rahasia123', $user->password);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
    }

    public function test_registrasi_tidak_bisa_membuat_peran_penerbit(): void
    {
        $this->post('/register', [
            'nama_lengkap' => 'Orang Iseng',
            'no_hp' => '085799990000',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'penerbit',
        ])->assertRedirect(route('penulis.dashboard'));

        $this->assertDatabaseHas('users', [
            'no_hp' => '085799990000',
            'role' => 'penulis',
        ]);
        $this->assertDatabaseMissing('users', [
            'no_hp' => '085799990000',
            'role' => 'penerbit',
        ]);
    }

    public function test_registrasi_menolak_nomor_hp_duplikat_dan_password_tidak_valid(): void
    {
        $this->post('/register', [
            'nama_lengkap' => 'Duplikat',
            'no_hp' => '081234567890',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors('no_hp');
        $this->assertGuest();
        $this->assertSame(2, User::count());

        $this->post('/register', [
            'nama_lengkap' => 'Tidak Cocok',
            'no_hp' => '085711112222',
            'password' => 'rahasia123',
            'password_confirmation' => 'berbeda123',
        ])->assertSessionHasErrors('password');
        $this->assertGuest();

        $this->post('/register', [
            'nama_lengkap' => 'Terlalu Pendek',
            'no_hp' => '085733334444',
            'password' => '12345',
            'password_confirmation' => '12345',
        ])->assertSessionHasErrors('password');
        $this->assertGuest();
        $this->assertSame(2, User::count());
    }

    public function test_logout_mengakhiri_sesi_pengguna(): void
    {
        $this->actingAs($this->penulis())
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_penulis_dan_penerbit_tidak_bisa_saling_masuk_portal(): void
    {
        $this->actingAs($this->penulis())
            ->get(route('penerbit.kanban'))
            ->assertForbidden();
        $this->actingAs($this->penulis())
            ->get(route('penerbit.tahapan.index'))
            ->assertForbidden();

        $this->actingAs($this->penerbit())
            ->get(route('penulis.dashboard'))
            ->assertForbidden();
    }

    public function test_lacak_publik_menampilkan_progres_tanpa_tautan_unduh_berkas(): void
    {
        $response = $this->get('/lacak?kode=ngn-2026-001');

        $response->assertOk();
        $response->assertSee('NGN-2026-001');
        $response->assertSee('Manajemen Sekolah Berbasis Kearifan Lokal Tri Kaya Parisudha');
        $response->assertSee('Dr. Anak Agung Gede Agung, M.Pd.');
        $response->assertSee('Penyuntingan selesai');
        $response->assertSee('Tahap aktif');
        $response->assertSee('Tahap 4 dari 8');
        $response->assertDontSee('/berkas/', false);
        $response->assertDontSee('Unduh');

        $this->assertSame('NGN-2026-001', $response->viewData('kode'));
        $this->assertSame('Layout', $response->viewData('hasil')->nama_tahapan);
        $this->assertSame(4, $response->viewData('riwayat')->count());
    }

    public function test_lacak_publik_menangani_kode_tidak_ditemukan_dan_kode_kosong(): void
    {
        $this->get('/lacak?kode=NGN-9999-999')
            ->assertOk()
            ->assertSee('Kode tidak ditemukan')
            ->assertViewHas('hasil', null);

        $this->get('/lacak')
            ->assertOk()
            ->assertDontSee('Kode tidak ditemukan')
            ->assertViewHas('hasil', null)
            ->assertViewHas('riwayat', fn ($riwayat) => $riwayat->isEmpty());
    }
}
