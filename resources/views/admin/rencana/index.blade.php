@extends('layouts.app')
@section('title','Rencana Diklat')
@section('page-title','Rencana Diklat')
@section('page-sub','Daftar semua rencana diklat')

@section('content')
<div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
    <div>
        <h1>Rencana Diklat</h1>
        <p>Total {{ $rencana->total() }} rencana terdaftar</p>
    </div>
    <a href="/admin/rencana/tambah" class="btn btn-primary">
        <i class="ti ti-plus"></i> Tambah Rencana
    </a>
</div>

@if(session('success'))
<div style="background:#EAF3DE;border:1px solid #6BA83A;color:#27500A;padding:10px 16px;border-radius:8px;margin-bottom:16px;font-size:13px">
    <i class="ti ti-circle-check"></i> {{ session('success') }}
</div>
@endif

<div class="card">
    <div class="card-header"><h3>Daftar Rencana Diklat</h3></div>
    <div class="card-body" style="padding:0">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th><th>Pegawai</th><th>Nama Diklat</th>
                    <th>Jenis</th><th>Tanggal</th>
                    <th>Anggaran</th><th>Status</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rencana as $i => $r)
                <tr>
                    <td>{{ $rencana->firstItem() + $i }}</td>
                    <td>
                        <div style="font-size:12px;font-weight:500">{{ $r->user->nama }}</div>
                        <div style="font-size:10px;color:#8a7060">{{ $r->user->bidang }}</div>
                    </td>
                    <td style="font-size:12px;max-width:200px">{{ $r->nama_diklat }}</td>
                    <td style="font-size:11px">{{ $r->jenisDiklat->nama ?? '-' }}</td>
                    <td style="font-size:11px;white-space:nowrap">
                        {{ \Carbon\Carbon::parse($r->tgl_mulai)->format('d/m/Y') }}<br>
                        <span style="color:#8a7060">s/d {{ \Carbon\Carbon::parse($r->tgl_selesai)->format('d/m/Y') }}</span>
                    </td>
                    <td style="font-size:11px;white-space:nowrap">
                        Rp {{ number_format($r->anggaran,0,',','.') }}
                        <div style="font-size:10px;color:#8a7060">{{ $r->sumber_anggaran }}</div>
                    </td>
                    <td>
                        @php
                        $badges = [
                            'draft'     => 'background:#F1EFE8;color:#5F5E5A',
                            'diajukan'  => 'background:#E6F1FB;color:#0C447C',
                            'disetujui' => 'background:#EAF3DE;color:#27500A',
                            'ditolak'   => 'background:#FFF5F5;color:#C44444',
                        ];
                        @endphp
                        <span class="badge" style="{{ $badges[$r->status] ?? '' }}">
                            {{ ucfirst($r->status) }}
                        </span>
                    </td>
                    <td>
                        <div style="display:flex;gap:4px;flex-wrap:wrap">
                            <a href="/admin/rencana/{{ $r->id }}/edit" class="btn btn-outline btn-sm">
                                <i class="ti ti-edit"></i>
                            </a>
                            @if($r->status === 'diajukan')
                            <form method="POST" action="/admin/rencana/{{ $r->id }}/setujui">
                                @csrf @method('PUT')
                                <button class="btn btn-sm" style="background:#EAF3DE;color:#27500A;border-color:#6BA83A" title="Setujui">
                                    <i class="ti ti-check"></i>
                                </button>
                            </form>
                            <button onclick="showTolak({{ $r->id }})"
                                class="btn btn-sm" style="background:#FFF5F5;color:#C44444;border-color:#C44444" title="Tolak">
                                <i class="ti ti-x"></i>
                            </button>
                            @endif
                            <form method="POST" action="/admin/rencana/{{ $r->id }}"
                                onsubmit="return confirm('Hapus rencana ini?')">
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
                        Belum ada rencana diklat
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($rencana->hasPages())
    <div style="padding:12px 18px;border-top:1px solid #E0D8D0">{{ $rencana->links() }}</div>
    @endif
</div>

{{-- Modal tolak --}}
<div id="modal-tolak" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.4);z-index:999;align-items:center;justify-content:center">
    <div style="background:#F8F5F0;border-radius:10px;padding:20px;width:420px;max-width:90vw">
        <h3 style="font-size:14px;margin-bottom:4px;color:#2C1A1A">Tolak Rencana Diklat</h3>
        <p style="font-size:12px;color:#8a7060;margin-bottom:14px">Wajib isi alasan penolakan</p>
        <form method="POST" id="form-tolak">
            @csrf @method('PUT')
            <textarea name="catatan_admin" class="form-input" rows="3"
                placeholder="Tulis alasan penolakan (min. 10 karakter)..." required minlength="10"
                style="width:100%;padding:8px 10px;border:1px solid #D0C8C0;border-radius:6px;font-size:12px;font-family:inherit;margin-bottom:12px"></textarea>
            <div style="display:flex;gap:8px">
                <button type="submit" class="btn btn-sm" style="background:#C44444;color:#fff;border-color:#C44444">
                    <i class="ti ti-x"></i> Tolak
                </button>
                <button type="button" onclick="closeTolak()" class="btn btn-outline btn-sm">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
function showTolak(id) {
    document.getElementById('form-tolak').action = '/admin/rencana/' + id + '/tolak';
    document.getElementById('modal-tolak').style.display = 'flex';
}
function closeTolak() {
    document.getElementById('modal-tolak').style.display = 'none';
}
</script>
@endsection