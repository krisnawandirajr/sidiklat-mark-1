<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = [
    'nip', 'nama', 'email', 'password',
    'jabatan', 'pangkat_golongan', 'bidang', 'no_hp', 'foto', 'role', 'aktif',
];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function rencanaDiklat()
    {
        return $this->hasMany(RencanaDiklat::class, 'user_id');
    }

    public function realisasiDiklat()
    {
        return $this->hasMany(RealisasiDiklat::class, 'user_id');
    }

    public function petaKompetensi()
    {
        return $this->hasMany(PetaKompetensi::class, 'user_id');
    }
}