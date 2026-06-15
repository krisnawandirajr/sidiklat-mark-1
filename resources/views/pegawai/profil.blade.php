@extends('layouts.pegawai')
@section('title','Profil Saya')
@section('page-title','Profil Saya')
@section('page-sub','Data diri pegawai')

@section('content')
<div style="max-width:600px">
<div class="card">
    <div class="card-header"><h3>Data Diri</h3></div>
    <div class="card-body">
        <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid #E0D8D0">
            <div style="width:64px;height:64px;border-radius:50%;background:#6B1B1B;color:#F8F5F0;display:flex;align-items:center;justify-content:center;font-size:22px;font-weight:500;flex-shrink:0">
                {{ strtoupper(substr($user->nama,0,2)) }}
            </div>
            <div>
                <div style="font-size:18px;font-weight:500;color:#2C1A1A">{{ $user->nama }}</div>
                <div style="font-size:12px;color:#8a7060;margin-top:2px">{{ $user->jabatan }}</div>
                @if($user->pangkat_golongan)
                <div style="font-size:12px;color:#6B1B1B;margin-top:2px">{{ $user->pangkat_golongan }}</div>
                @endif
            </div>
        </div>

        <div style="display:flex;flex-direction:column;gap:12px;font-size:13px">
            <div style="display:grid;grid-template-columns:140px 1fr;gap:8px;padding-bottom:10px;border-bottom:1px solid #F0ECE6">
                <span style="color:#8a7060;font-size:12px">NIP</span>
                <span style="font-family:monospace;font-size:13px;font-weight:500">{{ $user->nip }}</span>
            </div>
            <div style="display:grid;grid-template-columns:140px 1fr;gap:8px;padding-bottom:10px;border-bottom:1px solid #F0ECE6">
                <span style="color:#8a7060;font-size:12px">Jabatan</span>
                <span>{{ $user->jabatan }}</span>
            </div>
            @if($user->pangkat_golongan)
            <div style="display:grid;grid-template-columns:140px 1fr;gap:8px;padding-bottom:10px;border-bottom:1px solid #F0ECE6">
                <span style="color:#8a7060;font-size:12px">Pangkat / Golongan</span>
                <span>{{ $user->pangkat_golongan }}</span>
            </div>
            @endif
            <div style="display:grid;grid-template-columns:140px 1fr;gap:8px;padding-bottom:10px;border-bottom:1px solid #F0ECE6">
                <span style="color:#8a7060;font-size:12px">Bidang</span>
                <span>{{ $user->bidang }}</span>
            </div>
            <div style="display:grid;grid-template-columns:140px 1fr;gap:8px;padding-bottom:10px;border-bottom:1px solid #F0ECE6">
                <span style="color:#8a7060;font-size:12px">Email</span>
                <span>{{ $user->email }}</span>
            </div>
            @if($user->no_hp)
            <div style="display:grid;grid-template-columns:140px 1fr;gap:8px">
                <span style="color:#8a7060;font-size:12px">No. HP</span>
                <span>{{ $user->no_hp }}</span>
            </div>
            @endif
        </div>

        <div style="margin-top:20px;padding-top:16px;border-top:1px solid #E0D8D0">
            <a href="/pegawai/password" class="btn btn-outline btn-sm">
                <i class="ti ti-lock"></i> Ganti Password
            </a>
        </div>
    </div>
</div>
</div>
@endsection