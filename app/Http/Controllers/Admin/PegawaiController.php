<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawai = User::where('role', 'pegawai')
                       ->orderBy('nama')
                       ->paginate(15);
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
            'no_hp'   => 'nullable|string|max:20',
            'password'=> 'required|min:6|confirmed',
        ]);

        User::create([
            'nip'      => $request->nip,
            'nama'     => $request->nama,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'jabatan'  => $request->jabatan,
            'bidang'   => $request->bidang,
            'no_hp'    => $request->no_hp,
            'role'     => 'pegawai',
            'aktif'    => 1,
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

        $user->update($request->only('nip','nama','email','jabatan','bidang','no_hp'));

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
}