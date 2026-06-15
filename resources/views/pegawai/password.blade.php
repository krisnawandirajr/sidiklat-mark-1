@extends('layouts.pegawai')
@section('title','Ganti Password')
@section('page-title','Ganti Password')
@section('page-sub','Ubah password akun')

@section('content')
<div style="max-width:440px">
<div class="card">
    <div class="card-header"><h3>Ganti Password</h3></div>
    <div class="card-body">
        @if(session('success'))
        <div style="background:#EAF3DE;border:1px solid #6BA83A;color:#27500A;padding:10px 12px;border-radius:6px;margin-bottom:14px;font-size:13px">
            <i class="ti ti-circle-check"></i> {{ session('success') }}
        </div>
        @endif
        <form method="POST" action="/pegawai/password">
            @csrf
            <div style="display:flex;flex-direction:column;gap:14px">
                <div>
                    <label class="form-label">Password Lama <span style="color:red">*</span></label>
                    <input type="password" name="password_lama" class="form-input {{ $errors->has('password_lama')?'border-color:#C44444':'' }}" required>
                    @error('password_lama')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">Password Baru <span style="color:red">*</span></label>
                    <input type="password" name="password" class="form-input" required minlength="6" placeholder="Min. 6 karakter">
                    @error('password')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">Konfirmasi Password Baru <span style="color:red">*</span></label>
                    <input type="password" name="password_confirmation" class="form-input" required>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="ti ti-lock"></i> Ubah Password
                </button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection