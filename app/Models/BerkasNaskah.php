<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BerkasNaskah extends Model
{
    protected $table = 'berkas_naskah';
    protected $primaryKey = 'id_berkas_naskah';
    public $timestamps = false;

    protected $fillable = [
        'naskah_id',
        'uploaded_by',
        'tahapan_id',
        'jenis_berkas',
        'nama_file_asli',
        'path_file',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public const JENIS_LABELS = [
        'naskah_awal' => 'Naskah Awal',
        'surat_keaslian' => 'Surat Keaslian Karya',
        'biografi_penulis' => 'Profil Penulis',
        'hasil_editing' => 'Hasil Penyuntingan (Editing)',
        'hasil_layout' => 'Hasil Tata Letak (Layout)',
        'label_isbn' => 'Label & Barcode ISBN',
        'desain_sampul' => 'Desain Sampul Final',
        'revisi_penulis' => 'Berkas Revisi Penulis',
    ];

    public function getLabelJenisAttribute(): string
    {
        return self::JENIS_LABELS[$this->jenis_berkas] ?? $this->jenis_berkas;
    }

    public function isBerkasPenulis(): bool
    {
        return in_array($this->jenis_berkas, ['naskah_awal', 'surat_keaslian', 'biografi_penulis', 'revisi_penulis'], true);
    }

    public function naskah()
    {
        return $this->belongsTo(Naskah::class, 'naskah_id', 'id_naskah');
    }

    public function pengunggah()
    {
        return $this->belongsTo(User::class, 'uploaded_by', 'id_users');
    }

    public function tahapan()
    {
        return $this->belongsTo(Tahapan::class, 'tahapan_id', 'id_tahapan');
    }
}
