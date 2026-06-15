@extends('layouts.pegawai')
@section('title','Dashboard')
@section('page-title','Dashboard')
@section('page-sub','Selamat datang, ' . Auth::user()->nama)

@section('content')
<div class="page-header">
    <h1>Halo, {{ Auth::user()->nama }} 👋</h1>
    <p>{{ Auth::user()->jabatan }} — {{ Auth::user()->bidang }}</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Rencana Diklat Saya</div>
        <div class="stat-value">{{ $totalRencana }}</div>
        <div class="stat-sub">Total yang diajukan</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Diklat Terealisasi</div>
        <div class="stat-value">{{ $totalRealisasi }}</div>
        <div class="stat-sub">Sudah selesai diikuti</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Kompetensi</div>
        <div class="stat-value">{{ $totalKompetensi }}</div>
        <div class="stat-sub">Kompetensi tercatat</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:3fr 2fr;gap:16px">
    {{-- Rencana aktif --}}
    <div class="card">
        <div class="card-header">
            <h3>Rencana Diklat Aktif</h3>
            <a href="/pegawai/rencana" class="btn btn-outline btn-sm">Lihat semua</a>
        </div>
        <div class="card-body" style="padding:0">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama Diklat</th>
                        <th>Tanggal</th>
                        <th>Anggaran</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rencanaAktif as $r)
                    <tr>
                        <td>
                            <div style="font-size:12px;font-weight:500">{{ $r->nama_diklat }}</div>
                            <div style="font-size:10px;color:#8a7060">{{ $r->jenisDiklat->nama ?? '-' }}</div>
                        </td>
                        <td style="font-size:11px;white-space:nowrap">
                            {{ \Carbon\Carbon::parse($r->tgl_mulai)->format('d/m/Y') }}
                        </td>
                        <td style="font-size:11px">Rp {{ number_format($r->anggaran,0,',','.') }}</td>
                        <td>
                            @php $badges = [
                                'draft'     => 'background:#F1EFE8;color:#5F5E5A',
                                'diajukan'  => 'background:#E6F1FB;color:#0C447C',
                                'disetujui' => 'background:#EAF3DE;color:#27500A',
                                'ditolak'   => 'background:#FFF5F5;color:#C44444',
                            ]; @endphp
                            <span class="badge" style="{{ $badges[$r->status] ?? '' }}">
                                {{ ucfirst($r->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align:center;padding:20px;color:#aaa">
                            Belum ada rencana diklat —
                            <a href="/pegawai/rencana" style="color:#6B1B1B">ajukan sekarang</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Info pegawai --}}
    <div class="card">
        <div class="card-header"><h3>Profil Singkat</h3></div>
        <div class="card-body">
            <div style="text-align:center;margin-bottom:16px">
                <div style="width:56px;height:56px;border-radius:50%;background:#6B1B1B;color:#F8F5F0;display:flex;align-items:center;justify-content:center;font-size:20px;font-weight:500;margin:0 auto 8px">
                    {{ strtoupper(substr(Auth::user()->nama,0,2)) }}
                </div>
                <div style="font-size:14px;font-weight:500;color:#2C1A1A">{{ Auth::user()->nama }}</div>
            </div>
            <div style="display:flex;flex-direction:column;gap:8px;font-size:12px">
                <div style="display:flex;gap:8px">
                    <span style="color:#8a7060;min-width:80px">NIP</span>
                    <span style="font-family:monospace;color:#2C1A1A">{{ Auth::user()->nip }}</span>
                </div>
                <div style="display:flex;gap:8px">
                    <span style="color:#8a7060;min-width:80px">Jabatan</span>
                    <span>{{ Auth::user()->jabatan }}</span>
                </div>
                @if(Auth::user()->pangkat_golongan)
                <div style="display:flex;gap:8px">
                    <span style="color:#8a7060;min-width:80px">Pangkat</span>
                    <span>{{ Auth::user()->pangkat_golongan }}</span>
                </div>
                @endif
                <div style="display:flex;gap:8px">
                    <span style="color:#8a7060;min-width:80px">Bidang</span>
                    <span>{{ Auth::user()->bidang }}</span>
                </div>
                <div style="display:flex;gap:8px">
                    <span style="color:#8a7060;min-width:80px">Anggaran</span>
                    <span style="color:#6B1B1B;font-weight:500">Rp {{ number_format($totalAnggaran,0,',','.') }}</span>
                </div>
            </div>
            <div style="margin-top:14px;display:flex;flex-direction:column;gap:6px">
                <a href="/pegawai/rencana" class="btn btn-primary" style="justify-content:center">
                    <i class="ti ti-plus"></i> Ajukan Rencana Diklat
                </a>
                <a href="/pegawai/profil" class="btn btn-outline" style="justify-content:center">
                    <i class="ti ti-user"></i> Lihat Profil Lengkap
                </a>
            </div>
        </div>
    </div>
</div>
@endsection