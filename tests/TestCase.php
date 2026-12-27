<?php

namespace Tests;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

abstract class TestCase extends BaseTestCase
{
    public const MIME_DOCX = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';

    /**
     * Siapkan data sampel sistem (2 user, 8 tahapan, 3 naskah) pada disk storage palsu.
     */
    protected function seedSistem(): void
    {
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);
    }

    protected function penulis(): User
    {
        return User::findOrFail(1);
    }

    protected function penerbit(): User
    {
        return User::findOrFail(2);
    }

    protected function penulisLain(string $noHp = '089900001111'): User
    {
        return User::create([
            'nama_lengkap' => 'Penulis Pembanding',
            'no_hp' => $noHp,
            'password' => 'password123',
            'role' => 'penulis',
        ]);
    }

    protected function berkas(string $nama, int $kb, string $mime): UploadedFile
    {
        return UploadedFile::fake()->create($nama, $kb, $mime);
    }

    protected function payloadNaskah(array $override = []): array
    {
        return array_merge([
            'judul_naskah' => 'Buku Uji Coba Baru',
            'naskah_awal' => $this->berkas('naskah_awal.docx', 150, self::MIME_DOCX),
            'surat_keaslian' => $this->berkas('surat_keaslian.pdf', 120, 'application/pdf'),
            'biografi_penulis' => $this->berkas('profil_penulis.pdf', 100, 'application/pdf'),
        ], $override);
    }
}
