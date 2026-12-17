<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tahapan extends Model
{
    protected $table = 'tahapan';
    protected $primaryKey = 'id_tahapan';
    public $timestamps = false;

    protected $fillable = [
        'nama_tahapan',
        'urutan',
        'keterangan_status',
    ];

    public function naskah()
    {
        return $this->hasMany(Naskah::class, 'tahapan_id', 'id_tahapan')
            ->orderBy('urutan_kartu');
    }
}
