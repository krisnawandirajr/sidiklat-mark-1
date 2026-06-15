<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RealisasiDiklat extends Model
{
    protected $table = 'realisasi_diklat';

    protected $fillable = [
        'rencana_id', 'user_id', 'nama_aktual', 'penyelenggara_aktual',
        'lokasi_aktual', 'tgl_mulai_aktual', 'tgl_selesai_aktual',
        'durasi_jp_aktual', 'anggaran_aktual', 'no_sertifikat',
        'sertifikat_path', 'tgl_upload_sertifikat', 'keterangan_beda', 'status',
    ];

    public function rencana()
    {
        return $this->belongsTo(RencanaDiklat::class, 'rencana_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}