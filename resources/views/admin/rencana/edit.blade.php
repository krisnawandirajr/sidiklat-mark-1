@extends('layouts.app')
@section('title','Edit Rencana Diklat')
@section('page-title','Edit Rencana Diklat')
@section('page-sub','Update data rencana diklat')

@section('content')
<div style="max-width:780px">
<div class="card">
    <div class="card-header">
        <h3>Edit Rencana — {{ $rencana->nama_diklat }}</h3>
        <a href="/admin/rencana" class="btn btn-outline btn-sm"><i class="ti ti-arrow-left"></i> Kembali</a>
    </div>
    <div class="card-body">
        <form method="POST" action="/admin/rencana/{{ $rencana->id }}/edit">
            @csrf @method('PUT')

            <div style="font-size:11px;font-weight:500;text-transform:uppercase;letter-spacing:0.07em;color:#6B1B1B;margin-bottom:10px;padding-bottom:5px;border-bottom:1px solid #F5EDED">
                A. Identitas Pegawai & Diklat
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:16px">
                <div>
                    <label class="form-label">Pegawai</label>
                    <input type="text" class="form-input" value="{{ $rencana->user->nama }}" disabled
                        style="background:#F1EFE8;color:#8a7060">
                </div>
                <div>
                    <label class="form-label">Jenis Diklat <span style="color:red">*</span></label>
                    <select name="jenis_diklat_id" class="form-input">
                        @foreach($jenis as $j)
                        <option value="{{ $j->id }}" {{ $rencana->jenis_diklat_id==$j->id?'selected':'' }}>{{ $j->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="grid-column:span 2">
                    <label class="form-label">Nama Diklat <span style="color:red">*</span></label>
                    <input type="text" name="nama_diklat" class="form-input" value="{{ old('nama_diklat',$rencana->nama_diklat) }}">
                </div>
                <div>
                    <label class="form-label">Penyelenggara <span style="color:red">*</span></label>
                    <input type="text" name="penyelenggara" class="form-input" value="{{ old('penyelenggara',$rencana->penyelenggara) }}">
                </div>
                <div>
                    <label class="form-label">Lokasi <span style="color:red">*</span></label>
                    <input type="text" name="lokasi" class="form-input" value="{{ old('lokasi',$rencana->lokasi) }}">
                </div>
            </div>

            <div style="font-size:11px;font-weight:500;text-transform:uppercase;letter-spacing:0.07em;color:#6B1B1B;margin-bottom:10px;padding-bottom:5px;border-bottom:1px solid #F5EDED">
                B. Waktu & Durasi
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px;margin-bottom:16px">
                <div>
                    <label class="form-label">Tanggal Mulai <span style="color:red">*</span></label>
                    <input type="date" name="tgl_mulai" class="form-input" value="{{ old('tgl_mulai',$rencana->tgl_mulai) }}">
                </div>
                <div>
                    <label class="form-label">Tanggal Selesai <span style="color:red">*</span></label>
                    <input type="date" name="tgl_selesai" class="form-input" value="{{ old('tgl_selesai',$rencana->tgl_selesai) }}">
                </div>
                <div>
                    <label class="form-label">Durasi (JP) <span style="color:red">*</span></label>
                    <input type="number" name="durasi_jp" class="form-input" value="{{ old('durasi_jp',$rencana->durasi_jp) }}" min="1">
                </div>
            </div>

            <div style="font-size:11px;font-weight:500;text-transform:uppercase;letter-spacing:0.07em;color:#6B1B1B;margin-bottom:10px;padding-bottom:5px;border-bottom:1px solid #F5EDED">
                C. Anggaran
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:16px">
                <div>
                    <label class="form-label">Anggaran (Rp) <span style="color:red">*</span></label>
                    <input type="number" name="anggaran" class="form-input" value="{{ old('anggaran',$rencana->anggaran) }}" min="0">
                </div>
                <div>
                    <label class="form-label">Sumber Anggaran <span style="color:red">*</span></label>
                    <select name="sumber_anggaran" class="form-input">
                        @foreach($sumber as $s)
                        <option value="{{ $s }}" {{ old('sumber_anggaran',$rencana->sumber_anggaran)==$s?'selected':'' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="font-size:11px;font-weight:500;text-transform:uppercase;letter-spacing:0.07em;color:#6B1B1B;margin-bottom:10px;padding-bottom:5px;border-bottom:1px solid #F5EDED">
                D. Tujuan & Kompetensi
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:20px">
                <div>
                    <label class="form-label">Tujuan <span style="color:red">*</span></label>
                    <textarea name="tujuan" class="form-input" rows="4">{{ old('tujuan',$rencana->tujuan) }}</textarea>
                </div>
                <div>
                    <label class="form-label">Kompetensi <span style="color:red">*</span></label>
                    <textarea name="kompetensi" class="form-input" rows="4">{{ old('kompetensi',$rencana->kompetensi) }}</textarea>
                </div>
            </div>

            <div style="display:flex;gap:10px">
                <button type="submit" class="btn btn-primary">
                    <i class="ti ti-device-floppy"></i> Update
                </button>
                <a href="/admin/rencana" class="btn btn-outline">Batal</a>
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