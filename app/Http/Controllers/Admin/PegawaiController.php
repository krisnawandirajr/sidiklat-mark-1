<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Rap2hpoutre\FastExcel\FastExcel;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawai = User::where('role', 'pegawai')
            // SKOR MUTLAK: Semakin kecil angka, semakin di atas posisinya
            ->orderByRaw("CASE 
                -- LEVEL 1: PIMPINAN PUNCAK
                WHEN jabatan = 'Inspektur' OR jabatan LIKE 'Inspektur Daerah%' THEN 100
                WHEN jabatan LIKE '%Sekretaris%' THEN 200
                WHEN jabatan LIKE '%Kasubag Umum%' OR jabatan LIKE '%Kepala Sub Bagian Umum%' THEN 300
                
                -- LEVEL 2: BIDANG UMUM
                WHEN bidang LIKE '%Umum%' AND jabatan LIKE '%Inspektur Pembantu%' THEN 400
                WHEN bidang LIKE '%Umum%' THEN 410 -- Untuk staf/fungsional di bidang umum
                
                -- LEVEL 3: BIDANG SEKRETARIAT
                WHEN bidang LIKE '%Sekretariat%' AND jabatan LIKE '%Inspektur Pembantu%' THEN 500
                WHEN bidang LIKE '%Sekretariat%' THEN 510
                
                -- LEVEL 4: IRBAN 1
                WHEN (bidang LIKE '%Inspektur Pembantu I%' OR bidang LIKE '%Irban I%' OR bidang LIKE '%Inspektur Pembantu Wilayah I%') AND jabatan LIKE '%Inspektur Pembantu I%' THEN 600
                WHEN (bidang LIKE '%Inspektur Pembantu I%' OR bidang LIKE '%Irban I%' OR bidang LIKE '%Inspektur Pembantu Wilayah I%') THEN 610
                
                -- LEVEL 5: IRBAN 2
                WHEN (bidang LIKE '%Inspektur Pembantu II%' OR bidang LIKE '%Irban II%' OR bidang LIKE '%Inspektur Pembantu Wilayah II%') AND jabatan LIKE '%Inspektur Pembantu Khusus II%' THEN 700
                WHEN (bidang LIKE '%Inspektur Pembantu II%' OR bidang LIKE '%Irban II%' OR bidang LIKE '%Inspektur Pembantu Wilayah II%') THEN 710
                
                -- LEVEL 6: IRBAN 3
                WHEN (bidang LIKE '%Inspektur Pembantu III%' OR bidang LIKE '%Irban III%' OR bidang LIKE '%Inspektur Pembantu Wilayah III%') AND jabatan LIKE '%Inspektur Pembantu Khusus III%' THEN 800
                WHEN (bidang LIKE '%Inspektur Pembantu III%' OR bidang LIKE '%Irban III%' OR bidang LIKE '%Inspektur Pembantu Wilayah III%') THEN 810
                
                -- LEVEL 7: IRBAN KHUSUS
                WHEN (bidang LIKE '%Inspektur Pembantu Khusus%' OR bidang LIKE '%Inspektur Pembantu Investigasi%') AND jabatan LIKE '%Inspektur Pembantu Khusus%' THEN 900
                WHEN (bidang LIKE '%Inspektur Pembantu Khusus%' OR bidang LIKE '%Inspektur Pembantu Investigasi%') THEN 910
                
                -- Lain-lain
                ELSE 9999 
            END ASC")
            
            // Setelah dikunci posisinya (struktural di atas, fungsional/staf di bawahnya),
            // barulah kita urutkan pangkatnya DARI YANG TERTINGGI (desc) KE TERENDAH.
            ->orderBy('Pangkat_golongan', 'asc')
            
            // Urutan abjad nama jika ada yang persis sama
            ->orderBy('nama', 'asc')
            ->paginate(40);
            
        return view('admin.pegawai.index', compact('pegawai'));
    }

    public function create()
    {
        return view('admin.pegawai.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip'     => 'required|digits_between:1,18|unique:users,nip',
            'nama'    => 'required|string|max:150',
            'email'   => 'required|email|unique:users,email',
            'jabatan' => 'required|string|max:150',
            'bidang'  => 'required|string|max:100',
            'pangkat_golongan' => 'nullable|string|max:50',
            'no_hp'   => 'nullable|string|max:20',
            'password'=> 'required|min:6|confirmed',
        ]);

        User::create([
            'nip'              => $request->nip,
            'nama'             => $request->nama,
            'email'            => $request->email,
            'password'         => Hash::make($request->password),
            'jabatan'          => $request->jabatan,
            'pangkat_golongan' => $request->pangkat_golongan,
            'bidang'           => $request->bidang,
            'no_hp'            => $request->no_hp,
            'role'             => 'pegawai',
            'aktif'            => 1,
        ]);

        return redirect('/admin/pegawai')->with('success', 'Pegawai berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.pegawai.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'nip'     => 'required|digits_between:1,18|unique:users,nip,' . $user->id,
            'nama'    => 'required|string|max:150',
            'email'   => 'required|email|unique:users,email,' . $user->id,
            'jabatan' => 'required|string|max:150',
            'bidang'  => 'required|string|max:100',
            'no_hp'   => 'nullable|string|max:20',
        ]);

        $user->update($request->only('nip','nama','email','jabatan','pangkat_golongan','bidang','no_hp'));

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:6|confirmed']);
            $user->update(['password' => Hash::make($request->password)]);
        }

        return redirect('/admin/pegawai')->with('success', 'Data pegawai berhasil diupdate.');
    }

    public function destroy(User $user)
    {
        $user->update(['aktif' => 0]);
        return redirect('/admin/pegawai')->with('success', 'Pegawai berhasil dinonaktifkan.');
    }
    public function hapusPermanen(User $user)
    {
    $user->delete();
    return redirect('/admin/pegawai')->with('success', 'Pegawai berhasil dihapus permanen.');
    }
    public function aktifkan(User $user)
    {
    $user->update(['aktif' => 1]);
    return redirect('/admin/pegawai')->with('success', 'Pegawai berhasil diaktifkan kembali.');
    }

    public function templateExcel()
{
    $template = collect([
        [
            'nip'              => '199001012015031001',
            'nama'             => 'Contoh Nama Pegawai',
            'email'            => 'contoh@sidiklat.local',
            'jabatan'          => 'Auditor',
            'pangkat_golongan' => 'Penata Muda / III-a',
            'bidang'           => 'Bidang Teknis',
            'no_hp'            => '08123456789',
            'password'         => 'password123',
        ]
    ]);

    return (new FastExcel($template))->download('Template_Import_Pegawai.xlsx');
}

public function importExcel(Request $request)
{
    $request->validate([
        'file_excel' => 'required|file|mimes:xlsx,xls|max:5120',
    ]);

    $file    = $request->file('file_excel');
    $berhasil = 0;
    $gagal    = 0;
    $errors   = [];

    (new FastExcel)->import($file, function($row) use (&$berhasil, &$gagal, &$errors) {
        // Skip baris kosong
        if (empty($row['nip']) || empty($row['nama'])) return;

        // Cek duplikat NIP atau email
        if (\App\Models\User::where('nip', $row['nip'])->exists()) {
            $errors[] = "NIP {$row['nip']} ({$row['nama']}) sudah ada — dilewati.";
            $gagal++;
            return;
        }
        if (\App\Models\User::where('email', $row['email'])->exists()) {
            $errors[] = "Email {$row['email']} ({$row['nama']}) sudah ada — dilewati.";
            $gagal++;
            return;
        }

        try {
            \App\Models\User::create([
                'nip'      => trim($row['nip']),
                'nama'     => trim($row['nama']),
                'email'    => trim($row['email']),
                'password' => \Illuminate\Support\Facades\Hash::make($row['password'] ?? 'sidiklat123'),
                'jabatan'  => trim($row['jabatan'] ?? '-'),
                'pangkat_golongan' => trim($row['pangkat_golongan'] ?? ''),
                'bidang'   => trim($row['bidang'] ?? 'Umum'),
                'no_hp'    => trim($row['no_hp'] ?? ''),
                'role'     => 'pegawai',
                'aktif'    => 1,
            ]);
            $berhasil++;
        } catch (\Exception $e) {
            $errors[] = "Gagal import {$row['nama']}: " . $e->getMessage();
            $gagal++;
        }
    });

    $pesan = "Import selesai: {$berhasil} pegawai berhasil ditambahkan.";
    if ($gagal > 0) $pesan .= " {$gagal} data dilewati.";

    return redirect('/admin/pegawai')
        ->with('success', $pesan)
        ->with('import_errors', $errors);
}

}
