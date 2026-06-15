<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RealisasiDiklat;
use App\Models\RencanaDiklat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RealisasiDiklatController extends Controller
{
    public function index()
    {
        $realisasi = RealisasiDiklat::with(['rencana','user'])
            ->orderBy('created_at','desc')
            ->paginate(15);
        return view('admin.realisasi.index', compact('realisasi'));
    }

    public function create()
    {
        // Hanya rencana yang sudah disetujui & belum punya realisasi
        $rencana = RencanaDiklat::with('user')
            ->where('status','disetujui')
            ->doesntHave('realisasi')
            ->orderBy('tgl_mulai','desc')
            ->get();
        return view('admin.realisasi.create', compact('rencana'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rencana_id'          => 'required|exists:rencana_diklat,id',
            'nama_aktual'         => 'required|string|max:200',
            'penyelenggara_aktual'=> 'required|string|max:200',
            'lokasi_aktual'       => 'nullable|string|max:200',
            'tgl_mulai_aktual'    => 'required|date',
            'tgl_selesai_aktual'  => 'required|date|after_or_equal:tgl_mulai_aktual',
            'durasi_jp_aktual'    => 'nullable|integer|min:1',
            'anggaran_aktual'     => 'required|numeric|min:0',
            'no_sertifikat'       => 'nullable|string|max:100',
            'sertifikat'          => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'keterangan_beda'     => 'nullable|string',
            'status'              => 'required|in:selesai,tidak_jadi,sebagian',
        ]);

        // Ambil user_id dari rencana
        $rencana = RencanaDiklat::findOrFail($request->rencana_id);

        // Handle upload sertifikat
        $sertifikatPath = null;
        if ($request->hasFile('sertifikat')) {
            $file = $request->file('sertifikat');
            $filename = 'sertifikat_' . $rencana->user_id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $sertifikatPath = $file->storeAs('sertifikat', $filename, 'local');
        }

        RealisasiDiklat::create([
            'rencana_id'           => $request->rencana_id,
            'user_id'              => $rencana->user_id,
            'nama_aktual'          => $request->nama_aktual,
            'penyelenggara_aktual' => $request->penyelenggara_aktual,
            'lokasi_aktual'        => $request->lokasi_aktual,
            'tgl_mulai_aktual'     => $request->tgl_mulai_aktual,
            'tgl_selesai_aktual'   => $request->tgl_selesai_aktual,
            'durasi_jp_aktual'     => $request->durasi_jp_aktual,
            'anggaran_aktual'      => $request->anggaran_aktual,
            'no_sertifikat'        => $request->no_sertifikat,
            'sertifikat_path'      => $sertifikatPath,
            'tgl_upload_sertifikat'=> $sertifikatPath ? now()->toDateString() : null,
            'keterangan_beda'      => $request->keterangan_beda,
            'status'               => $request->status,
        ]);

        return redirect('/admin/realisasi')->with('success','Realisasi diklat berhasil disimpan.');
    }

    public function edit(RealisasiDiklat $realisasi)
    {
        $rencana = RencanaDiklat::with('user')->get();
        return view('admin.realisasi.edit', compact('realisasi','rencana'));
    }

    public function update(Request $request, RealisasiDiklat $realisasi)
    {
        $request->validate([
            'nama_aktual'          => 'required|string|max:200',
            'penyelenggara_aktual' => 'required|string|max:200',
            'lokasi_aktual'        => 'nullable|string|max:200',
            'tgl_mulai_aktual'     => 'required|date',
            'tgl_selesai_aktual'   => 'required|date|after_or_equal:tgl_mulai_aktual',
            'durasi_jp_aktual'     => 'nullable|integer|min:1',
            'anggaran_aktual'      => 'required|numeric|min:0',
            'no_sertifikat'        => 'nullable|string|max:100',
            'sertifikat'           => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'keterangan_beda'      => 'nullable|string',
            'status'               => 'required|in:selesai,tidak_jadi,sebagian',
        ]);

        $data = $request->only([
            'nama_aktual','penyelenggara_aktual','lokasi_aktual',
            'tgl_mulai_aktual','tgl_selesai_aktual','durasi_jp_aktual',
            'anggaran_aktual','no_sertifikat','keterangan_beda','status',
        ]);

        // Handle upload sertifikat baru
        if ($request->hasFile('sertifikat')) {
            // Hapus file lama
            if ($realisasi->sertifikat_path) {
                Storage::disk('local')->delete($realisasi->sertifikat_path);
            }
            $file = $request->file('sertifikat');
            $filename = 'sertifikat_' . $realisasi->user_id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $data['sertifikat_path'] = $file->storeAs('sertifikat', $filename, 'local');
            $data['tgl_upload_sertifikat'] = now()->toDateString();
        }

        $realisasi->update($data);
        return redirect('/admin/realisasi')->with('success','Realisasi diklat berhasil diupdate.');
    }

    public function destroy(RealisasiDiklat $realisasi)
    {
        if ($realisasi->sertifikat_path) {
            Storage::disk('local')->delete($realisasi->sertifikat_path);
        }
        $realisasi->delete();
        return redirect('/admin/realisasi')->with('success','Realisasi diklat berhasil dihapus.');
    }

    public function downloadSertifikat(RealisasiDiklat $realisasi)
    {
        if (!$realisasi->sertifikat_path || !Storage::disk('local')->exists($realisasi->sertifikat_path)) {
            abort(404, 'File sertifikat tidak ditemukan.');
        }
        return Storage::disk('local')->download($realisasi->sertifikat_path);
    }
}