@extends('layouts.app')
@section('title','Edit Kompetensi')
@section('page-title','Edit Kompetensi')
@section('page-sub','Update data kompetensi pegawai')

@section('content')
<div style="max-width:640px">
<div class="card">
    <div class="card-header">
        <h3>Edit Kompetensi — {{ $kompetensi->user->nama }}</h3>
        <a href="/admin/kompetensi" class="btn btn-outline btn-sm">
            <i class="ti ti-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form method="POST" action="/admin/kompetensi/{{ $kompetensi->id }}/edit">
            @csrf @method('PUT')
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
                <div style="grid-column:span 2">
                    <label class="form-label">Pegawai</label>
                    <input type="text" class="form-input"
                        value="{{ $kompetensi->user->nama }} — {{ $kompetensi->user->jabatan }}"
                        disabled style="background:#F1EFE8;color:#8a7060">
                </div>
                <div style="grid-column:span 2">
                    <label class="form-label">Nama Kompetensi <span style="color:red">*</span></label>
                    <input type="text" name="nama_kompetensi" class="form-input"
                        value="{{ old('nama_kompetensi',$kompetensi->nama_kompetensi) }}">
                    @error('nama_kompetensi')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">Bidang Kompetensi <span style="color:red">*</span></label>
                    <input type="text" name="bidang_kompetensi" class="form-input"
                        value="{{ old('bidang_kompetensi',$kompetensi->bidang_kompetensi) }}"
                        list="bidang-list">
                    <datalist id="bidang-list">
                        <option value="Teknis Audit">
                        <option value="Manajerial">
                        <option value="Fungsional">
                        <option value="Sosial Kultural">
                        <option value="Hukum & Regulasi">
                        <option value="Teknologi Informasi">
                    </datalist>
                    @error('bidang_kompetensi')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">Level <span style="color:red">*</span></label>
                    <select name="level" class="form-input">
                        @foreach($level as $l)
                        <option value="{{ $l }}" {{ old('level',$kompetensi->level)==$l?'selected':'' }}>
                            {{ ucfirst($l) }}
                        </option>
                        @endforeach
                    </select>
                    @error('level')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">Tahun <span style="color:red">*</span></label>
                    <input type="number" name="tahun" class="form-input"
                        value="{{ old('tahun',$kompetensi->tahun) }}" min="2000" max="{{ date('Y') }}">
                    @error('tahun')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">Sumber</label>
                    <input type="text" name="sumber" class="form-input"
                        value="{{ old('sumber',$kompetensi->sumber) }}">
                </div>
                <div style="grid-column:span 2">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-input" rows="3">{{ old('keterangan',$kompetensi->keterangan) }}</textarea>
                </div>
            </div>
            <div style="margin-top:20px;display:flex;gap:10px">
                <button type="submit" class="btn btn-primary">
                    <i class="ti ti-device-floppy"></i> Update
                </button>
                <a href="/admin/kompetensi" class="btn btn-outline">Batal</a>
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