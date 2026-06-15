@extends('layouts.app')
@section('title','Edit Realisasi')
@section('page-title','Edit Realisasi Diklat')
@section('page-sub','Update data realisasi')

@section('content')
<div style="max-width:780px">
<div class="card">
    <div class="card-header">
        <h3>Edit Realisasi — {{ $realisasi->nama_aktual }}</h3>
        <a href="/admin/realisasi" class="btn btn-outline btn-sm">
            <i class="ti ti-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form method="POST" action="/admin/realisasi/{{ $realisasi->id }}/edit" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div style="padding:10px 12px;background:#F5EDED;border-radius:6px;font-size:12px;color:#4a3a2a;border:1px solid #E0D0D0;margin-bottom:16px">
                <strong>Rencana awal:</strong> {{ $realisasi->rencana->nama_diklat }}
                — {{ $realisasi->user->nama }}
            </div>

            <div style="font-size:11px;font-weight:500;text-transform:uppercase;letter-spacing:0.07em;color:#6B1B1B;margin-bottom:10px;padding-bottom:5px;border-bottom:1px solid #F5EDED">
                A. Data Realisasi Aktual
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:16px">
                <div style="grid-column:span 2">
                    <label class="form-label">Nama Diklat Aktual <span style="color:red">*</span></label>
                    <input type="text" name="nama_aktual" class="form-input"
                        value="{{ old('nama_aktual',$realisasi->nama_aktual) }}">
                </div>
                <div>
                    <label class="form-label">Penyelenggara Aktual <span style="color:red">*</span></label>
                    <input type="text" name="penyelenggara_aktual" class="form-input"
                        value="{{ old('penyelenggara_aktual',$realisasi->penyelenggara_aktual) }}">
                </div>
                <div>
                    <label class="form-label">Lokasi Aktual</label>
                    <input type="text" name="lokasi_aktual" class="form-input"
                        value="{{ old('lokasi_aktual',$realisasi->lokasi_aktual) }}">
                </div>
                <div>
                    <label class="form-label">Tanggal Mulai Aktual <span style="color:red">*</span></label>
                    <input type="date" name="tgl_mulai_aktual" class="form-input"
                        value="{{ old('tgl_mulai_aktual',$realisasi->tgl_mulai_aktual) }}">
                </div>
                <div>
                    <label class="form-label">Tanggal Selesai Aktual <span style="color:red">*</span></label>
                    <input type="date" name="tgl_selesai_aktual" class="form-input"
                        value="{{ old('tgl_selesai_aktual',$realisasi->tgl_selesai_aktual) }}">
                </div>
                <div>
                    <label class="form-label">Durasi Aktual (JP)</label>
                    <input type="number" name="durasi_jp_aktual" class="form-input"
                        value="{{ old('durasi_jp_aktual',$realisasi->durasi_jp_aktual) }}" min="1">
                </div>
                <div>
                    <label class="form-label">Anggaran Aktual (Rp) <span style="color:red">*</span></label>
                    <input type="number" name="anggaran_aktual" class="form-input"
                        value="{{ old('anggaran_aktual',$realisasi->anggaran_aktual) }}" min="0">
                </div>
                <div>
                    <label class="form-label">No. Sertifikat</label>
                    <input type="text" name="no_sertifikat" class="form-input"
                        value="{{ old('no_sertifikat',$realisasi->no_sertifikat) }}">
                </div>
                <div style="grid-column:span 2">
                    <label class="form-label">Upload Sertifikat Baru <span style="color:#8a7060;font-weight:400">(kosongkan jika tidak diubah)</span></label>
                    @if($realisasi->sertifikat_path)
                    <div style="margin-bottom:6px">
                        <a href="/admin/realisasi/{{ $realisasi->id }}/sertifikat"
                            class="btn btn-outline btn-sm">
                            <i class="ti ti-download"></i> Unduh sertifikat saat ini
                        </a>
                    </div>
                    @endif
                    <input type="file" name="sertifikat" class="form-input"
                        accept=".pdf,.jpg,.jpeg,.png">
                </div>
                <div>
                    <label class="form-label">Status Realisasi <span style="color:red">*</span></label>
                    <select name="status" class="form-input">
                        <option value="selesai" {{ old('status',$realisasi->status)=='selesai'?'selected':'' }}>Selesai</option>
                        <option value="sebagian" {{ old('status',$realisasi->status)=='sebagian'?'selected':'' }}>Sebagian</option>
                        <option value="tidak_jadi" {{ old('status',$realisasi->status)=='tidak_jadi'?'selected':'' }}>Tidak Jadi</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Keterangan Perbedaan</label>
                    <textarea name="keterangan_beda" class="form-input" rows="3">{{ old('keterangan_beda',$realisasi->keterangan_beda) }}</textarea>
                </div>
            </div>

            <div style="display:flex;gap:10px">
                <button type="submit" class="btn btn-primary">
                    <i class="ti ti-device-floppy"></i> Update
                </button>
                <a href="/admin/realisasi" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>
</div>

<style>
.form-label{display:block;font-size:12px;font-weight:500;color:#4a3a2a;margin-bottom:5px}
.form-input{width:100%;padding:8px 10px;border:1px solid #D0C8C0;border-radius:6px;font-size:12px;color:#2C1A1A;font-family:inherit;background:#fff}
.form-input:focus{outline:none;border-color:#6B1B1B}
.form-error{font-size:11px;color:#C44444;margin-top:3px}
</style>
@endsection