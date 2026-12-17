<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatTahapan extends Model
{
    protected $table = 'riwayat_tahapan';
    protected $primaryKey = 'id_riwayat_tahapan';
    public $timestamps = false;

    protected $fillable = [
        'naskah_id',
        'tahapan_id',
        'user_id',
        'catatan_aktivitas',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function naskah()
    {
        return $this->belongsTo(Naskah::class, 'naskah_id', 'id_naskah');
    }

    public function tahapan()
    {
        return $this->belongsTo(Tahapan::class, 'tahapan_id', 'id_tahapan');
    }

    public function pelaku()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_users');
    }
}
