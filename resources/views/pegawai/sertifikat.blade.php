@extends('layouts.pegawai')
@section('title','Sertifikat Saya')
@section('page-title','Sertifikat Saya')
@section('page-sub','Koleksi sertifikat diklat')

@section('content')
<div class="page-header">
    <h1>Sertifikat Saya</h1>
    <p>Total {{ $sertifikat->count() }} sertifikat terupload</p>
</div>

@if($sertifikat->isEmpty())
<div style="text-align:center;padding:60px 20px;color:#8a7060">
    <i class="ti ti-certificate" style="font-size:48px;display:block;margin-bottom:12px;opacity:0.3"></i>
    <div style="font-size:14px">Belum ada sertifikat terupload</div>
    <div style="font-size:12px;margin-top:4px">Upload sertifikat melalui menu Realisasi Diklat</div>
</div>
@else
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:14px">
    @foreach($sertifikat as $s)
    <div class="card">
        <div style="background:#3B0A0A;padding:12px 16px">
            <div style="font-size:12px;font-weight:500;color:#F8F5F0">{{ $s->nama_aktual }}</div>
            <div style="font-size:10px;color:#9a7060;margin-top:2px">{{ $s->penyelenggara_aktual }}</div>
        </div>
        <div class="card-body">
            <div style="display:flex;flex-direction:column;gap:6px;font-size:12px;margin-bottom:12px">
                <div style="display:flex;gap:8px">
                    <span style="color:#8a7060;min-width:80px">Tanggal</span>
                    <span>{{ \Carbon\Carbon::parse($s->tgl_mulai_aktual)->format('d/m/Y') }}</span>
                </div>
                @if($s->no_sertifikat)
                <div style="display:flex;gap:8px">
                    <span style="color:#8a7060;min-width:80px">No. Sertifikat</span>
                    <span>{{ $s->no_sertifikat }}</span>
                </div>
                @endif
                <div style="display:flex;gap:8px">
                    <span style="color:#8a7060;min-width:80px">Diupload</span>
                    <span>{{ \Carbon\Carbon::parse($s->tgl_upload_sertifikat)->format('d/m/Y') }}</span>
                </div>
            </div>
            <a href="/pegawai/sertifikat/{{ $s->id }}/download"
                class="btn btn-primary" style="width:100%;justify-content:center">
                <i class="ti ti-download"></i> Unduh Sertifikat
            </a>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection