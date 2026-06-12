<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RencanaDiklat extends Model
{
    protected $table = 'rencana_diklat';

    protected $fillable = [
        'user_id', 'jenis_diklat_id', 'nama_diklat', 'penyelenggara',
        'lokasi', 'tgl_mulai', 'tgl_selesai', 'durasi_jp',
        'anggaran', 'sumber_anggaran', 'tujuan', 'kompetensi',
        'status', 'catatan_admin',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function jenisDiklat()
    {
        return $this->belongsTo(JenisDiklat::class, 'jenis_diklat_id');
    }

    public function realisasi()
    {
        return $this->hasOne(RealisasiDiklat::class, 'rencana_id');
    }
}