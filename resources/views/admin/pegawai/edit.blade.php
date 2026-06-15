@extends('layouts.app')
@section('title','Edit Pegawai')
@section('page-title','Edit Pegawai')
@section('page-sub','Update data pegawai')

@section('content')
<div style="max-width:640px">
<div class="card">
    <div class="card-header">
        <h3>Edit Data — {{ $user->nama }}</h3>
        <a href="/admin/pegawai" class="btn btn-outline btn-sm">
            <i class="ti ti-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form method="POST" action="/admin/pegawai/{{ $user->id }}/edit">
            @csrf @method('PUT')
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
                <div>
                    <label class="form-label">NIP <span style="color:red">*</span></label>
                    <input type="text" name="nip" class="form-input {{ $errors->has('nip')?'error':'' }}"
                        value="{{ old('nip', $user->nip) }}">
                    @error('nip')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">Nama Lengkap <span style="color:red">*</span></label>
                    <input type="text" name="nama" class="form-input {{ $errors->has('nama')?'error':'' }}"
                        value="{{ old('nama', $user->nama) }}">
                    @error('nama')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">Email <span style="color:red">*</span></label>
                    <input type="email" name="email" class="form-input {{ $errors->has('email')?'error':'' }}"
                        value="{{ old('email', $user->email) }}">
                    @error('email')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">No. HP</label>
                    <input type="text" name="no_hp" class="form-input"
                        value="{{ old('no_hp', $user->no_hp) }}">
                </div>
                <div>
                    <label class="form-label">Jabatan <span style="color:red">*</span></label>
                    <input type="text" name="jabatan" class="form-input {{ $errors->has('jabatan')?'error':'' }}"
                        value="{{ old('jabatan', $user->jabatan) }}">
                    @error('jabatan')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                    <div>
                        <label class="form-label">Pangkat / Golongan</label>
                        <input type="text" name="pangkat_golongan" class="form-input"
                            value="{{ old('pangkat_golongan', $user->pangkat_golongan) }}"
                            placeholder="contoh: Penata Muda / III-a">
                    </div>
                <div>
                    <label class="form-label">Bidang <span style="color:red">*</span></label>
                    <select name="bidang" class="form-input {{ $errors->has('bidang')?'error':'' }}">
                        <option value="">-- Pilih Bidang --</option>
                        @foreach(['Sekretariat','Bidang Teknis','Bidang Manajerial','Bidang Fungsional','Bidang P3A','Bidang Investigasi'] as $b)
                        <option value="{{ $b }}" {{ old('bidang',$user->bidang)==$b?'selected':'' }}>{{ $b }}</option>
                        @endforeach
                    </select>
                    @error('bidang')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">Password Baru <span style="color:#aaa;font-weight:400">(kosongkan jika tidak diubah)</span></label>
                    <input type="password" name="password" class="form-input {{ $errors->has('password')?'error':'' }}"
                        placeholder="Min. 6 karakter">
                    @error('password')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="form-input">
                </div>
            </div>
            <div style="margin-top:20px;display:flex;gap:10px">
                <button type="submit" class="btn btn-primary">
                    <i class="ti ti-device-floppy"></i> Update
                </button>
                <a href="/admin/pegawai" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>
</div>

<style>
.form-label { display:block; font-size:12px; font-weight:500; color:#4a3a2a; margin-bottom:5px; }
.form-input { width:100%; padding:8px 11px; border:1px solid #D0C8C0; border-radius:6px; font-size:13px; color:#2C1A1A; font-family:inherit; background:#fff; }
.form-input:focus { outline:none; border-color:#6B1B1B; }
.form-input.error { border-color:#C44444; background:#FFF5F5; }
.form-error { font-size:11px; color:#C44444; margin-top:3px; }
</style>
@endsection