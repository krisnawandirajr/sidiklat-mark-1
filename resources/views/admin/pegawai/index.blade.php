@extends('layouts.app')
@section('title','Data Pegawai')
@section('page-title','Data Pegawai')
@section('page-sub','Daftar seluruh pegawai')

@section('content')
<div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
    <div>
        <h1>Data Pegawai</h1>
        <p>Total {{ $pegawai->total() }} pegawai terdaftar</p>
    </div>
    <a href="/admin/pegawai/tambah" class="btn btn-primary">
        <i class="ti ti-plus"></i> Tambah Pegawai
    </a>
</div>

@if(session('success'))
    <div style="background:#EAF3DE;border:1px solid #6BA83A;color:#27500A;padding:10px 16px;border-radius:8px;margin-bottom:16px;font-size:13px">
        <i class="ti ti-circle-check"></i> {{ session('success') }}
    </div>
@endif

<div class="card">
    <div class="card-header">
        <h3>Daftar Pegawai</h3>
    </div>
    <div class="card-body" style="padding:0">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Bidang</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pegawai as $i => $p)
                <tr>
                    <td>{{ $pegawai->firstItem() + $i }}</td>
                    <td style="font-family:monospace;font-size:12px">{{ $p->nip }}</td>
                    <td>
                        <div style="font-weight:500">{{ $p->nama }}</div>
                        <div style="font-size:11px;color:#8a7060">{{ $p->email }}</div>
                    </td>
                    <td>{{ $p->jabatan }}</td>
                    <td>{{ $p->bidang }}</td>
                    <td>
                        <span class="badge {{ $p->aktif ? 'badge-real' : 'badge-tolak' }}">
                            {{ $p->aktif ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td>
    <div style="display:flex;gap:6px">
        <a href="/admin/pegawai/{{ $p->id }}/edit" class="btn btn-outline btn-sm">
            <i class="ti ti-edit"></i> Edit
        </a>
        @if($p->aktif)
        <form method="POST" action="/admin/pegawai/{{ $p->id }}" onsubmit="return confirm('Nonaktifkan pegawai {{ $p->nama }}?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm" style="border-color:#854F0B;color:#854F0B" title="Nonaktifkan">
                <i class="ti ti-user-off"></i>
            </button>
        </form>
        @else
        <form method="POST" action="/admin/pegawai/{{ $p->id }}/aktifkan">
            @csrf @method('PUT')
            <button class="btn btn-sm" style="border-color:#3B6D11;color:#27500A" title="Aktifkan kembali">
                <i class="ti ti-user-check"></i>
            </button>
        </form>
        @endif
        <form method="POST" action="/admin/pegawai/{{ $p->id }}/hapus" onsubmit="return confirm('HAPUS PERMANEN pegawai {{ $p->nama }}?\n\nData tidak bisa dikembalikan!')">
            @csrf @method('DELETE')
            <button class="btn btn-sm" style="border-color:#C44444;color:#C44444;background:#FFF5F5" title="Hapus permanen">
                <i class="ti ti-trash"></i>
            </button>
        </form>
    </div>
</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:24px;color:#aaa">
                        Belum ada data pegawai
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($pegawai->hasPages())
    <div style="padding:12px 18px;border-top:1px solid #E0D8D0">
        {{ $pegawai->links() }}
    </div>
    @endif
</div>
@endsection