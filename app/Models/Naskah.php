<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Naskah extends Model
{
    protected $table = 'naskah';
    protected $primaryKey = 'id_naskah';

    protected $fillable = [
        'kode_naskah',
        'user_id',
        'tahapan_id',
        'judul_naskah',
        'catatan_penerbit',
        'status_revisi',
        'catatan_revisi',
        'urutan_kartu',
    ];

    public function sedangRevisi(): bool
    {
        return !empty($this->status_revisi);
    }

    public function penulis()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_users');
    }

    public function tahapan()
    {
        return $this->belongsTo(Tahapan::class, 'tahapan_id', 'id_tahapan');
    }

    public function berkas()
    {
        return $this->hasMany(BerkasNaskah::class, 'naskah_id', 'id_naskah')
            ->orderByDesc('created_at');
    }

    public function riwayat()
    {
        return $this->hasMany(RiwayatTahapan::class, 'naskah_id', 'id_naskah')
            ->orderByDesc('created_at');
    }
}
