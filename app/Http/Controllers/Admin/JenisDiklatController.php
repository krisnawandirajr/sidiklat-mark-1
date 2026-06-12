<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisDiklat;
use Illuminate\Http\Request;

class JenisDiklatController extends Controller
{
    public function index()
    {
        $jenis = JenisDiklat::orderBy('nama')->get();
        return view('admin.jenis_diklat.index', compact('jenis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:20|unique:jenis_diklat,kode',
            'nama' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        JenisDiklat::create($request->only('kode','nama','deskripsi'));
        return redirect('/admin/jenis-diklat')->with('success', 'Jenis diklat berhasil ditambahkan.');
    }

    public function update(Request $request, JenisDiklat $jenisDiklat)
    {
        $request->validate([
            'kode' => 'required|string|max:20|unique:jenis_diklat,kode,'.$jenisDiklat->id,
            'nama' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        $jenisDiklat->update($request->only('kode','nama','deskripsi'));
        return redirect('/admin/jenis-diklat')->with('success', 'Jenis diklat berhasil diupdate.');
    }

    public function destroy(JenisDiklat $jenisDiklat)
    {
        $jenisDiklat->delete();
        return redirect('/admin/jenis-diklat')->with('success', 'Jenis diklat berhasil dihapus.');
    }
}