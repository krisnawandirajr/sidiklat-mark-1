@extends('layouts.app')
@section('title','Data Pegawai')
@section('page-title','Data Pegawai')
@section('page-sub','Daftar seluruh pegawai')

@section('content')
<div class="page-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px">
    <div>
        <h1>Data Pegawai</h1>
        <p>Total {{ $pegawai->total() }} pegawai terdaftar</p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
        {{-- Import Excel --}}
        <button onclick="document.getElementById('modal-import').style.display='flex'"
            class="btn btn-outline">
            <i class="ti ti-file-import"></i> Import Excel
        </button>
        {{-- Download Template --}}
        <a href="/admin/pegawai/template-excel" class="btn btn-outline"
            style="border-color:#27500A;color:#27500A">
            <i class="ti ti-download"></i> Template Excel
        </a>
        {{-- Tambah Manual --}}
        <a href="/admin/pegawai/tambah" class="btn btn-primary">
            <i class="ti ti-plus"></i> Tambah Pegawai
        </a>
    </div>
</div>

@if(session('import_errors') && count(session('import_errors')) > 0)
<div style="background:#FFF5F5;border:1px solid #F5C6C6;color:#C44444;padding:10px 16px;border-radius:8px;margin-bottom:16px;font-size:12px">
    <div style="font-weight:500;margin-bottom:6px"><i class="ti ti-alert-circle"></i> Beberapa data dilewati:</div>
    <ul style="padding-left:16px">
        @foreach(session('import_errors') as $err)
        <li>{{ $err }}</li>
        @endforeach
    </ul>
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
                    <th>Pangkat / Gol</th>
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
                    <td style="font-size:11px;color:#4a3a2a">{{ $p->pangkat_golongan ?? '-' }}</td>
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
    <div style="padding:18px;border-top:1px solid #E0D8D0">
        {{ $pegawai->links('vendor.pagination.custom') }}
    </div>
    @endif
</div>

{{-- Modal Import Excel --}}
<div id="modal-import" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.4);z-index:999;align-items:center;justify-content:center">
    <div style="background:#F8F5F0;border-radius:12px;padding:24px;width:460px;max-width:90vw;box-shadow:0 8px 32px rgba(0,0,0,0.15)">
        <h3 style="font-size:15px;font-weight:500;color:#2C1A1A;margin-bottom:6px">
            <i class="ti ti-file-import" style="color:#6B1B1B"></i> Import Data Pegawai
        </h3>
        <p style="font-size:12px;color:#8a7060;margin-bottom:16px">
            Upload file Excel berisi data pegawai. Download template dulu jika belum punya.
        </p>

        {{-- Panduan --}}
        <div style="background:#F5EDED;border-radius:8px;padding:12px;margin-bottom:16px;font-size:12px;color:#4a3a2a;border:1px solid #E0D0D0">
            <div style="font-weight:500;margin-bottom:6px">Format kolom yang diperlukan:</div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:4px">
                <div>• nip <span style="color:#C44444">*</span></div>
                <div>• nama <span style="color:#C44444">*</span></div>
                <div>• email <span style="color:#C44444">*</span></div>
                <div>• jabatan</div>
                <div>• bidang</div>
                <div>• no_hp</div>
                <div>• password</div>
                <div style="color:#8a7060;font-size:11px">(default: sidiklat123)</div>
            </div>
        </div>

        <form method="POST" action="/admin/pegawai/import-excel" enctype="multipart/form-data">
            @csrf
            <div style="margin-bottom:16px">
                <label style="font-size:12px;font-weight:500;color:#4a3a2a;display:block;margin-bottom:6px">
                    Pilih File Excel <span style="color:red">*</span>
                </label>
                <input type="file" name="file_excel" accept=".xlsx,.xls"
                    style="width:100%;padding:8px;border:1px solid #D0C8C0;border-radius:6px;font-size:12px;font-family:inherit;background:#fff">
                <div style="font-size:11px;color:#8a7060;margin-top:4px">Format: .xlsx atau .xls, maksimal 5MB</div>
            </div>
            <style>
                /* Memaksa ukuran ikon panah pagination menjadi normal */
                nav [role="navigation"] svg {
                    width: 1.25rem;
                    height: 1.25rem;
                }
            </style>

            <div style="display:flex;gap:8px">
                <button type="submit" class="btn btn-primary">
                    <i class="ti ti-upload"></i> Upload & Import
                </button>
                <button type="button" onclick="document.getElementById('modal-import').style.display='none'"
                    class="btn btn-outline">
                    Batal
                </button>
                <a href="/admin/pegawai/template-excel" class="btn btn-sm"
                    style="border-color:#27500A;color:#27500A;margin-left:auto">
                    <i class="ti ti-download"></i> Template
                </a>
            </div>
        </form>
    </div>
</div>

@endsection