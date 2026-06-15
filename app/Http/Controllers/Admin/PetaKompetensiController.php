<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PetaKompetensi;
use App\Models\User;
use Illuminate\Http\Request;

class PetaKompetensiController extends Controller
{
    const LEVEL = ['dasar', 'menengah', 'lanjutan', 'ahli'];

    public function index(Request $request)
    {
        $sortBy  = $request->get('sort', 'bidang');
        $filterBidang = $request->get('bidang', '');
        $filterUser   = $request->get('user_id', '');

        $query = PetaKompetensi::with('user');

        if ($filterBidang) {
            $query->where('bidang_kompetensi', $filterBidang);
        }
        if ($filterUser) {
            $query->where('user_id', $filterUser);
        }
        if ($sortBy === 'orang') {
            $query->join('users','users.id','=','peta_kompetensi.user_id')
                  ->orderBy('users.nama')
                  ->select('peta_kompetensi.*');
        } else {
            $query->orderBy('bidang_kompetensi')->orderBy('level');
        }

        $kompetensi = $query->paginate(20)->withQueryString();
        $pegawai    = User::where('role','pegawai')->orderBy('nama')->get();
        $bidangList = PetaKompetensi::distinct()->pluck('bidang_kompetensi')->sort();

        return view('admin.kompetensi.index', compact(
            'kompetensi','pegawai','bidangList','sortBy','filterBidang','filterUser'
        ));
    }

    public function create()
    {
        $pegawai = User::where('role','pegawai')->where('aktif',1)->orderBy('nama')->get();
        $level   = self::LEVEL;
        return view('admin.kompetensi.create', compact('pegawai','level'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'           => 'required|exists:users,id',
            'nama_kompetensi'   => 'required|string|max:200',
            'bidang_kompetensi' => 'required|string|max:100',
            'level'             => 'required|in:'.implode(',',self::LEVEL),
            'tahun'             => 'required|integer|min:2000|max:'.date('Y'),
            'sumber'            => 'nullable|string|max:200',
            'keterangan'        => 'nullable|string',
        ]);

        PetaKompetensi::create($request->only([
            'user_id','nama_kompetensi','bidang_kompetensi',
            'level','tahun','sumber','keterangan',
        ]));

        return redirect('/admin/kompetensi')->with('success','Kompetensi berhasil ditambahkan.');
    }

    public function edit(PetaKompetensi $kompetensi)
    {
        $pegawai = User::where('role','pegawai')->orderBy('nama')->get();
        $level   = self::LEVEL;
        return view('admin.kompetensi.edit', compact('kompetensi','pegawai','level'));
    }

    public function update(Request $request, PetaKompetensi $kompetensi)
    {
        $request->validate([
            'nama_kompetensi'   => 'required|string|max:200',
            'bidang_kompetensi' => 'required|string|max:100',
            'level'             => 'required|in:'.implode(',',self::LEVEL),
            'tahun'             => 'required|integer|min:2000|max:'.date('Y'),
            'sumber'            => 'nullable|string|max:200',
            'keterangan'        => 'nullable|string',
        ]);

        $kompetensi->update($request->only([
            'nama_kompetensi','bidang_kompetensi','level','tahun','sumber','keterangan',
        ]));

        return redirect('/admin/kompetensi')->with('success','Kompetensi berhasil diupdate.');
    }

    public function destroy(PetaKompetensi $kompetensi)
    {
        $kompetensi->delete();
        return redirect('/admin/kompetensi')->with('success','Kompetensi berhasil dihapus.');
    }
}