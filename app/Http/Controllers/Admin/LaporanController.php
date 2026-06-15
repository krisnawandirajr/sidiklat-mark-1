<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RencanaDiklat;
use App\Models\RealisasiDiklat;
use App\Models\PetaKompetensi;
use App\Models\User;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    // ===== HALAMAN LAPORAN =====
    public function index()
    {
        $totalPegawai   = User::where('role','pegawai')->where('aktif',1)->count();
        $totalRencana   = RencanaDiklat::count();
        $totalRealisasi = RealisasiDiklat::count();
        $totalAnggaran  = RencanaDiklat::sum('anggaran');
        $totalAktual    = RealisasiDiklat::sum('anggaran_aktual');
        $totalKompetensi= PetaKompetensi::count();

        return view('admin.laporan.index', compact(
            'totalPegawai','totalRencana','totalRealisasi',
            'totalAnggaran','totalAktual','totalKompetensi'
        ));
    }

    // ===== EXPORT EXCEL =====
    public function excelRencana(Request $request)
    {
        $tahun  = $request->get('tahun', date('Y'));
        $status = $request->get('status', '');

        $query = RencanaDiklat::with(['user','jenisDiklat'])
            ->whereYear('tgl_mulai', $tahun);
        if ($status) $query->where('status', $status);
        $data = $query->orderBy('tgl_mulai')->get();

        $rows = $data->map(function($r, $i) {
            return [
                'No'              => $i + 1,
                'Nama Pegawai'    => $r->user->nama ?? '-',
                'NIP'             => $r->user->nip ?? '-',
                'Jabatan'         => $r->user->jabatan ?? '-',
                'Bidang'          => $r->user->bidang ?? '-',
                'Nama Diklat'     => $r->nama_diklat,
                'Jenis Diklat'    => $r->jenisDiklat->nama ?? '-',
                'Penyelenggara'   => $r->penyelenggara,
                'Lokasi'          => $r->lokasi,
                'Tanggal Mulai'   => $r->tgl_mulai,
                'Tanggal Selesai' => $r->tgl_selesai,
                'Durasi (JP)'     => $r->durasi_jp,
                'Anggaran (Rp)'   => $r->anggaran,
                'Sumber Anggaran' => $r->sumber_anggaran,
                'Tujuan'          => $r->tujuan,
                'Status'          => ucfirst($r->status),
            ];
        });

        $filename = 'Rencana_Diklat_' . $tahun . '_' . date('Ymd') . '.xlsx';
        return (new FastExcel($rows))->download($filename);
    }

    public function excelRealisasi(Request $request)
    {
        $tahun = $request->get('tahun', date('Y'));

        $data = RealisasiDiklat::with(['user','rencana.jenisDiklat'])
            ->whereYear('tgl_mulai_aktual', $tahun)
            ->orderBy('tgl_mulai_aktual')
            ->get();

        $rows = $data->map(function($r, $i) {
            $selisih = $r->anggaran_aktual - $r->rencana->anggaran;
            return [
                'No'                  => $i + 1,
                'Nama Pegawai'        => $r->user->nama ?? '-',
                'NIP'                 => $r->user->nip ?? '-',
                'Jabatan'             => $r->user->jabatan ?? '-',
                'Bidang'              => $r->user->bidang ?? '-',
                'Nama Diklat (Rencana)' => $r->rencana->nama_diklat ?? '-',
                'Nama Diklat (Aktual)'  => $r->nama_aktual,
                'Jenis Diklat'        => $r->rencana->jenisDiklat->nama ?? '-',
                'Penyelenggara Aktual'=> $r->penyelenggara_aktual,
                'Lokasi Aktual'       => $r->lokasi_aktual,
                'Tgl Mulai Aktual'    => $r->tgl_mulai_aktual,
                'Tgl Selesai Aktual'  => $r->tgl_selesai_aktual,
                'Durasi JP Aktual'    => $r->durasi_jp_aktual,
                'Anggaran Rencana'    => $r->rencana->anggaran ?? 0,
                'Anggaran Aktual'     => $r->anggaran_aktual,
                'Selisih Anggaran'    => $selisih,
                'No. Sertifikat'      => $r->no_sertifikat ?? '-',
                'Status'              => ucfirst($r->status),
                'Keterangan'          => $r->keterangan_beda ?? '-',
            ];
        });

        $filename = 'Realisasi_Diklat_' . $tahun . '_' . date('Ymd') . '.xlsx';
        return (new FastExcel($rows))->download($filename);
    }

    public function excelKompetensi(Request $request)
    {
        $filterBidang = $request->get('bidang', '');
        $tahun        = $request->get('tahun', '');

        $query = PetaKompetensi::with('user')->orderBy('bidang_kompetensi');
        if ($filterBidang) $query->where('bidang_kompetensi', $filterBidang);
        if ($tahun) $query->where('tahun', $tahun);
        $data = $query->get();

        $rows = $data->map(function($k, $i) {
            return [
                'No'               => $i + 1,
                'Nama Pegawai'     => $k->user->nama ?? '-',
                'NIP'              => $k->user->nip ?? '-',
                'Jabatan'          => $k->user->jabatan ?? '-',
                'Bidang Pegawai'   => $k->user->bidang ?? '-',
                'Nama Kompetensi'  => $k->nama_kompetensi,
                'Bidang Kompetensi'=> $k->bidang_kompetensi,
                'Level'            => ucfirst($k->level),
                'Tahun'            => $k->tahun,
                'Sumber'           => $k->sumber ?? '-',
                'Keterangan'       => $k->keterangan ?? '-',
            ];
        });

        $filename = 'Peta_Kompetensi_' . date('Ymd') . '.xlsx';
        return (new FastExcel($rows))->download($filename);
    }

    // ===== EXPORT PDF =====
    public function pdfRencana(Request $request)
    {
        $tahun  = $request->get('tahun', date('Y'));
        $status = $request->get('status', '');

        $query = RencanaDiklat::with(['user','jenisDiklat'])
            ->whereYear('tgl_mulai', $tahun);
        if ($status) $query->where('status', $status);
        $data = $query->orderBy('tgl_mulai')->get();

        $pdf = Pdf::loadView('admin.laporan.pdf_rencana', compact('data','tahun','status'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Rencana_Diklat_' . $tahun . '.pdf');
    }

    public function pdfRealisasi(Request $request)
    {
        $tahun = $request->get('tahun', date('Y'));

        $data = RealisasiDiklat::with(['user','rencana.jenisDiklat'])
            ->whereYear('tgl_mulai_aktual', $tahun)
            ->orderBy('tgl_mulai_aktual')
            ->get();

        $pdf = Pdf::loadView('admin.laporan.pdf_realisasi', compact('data','tahun'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Realisasi_Diklat_' . $tahun . '.pdf');
    }

    public function pdfKompetensi(Request $request)
    {
        $filterBidang = $request->get('bidang', '');
        $tahun        = $request->get('tahun', '');

        $query = PetaKompetensi::with('user')->orderBy('bidang_kompetensi');
        if ($filterBidang) $query->where('bidang_kompetensi', $filterBidang);
        if ($tahun) $query->where('tahun', $tahun);
        $data = $query->get();

        $pdf = Pdf::loadView('admin.laporan.pdf_kompetensi', compact('data','tahun','filterBidang'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Peta_Kompetensi_' . date('Ymd') . '.pdf');
    }
}