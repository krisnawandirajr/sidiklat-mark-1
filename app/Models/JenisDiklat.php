<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisDiklat extends Model
{
    protected $table = 'jenis_diklat';
    public $timestamps = false;

    protected $fillable = ['kode', 'nama', 'deskripsi'];

    public function rencanaDiklat()
    {
        return $this->hasMany(RencanaDiklat::class, 'jenis_diklat_id');
    }
}