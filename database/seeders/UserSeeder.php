<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            'nip'      => '000000000000000000',
            'nama'     => 'Administrator',
            'email'    => 'admin@sidiklat.local',
            'password' => Hash::make('admin123'),
            'jabatan'  => 'Administrator',
            'bidang'   => 'Umum',
            'role'     => 'admin',
            'aktif'    => 1,
        ]);
    }
}