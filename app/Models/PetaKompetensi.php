<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PetaKompetensi extends Model
{
    protected $table = 'peta_kompetensi';

    protected $fillable = [
        'user_id', 'nama_kompetensi', 'bidang_kompetensi',
        'level', 'tahun', 'sumber', 'keterangan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}