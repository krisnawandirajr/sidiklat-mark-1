<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RencanaDiklat;
use App\Models\JenisDiklat;
use App\Models\User;
use Illuminate\Http\Request;

class RencanaDiklatController extends Controller
{
    const SUMBER = ['APBD','APBN','Dana Mandiri','Beasiswa','Lainnya'];

    public function index()
    {
        $rencana = RencanaDiklat::with(['user','jenisDiklat'])
            ->orderBy('created_at','desc')
            ->paginate(15);
        $jenis   = JenisDiklat::orderBy('nama')->get();
        $pegawai = User::where('role','pegawai')->where('aktif',1)->orderBy('nama')->get();
        $sumber  = self::SUMBER;

        return view('admin.rencana.index', compact('rencana','jenis','pegawai','sumber'));
    }

    public function create()
    {
        $jenis   = JenisDiklat::orderBy('nama')->get();
        $pegawai = User::where('role','pegawai')->where('aktif',1)->orderBy('nama')->get();
        $sumber  = self::SUMBER;
        return view('admin.rencana.create', compact('jenis','pegawai','sumber'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'         => 'required|exists:users,id',
            'jenis_diklat_id' => 'required|exists:jenis_diklat,id',
            'nama_diklat'     => 'required|string|max:200',
            'penyelenggara'   => 'required|string|max:200',
            'lokasi'          => 'required|string|max:200',
            'tgl_mulai'       => 'required|date',
            'tgl_selesai'     => 'required|date|after_or_equal:tgl_mulai',
            'durasi_jp'       => 'required|integer|min:1',
            'anggaran'        => 'required|numeric|min:0',
            'sumber_anggaran' => 'required|in:'.implode(',',self::SUMBER),
            'tujuan'          => 'required|string|min:20',
            'kompetensi'      => 'required|string|min:10',
        ]);

        RencanaDiklat::create([
            ...$request->only([
                'user_id','jenis_diklat_id','nama_diklat','penyelenggara',
                'lokasi','tgl_mulai','tgl_selesai','durasi_jp',
                'anggaran','sumber_anggaran','tujuan','kompetensi',
            ]),
            'status' => 'diajukan',
        ]);

        return redirect('/admin/rencana')->with('success','Rencana diklat berhasil ditambahkan.');
    }

    public function edit(RencanaDiklat $rencana)
    {
        $jenis   = JenisDiklat::orderBy('nama')->get();
        $pegawai = User::where('role','pegawai')->where('aktif',1)->orderBy('nama')->get();
        $sumber  = self::SUMBER;
        return view('admin.rencana.edit', compact('rencana','jenis','pegawai','sumber'));
    }

    public function update(Request $request, RencanaDiklat $rencana)
    {
        $request->validate([
            'jenis_diklat_id' => 'required|exists:jenis_diklat,id',
            'nama_diklat'     => 'required|string|max:200',
            'penyelenggara'   => 'required|string|max:200',
            'lokasi'          => 'required|string|max:200',
            'tgl_mulai'       => 'required|date',
            'tgl_selesai'     => 'required|date|after_or_equal:tgl_mulai',
            'durasi_jp'       => 'required|integer|min:1',
            'anggaran'        => 'required|numeric|min:0',
            'sumber_anggaran' => 'required|in:'.implode(',',self::SUMBER),
            'tujuan'          => 'required|string|min:20',
            'kompetensi'      => 'required|string|min:10',
        ]);

        $rencana->update($request->only([
            'jenis_diklat_id','nama_diklat','penyelenggara','lokasi',
            'tgl_mulai','tgl_selesai','durasi_jp','anggaran',
            'sumber_anggaran','tujuan','kompetensi',
        ]));

        return redirect('/admin/rencana')->with('success','Rencana diklat berhasil diupdate.');
    }

    public function setujui(RencanaDiklat $rencana)
    {
        $rencana->update(['status' => 'disetujui']);
        return redirect('/admin/rencana')->with('success','Rencana diklat disetujui.');
    }

    public function tolak(Request $request, RencanaDiklat $rencana)
    {
        $request->validate(['catatan_admin' => 'required|string|min:10']);
        $rencana->update(['status' => 'ditolak', 'catatan_admin' => $request->catatan_admin]);
        return redirect('/admin/rencana')->with('success','Rencana diklat ditolak.');
    }

    public function destroy(RencanaDiklat $rencana)
    {
        $rencana->delete();
        return redirect('/admin/rencana')->with('success','Rencana diklat berhasil dihapus.');
    }
}