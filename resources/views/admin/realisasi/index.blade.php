@extends('layouts.app')
@section('title','Realisasi Diklat')
@section('page-title','Realisasi Diklat')
@section('page-sub','Daftar realisasi diklat pegawai')

@section('content')
<div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
    <div>
        <h1>Realisasi Diklat</h1>
        <p>Total {{ $realisasi->total() }} realisasi tercatat</p>
    </div>
    <a href="/admin/realisasi/tambah" class="btn btn-primary">
        <i class="ti ti-plus"></i> Tambah Realisasi
    </a>
</div>

@if(session('success'))
<div style="background:#EAF3DE;border:1px solid #6BA83A;color:#27500A;padding:10px 16px;border-radius:8px;margin-bottom:16px;font-size:13px">
    <i class="ti ti-circle-check"></i> {{ session('success') }}
</div>
@endif

<div class="card">
    <div class="card-header"><h3>Daftar Realisasi Diklat</h3></div>
    <div class="card-body" style="padding:0">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Pegawai</th>
                    <th>Nama Diklat Aktual</th>
                    <th>Tanggal Aktual</th>
                    <th>Anggaran Aktual</th>
                    <th>Sertifikat</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($realisasi as $i => $r)
                <tr>
                    <td>{{ $realisasi->firstItem() + $i }}</td>
                    <td>
                        <div style="font-size:12px;font-weight:500">{{ $r->user->nama }}</div>
                        <div style="font-size:10px;color:#8a7060">{{ $r->rencana->nama_diklat }}</div>
                    </td>
                    <td style="font-size:12px;max-width:180px">
                        {{ $r->nama_aktual }}
                        @if($r->nama_aktual !== $r->rencana->nama_diklat)
                            <div style="font-size:10px;color:#854F0B">⚠ Berbeda dari rencana</div>
                        @endif
                    </td>
                    <td style="font-size:11px;white-space:nowrap">
                        {{ \Carbon\Carbon::parse($r->tgl_mulai_aktual)->format('d/m/Y') }}<br>
                        <span style="color:#8a7060">s/d {{ \Carbon\Carbon::parse($r->tgl_selesai_aktual)->format('d/m/Y') }}</span>
                    </td>
                    <td style="font-size:11px">
                        Rp {{ number_format($r->anggaran_aktual,0,',','.') }}
                        @php $selisih = $r->anggaran_aktual - $r->rencana->anggaran; @endphp
                        @if($selisih != 0)
                        <div style="font-size:10px;color:{{ $selisih > 0 ? '#C44444' : '#27500A' }}">
                            {{ $selisih > 0 ? '+' : '' }}Rp {{ number_format($selisih,0,',','.') }}
                        </div>
                        @endif
                    </td>
                    <td>
                        @if($r->sertifikat_path)
                            <a href="/admin/realisasi/{{ $r->id }}/sertifikat"
                                class="btn btn-outline btn-sm" style="font-size:10px">
                                <i class="ti ti-download"></i> Unduh
                            </a>
                        @else
                            <span style="font-size:11px;color:#aaa">Belum upload</span>
                        @endif
                    </td>
                    <td>
                        @php
                        $badges = [
                            'selesai'    => 'background:#EAF3DE;color:#27500A',
                            'tidak_jadi' => 'background:#FFF5F5;color:#C44444',
                            'sebagian'   => 'background:#FAEEDA;color:#633806',
                        ];
                        $labels = [
                            'selesai'    => 'Selesai',
                            'tidak_jadi' => 'Tidak Jadi',
                            'sebagian'   => 'Sebagian',
                        ];
                        @endphp
                        <span class="badge" style="{{ $badges[$r->status] ?? '' }}">
                            {{ $labels[$r->status] ?? $r->status }}
                        </span>
                    </td>
                    <td>
                        <div style="display:flex;gap:4px">
                            <a href="/admin/realisasi/{{ $r->id }}/edit" class="btn btn-outline btn-sm">
                                <i class="ti ti-edit"></i>
                            </a>
                            <form method="POST" action="/admin/realisasi/{{ $r->id }}"
                                onsubmit="return confirm('Hapus realisasi ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm" style="border-color:#C44444;color:#C44444">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center;padding:24px;color:#aaa">
                        Belum ada data realisasi diklat
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($realisasi->hasPages())
    <div style="padding:12px 18px;border-top:1px solid #E0D8D0">{{ $realisasi->links() }}</div>
    @endif
</div>
@endsection