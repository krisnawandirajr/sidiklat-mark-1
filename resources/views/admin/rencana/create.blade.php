@extends('layouts.app')
@section('title','Tambah Rencana Diklat')
@section('page-title','Tambah Rencana Diklat')
@section('page-sub','Form input rencana diklat')

@section('content')
<div style="max-width:780px">
<div class="card">
    <div class="card-header">
        <h3>Form Rencana Diklat</h3>
        <a href="/admin/rencana" class="btn btn-outline btn-sm"><i class="ti ti-arrow-left"></i> Kembali</a>
    </div>
    <div class="card-body">
        <form method="POST" action="/admin/rencana/tambah">
            @csrf

            <div style="font-size:11px;font-weight:500;text-transform:uppercase;letter-spacing:0.07em;color:#6B1B1B;margin-bottom:10px;padding-bottom:5px;border-bottom:1px solid #F5EDED">
                A. Identitas Pegawai & Diklat
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:16px">
                <div>
                    <label class="form-label">Pegawai <span style="color:red">*</span></label>
                    <select name="user_id" class="form-input {{ $errors->has('user_id')?'error':'' }}">
                        <option value="">-- Pilih Pegawai --</option>
                        @foreach($pegawai as $p)
                        <option value="{{ $p->id }}" {{ old('user_id')==$p->id?'selected':'' }}>
                            {{ $p->nama }} — {{ $p->jabatan }}
                        </option>
                        @endforeach
                    </select>
                    @error('user_id')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">Jenis Diklat <span style="color:red">*</span></label>
                    <select name="jenis_diklat_id" class="form-input {{ $errors->has('jenis_diklat_id')?'error':'' }}">
                        <option value="">-- Pilih Jenis --</option>
                        @foreach($jenis as $j)
                        <option value="{{ $j->id }}" {{ old('jenis_diklat_id')==$j->id?'selected':'' }}>
                            {{ $j->nama }}
                        </option>
                        @endforeach
                    </select>
                    @error('jenis_diklat_id')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div style="grid-column:span 2">
                    <label class="form-label">Nama Diklat / Pelatihan <span style="color:red">*</span></label>
                    <input type="text" name="nama_diklat" class="form-input {{ $errors->has('nama_diklat')?'error':'' }}"
                        value="{{ old('nama_diklat') }}" placeholder="contoh: Diklat Kepemimpinan Tingkat III">
                    @error('nama_diklat')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">Penyelenggara <span style="color:red">*</span></label>
                    <input type="text" name="penyelenggara" class="form-input {{ $errors->has('penyelenggara')?'error':'' }}"
                        value="{{ old('penyelenggara') }}" placeholder="contoh: BPSDM Kaltim">
                    @error('penyelenggara')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">Lokasi <span style="color:red">*</span></label>
                    <input type="text" name="lokasi" class="form-input {{ $errors->has('lokasi')?'error':'' }}"
                        value="{{ old('lokasi') }}" placeholder="contoh: Samarinda / Online">
                    @error('lokasi')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div>

            <div style="font-size:11px;font-weight:500;text-transform:uppercase;letter-spacing:0.07em;color:#6B1B1B;margin-bottom:10px;padding-bottom:5px;border-bottom:1px solid #F5EDED">
                B. Waktu & Durasi
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px;margin-bottom:16px">
                <div>
                    <label class="form-label">Tanggal Mulai <span style="color:red">*</span></label>
                    <input type="date" name="tgl_mulai" class="form-input {{ $errors->has('tgl_mulai')?'error':'' }}"
                        value="{{ old('tgl_mulai') }}">
                    @error('tgl_mulai')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">Tanggal Selesai <span style="color:red">*</span></label>
                    <input type="date" name="tgl_selesai" class="form-input {{ $errors->has('tgl_selesai')?'error':'' }}"
                        value="{{ old('tgl_selesai') }}">
                    @error('tgl_selesai')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">Durasi (JP) <span style="color:red">*</span></label>
                    <input type="number" name="durasi_jp" class="form-input {{ $errors->has('durasi_jp')?'error':'' }}"
                        value="{{ old('durasi_jp') }}" min="1" placeholder="contoh: 40">
                    @error('durasi_jp')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div>

            <div style="font-size:11px;font-weight:500;text-transform:uppercase;letter-spacing:0.07em;color:#6B1B1B;margin-bottom:10px;padding-bottom:5px;border-bottom:1px solid #F5EDED">
                C. Anggaran
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:16px">
                <div>
                    <label class="form-label">Anggaran (Rp) <span style="color:red">*</span></label>
                    <input type="number" name="anggaran" class="form-input {{ $errors->has('anggaran')?'error':'' }}"
                        value="{{ old('anggaran') }}" min="0" placeholder="contoh: 5000000">
                    @error('anggaran')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">Sumber Anggaran <span style="color:red">*</span></label>
                    <select name="sumber_anggaran" class="form-input {{ $errors->has('sumber_anggaran')?'error':'' }}">
                        <option value="">-- Pilih Sumber --</option>
                        @foreach($sumber as $s)
                        <option value="{{ $s }}" {{ old('sumber_anggaran')==$s?'selected':'' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                    @error('sumber_anggaran')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div>

            <div style="font-size:11px;font-weight:500;text-transform:uppercase;letter-spacing:0.07em;color:#6B1B1B;margin-bottom:10px;padding-bottom:5px;border-bottom:1px solid #F5EDED">
                D. Tujuan & Kompetensi
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:20px">
                <div>
                    <label class="form-label">Tujuan Mengikuti Diklat <span style="color:red">*</span></label>
                    <textarea name="tujuan" class="form-input {{ $errors->has('tujuan')?'error':'' }}"
                        rows="4" placeholder="Min. 20 karakter...">{{ old('tujuan') }}</textarea>
                    @error('tujuan')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">Kompetensi yang Ditingkatkan <span style="color:red">*</span></label>
                    <textarea name="kompetensi" class="form-input {{ $errors->has('kompetensi')?'error':'' }}"
                        rows="4" placeholder="Min. 10 karakter...">{{ old('kompetensi') }}</textarea>
                    @error('kompetensi')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div>

            <div style="display:flex;gap:10px">
                <button type="submit" class="btn btn-primary">
                    <i class="ti ti-send"></i> Ajukan Rencana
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
.form-input.error{border-color:#C44444;background:#FFF5F5}
.form-error{font-size:11px;color:#C44444;margin-top:3px}
</style>
@endsection