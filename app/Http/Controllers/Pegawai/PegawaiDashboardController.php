<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\RencanaDiklat;
use App\Models\RealisasiDiklat;
use App\Models\PetaKompetensi;
use App\Models\JenisDiklat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PegawaiDashboardController extends Controller
{
    private function user() { return Auth::user(); }

    // Dashboard
    public function dashboard()
    {
        $user = $this->user();
        $totalRencana    = RencanaDiklat::where('user_id', $user->id)->count();
        $totalRealisasi  = RealisasiDiklat::where('user_id', $user->id)->count();
        $totalKompetensi = PetaKompetensi::where('user_id', $user->id)->count();
        $totalAnggaran   = RencanaDiklat::where('user_id', $user->id)->sum('anggaran');

        $rencanaAktif = RencanaDiklat::where('user_id', $user->id)
            ->whereIn('status', ['draft','diajukan','disetujui'])
            ->with('jenisDiklat')
            ->orderBy('tgl_mulai')
            ->take(5)->get();

        $realisasiTerbaru = RealisasiDiklat::where('user_id', $user->id)
            ->with('rencana')
            ->orderBy('created_at','desc')
            ->take(3)->get();

        return view('pegawai.dashboard', compact(
            'totalRencana','totalRealisasi','totalKompetensi',
            'totalAnggaran','rencanaAktif','realisasiTerbaru'
        ));
    }

    // Profil
    public function profil()
    {
        return view('pegawai.profil', ['user' => $this->user()]);
    }

    // Rencana Diklat pegawai
    public function rencana()
    {
        $rencana = RencanaDiklat::where('user_id', $this->user()->id)
            ->with('jenisDiklat')
            ->orderBy('created_at','desc')
            ->paginate(10);
        $jenis  = JenisDiklat::orderBy('nama')->get();
        $sumber = ['APBD','APBN','Dana Mandiri','Beasiswa','Lainnya'];
        return view('pegawai.rencana', compact('rencana','jenis','sumber'));
    }

    public function rencanaStore(Request $request)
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
            'sumber_anggaran' => 'required|in:APBD,APBN,Dana Mandiri,Beasiswa,Lainnya',
            'tujuan'          => 'required|string|min:20',
            'kompetensi'      => 'required|string|min:10',
        ]);

        RencanaDiklat::create([
            'user_id'         => $this->user()->id,
            'jenis_diklat_id' => $request->jenis_diklat_id,
            'nama_diklat'     => $request->nama_diklat,
            'penyelenggara'   => $request->penyelenggara,
            'lokasi'          => $request->lokasi,
            'tgl_mulai'       => $request->tgl_mulai,
            'tgl_selesai'     => $request->tgl_selesai,
            'durasi_jp'       => $request->durasi_jp,
            'anggaran'        => $request->anggaran,
            'sumber_anggaran' => $request->sumber_anggaran,
            'tujuan'          => $request->tujuan,
            'kompetensi'      => $request->kompetensi,
            'status'          => 'diajukan',
        ]);

        return redirect('/pegawai/rencana')->with('success','Rencana diklat berhasil diajukan.');
    }

    // Realisasi pegawai
    public function realisasi()
    {
        $realisasi = RealisasiDiklat::where('user_id', $this->user()->id)
            ->with('rencana')
            ->orderBy('created_at','desc')
            ->paginate(10);

        // Rencana yang disetujui & belum punya realisasi
        $rencanaDisetujui = RencanaDiklat::where('user_id', $this->user()->id)
            ->where('status','disetujui')
            ->doesntHave('realisasi')
            ->get();

        return view('pegawai.realisasi', compact('realisasi','rencanaDisetujui'));
    }

    public function realisasiStore(Request $request)
    {
        $request->validate([
            'rencana_id'           => 'required|exists:rencana_diklat,id',
            'nama_aktual'          => 'required|string|max:200',
            'penyelenggara_aktual' => 'required|string|max:200',
            'tgl_mulai_aktual'     => 'required|date',
            'tgl_selesai_aktual'   => 'required|date|after_or_equal:tgl_mulai_aktual',
            'anggaran_aktual'      => 'required|numeric|min:0',
            'sertifikat'           => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'status'               => 'required|in:selesai,tidak_jadi,sebagian',
        ]);

        $sertifikatPath = null;
        if ($request->hasFile('sertifikat')) {
            $file     = $request->file('sertifikat');
            $filename = 'sertifikat_' . $this->user()->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $sertifikatPath = $file->storeAs('sertifikat', $filename, 'local');
        }

        RealisasiDiklat::create([
            'rencana_id'           => $request->rencana_id,
            'user_id'              => $this->user()->id,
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

        return redirect('/pegawai/realisasi')->with('success','Realisasi diklat berhasil disimpan.');
    }

    // Kompetensi pegawai
    public function kompetensi()
    {
        $kompetensi = PetaKompetensi::where('user_id', $this->user()->id)
            ->orderBy('bidang_kompetensi')
            ->paginate(10);
        return view('pegawai.kompetensi', compact('kompetensi'));
    }

    // Sertifikat pegawai
    public function sertifikat()
    {
        $sertifikat = RealisasiDiklat::where('user_id', $this->user()->id)
            ->whereNotNull('sertifikat_path')
            ->with('rencana')
            ->orderBy('tgl_upload_sertifikat','desc')
            ->get();
        return view('pegawai.sertifikat', compact('sertifikat'));
    }

    public function downloadSertifikat(RealisasiDiklat $realisasi)
    {
        if ($realisasi->user_id !== $this->user()->id) abort(403);
        if (!Storage::disk('local')->exists($realisasi->sertifikat_path)) abort(404);
        return Storage::disk('local')->download($realisasi->sertifikat_path);
    }

    // Ganti password
    public function gantiPassword()
    {
        return view('pegawai.password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required',
            'password'      => 'required|min:6|confirmed',
        ]);

        if (!Hash::check($request->password_lama, $this->user()->password)) {
            return back()->withErrors(['password_lama' => 'Password lama tidak sesuai.']);
        }

        $this->user()->update(['password' => Hash::make($request->password)]);
        return redirect('/pegawai/password')->with('success','Password berhasil diubah.');
    }
}