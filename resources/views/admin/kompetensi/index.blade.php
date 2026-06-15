@extends('layouts.app')
@section('title','Peta Kompetensi')
@section('page-title','Peta Kompetensi')
@section('page-sub','Kompetensi pegawai — sortable per bidang & per orang')

@section('content')
<div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
    <div>
        <h1>Peta Kompetensi</h1>
        <p>Total {{ $kompetensi->total() }} data kompetensi</p>
    </div>
    <a href="/admin/kompetensi/tambah" class="btn btn-primary">
        <i class="ti ti-plus"></i> Tambah Kompetensi
    </a>
</div>

@if(session('success'))
<div style="background:#EAF3DE;border:1px solid #6BA83A;color:#27500A;padding:10px 16px;border-radius:8px;margin-bottom:16px;font-size:13px">
    <i class="ti ti-circle-check"></i> {{ session('success') }}
</div>
@endif

{{-- Filter & Sort --}}
<div class="card" style="margin-bottom:14px">
    <div class="card-body" style="padding:12px 16px">
        <form method="GET" action="/admin/kompetensi" style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap">

            {{-- Sort --}}
            <div>
                <label style="font-size:11px;font-weight:500;color:#4a3a2a;display:block;margin-bottom:4px">Urutkan</label>
                <div style="display:flex;gap:6px">
                    <a href="?sort=bidang&bidang={{ $filterBidang }}&user_id={{ $filterUser }}"
                        class="btn btn-sm {{ $sortBy=='bidang'?'btn-primary':'btn-outline' }}">
                        <i class="ti ti-building"></i> Per Bidang
                    </a>
                    <a href="?sort=orang&bidang={{ $filterBidang }}&user_id={{ $filterUser }}"
                        class="btn btn-sm {{ $sortBy=='orang'?'btn-primary':'btn-outline' }}">
                        <i class="ti ti-user"></i> Per Orang
                    </a>
                </div>
            </div>

            {{-- Filter bidang --}}
            <div>
                <label style="font-size:11px;font-weight:500;color:#4a3a2a;display:block;margin-bottom:4px">Filter Bidang</label>
                <select name="bidang" onchange="this.form.submit()"
                    style="padding:6px 10px;border:1px solid #D0C8C0;border-radius:6px;font-size:12px;font-family:inherit">
                    <option value="">Semua Bidang</option>
                    @foreach($bidangList as $b)
                    <option value="{{ $b }}" {{ $filterBidang==$b?'selected':'' }}>{{ $b }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Filter pegawai --}}
            <div>
                <label style="font-size:11px;font-weight:500;color:#4a3a2a;display:block;margin-bottom:4px">Filter Pegawai</label>
                <select name="user_id" onchange="this.form.submit()"
                    style="padding:6px 10px;border:1px solid #D0C8C0;border-radius:6px;font-size:12px;font-family:inherit;max-width:200px">
                    <option value="">Semua Pegawai</option>
                    @foreach($pegawai as $p)
                    <option value="{{ $p->id }}" {{ $filterUser==$p->id?'selected':'' }}>{{ $p->nama }}</option>
                    @endforeach
                </select>
            </div>

            @if($filterBidang || $filterUser)
            <div>
                <a href="/admin/kompetensi?sort={{ $sortBy }}" class="btn btn-sm"
                    style="border-color:#C44444;color:#6B1B1B">
                    <i class="ti ti-x"></i> Reset filter
                </a>
            </div>
            @endif

            <input type="hidden" name="sort" value="{{ $sortBy }}">
        </form>
    </div>
</div>

{{-- Tabel --}}
<div class="card">
    <div class="card-header">
        <h3>
            @if($sortBy === 'orang')
                <i class="ti ti-user" style="font-size:14px"></i> Diurutkan per Orang
            @else
                <i class="ti ti-building" style="font-size:14px"></i> Diurutkan per Bidang Kompetensi
            @endif
        </h3>
    </div>
    <div class="card-body" style="padding:0">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Pegawai</th>
                    <th>Nama Kompetensi</th>
                    <th>Bidang Kompetensi</th>
                    <th>Level</th>
                    <th>Tahun</th>
                    <th>Sumber</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
                $levelColors = [
                    'dasar'    => 'background:#E6F1FB;color:#0C447C',
                    'menengah' => 'background:#EAF3DE;color:#27500A',
                    'lanjutan' => 'background:#FAEEDA;color:#633806',
                    'ahli'     => 'background:#F5EDED;color:#6B1B1B',
                ];
                @endphp
                @forelse($kompetensi as $i => $k)
                <tr>
                    <td>{{ $kompetensi->firstItem() + $i }}</td>
                    <td>
                        <div style="font-size:12px;font-weight:500">{{ $k->user->nama }}</div>
                        <div style="font-size:10px;color:#8a7060">{{ $k->user->jabatan }}</div>
                    </td>
                    <td style="font-size:12px">{{ $k->nama_kompetensi }}</td>
                    <td>
                        <span style="font-size:11px;padding:2px 8px;background:#F5EDED;border-radius:6px;color:#6B1B1B">
                            {{ $k->bidang_kompetensi }}
                        </span>
                    </td>
                    <td>
                        <span class="badge" style="{{ $levelColors[$k->level] ?? '' }}">
                            {{ ucfirst($k->level) }}
                        </span>
                    </td>
                    <td style="font-size:12px">{{ $k->tahun }}</td>
                    <td style="font-size:11px;color:#8a7060;max-width:150px">
                        {{ $k->sumber ?? '-' }}
                    </td>
                    <td>
                        <div style="display:flex;gap:4px">
                            <a href="/admin/kompetensi/{{ $k->id }}/edit" class="btn btn-outline btn-sm">
                                <i class="ti ti-edit"></i>
                            </a>
                            <form method="POST" action="/admin/kompetensi/{{ $k->id }}"
                                onsubmit="return confirm('Hapus kompetensi ini?')">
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
                        Belum ada data peta kompetensi
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($kompetensi->hasPages())
    <div style="padding:12px 18px;border-top:1px solid #E0D8D0">{{ $kompetensi->links() }}</div>
    @endif
</div>
@endsection