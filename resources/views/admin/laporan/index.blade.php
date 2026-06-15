@extends('layouts.app')
@section('title','Export Laporan')
@section('page-title','Export Laporan')
@section('page-sub','Download data dalam format Excel & PDF')

@section('content')
<div class="page-header">
    <h1>Export Laporan</h1>
    <p>Pilih jenis laporan dan format yang diinginkan</p>
</div>

{{-- Ringkasan data --}}
<div class="stats-grid" style="margin-bottom:24px">
    <div class="stat-card">
        <div class="stat-label">Total Pegawai Aktif</div>
        <div class="stat-value">{{ $totalPegawai }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Rencana Diklat</div>
        <div class="stat-value">{{ $totalRencana }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Realisasi</div>
        <div class="stat-value">{{ $totalRealisasi }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Kompetensi</div>
        <div class="stat-value">{{ $totalKompetensi }}</div>
    </div>
</div>

@php $tahunList = range(date('Y'), 2020); @endphp

{{-- Card 1: Rencana Diklat --}}
<div class="card" style="margin-bottom:16px">
    <div class="card-header" style="background:#F5EDED;border-bottom-color:#E0D0D0">
        <h3><i class="ti ti-calendar-event" style="color:#6B1B1B"></i> Rencana Diklat</h3>
    </div>
    <div class="card-body">
        <form style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap">
            <div>
                <label style="font-size:11px;font-weight:500;color:#4a3a2a;display:block;margin-bottom:4px">Tahun</label>
                <select name="tahun" id="tahun-rencana"
                    style="padding:6px 10px;border:1px solid #D0C8C0;border-radius:6px;font-size:12px;font-family:inherit">
                    @foreach($tahunList as $t)
                    <option value="{{ $t }}" {{ $t==date('Y')?'selected':'' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="font-size:11px;font-weight:500;color:#4a3a2a;display:block;margin-bottom:4px">Status</label>
                <select name="status" id="status-rencana"
                    style="padding:6px 10px;border:1px solid #D0C8C0;border-radius:6px;font-size:12px;font-family:inherit">
                    <option value="">Semua Status</option>
                    <option value="draft">Draft</option>
                    <option value="diajukan">Diajukan</option>
                    <option value="disetujui">Disetujui</option>
                    <option value="ditolak">Ditolak</option>
                </select>
            </div>
            <div style="display:flex;gap:8px">
                <button type="button" onclick="downloadLaporan('excel','rencana','tahun-rencana','status-rencana')"
                    class="btn btn-primary">
                    <i class="ti ti-file-spreadsheet"></i> Excel
                </button>
                <button type="button" onclick="downloadLaporan('pdf','rencana','tahun-rencana','status-rencana')"
                    class="btn btn-outline">
                    <i class="ti ti-file-type-pdf"></i> PDF
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Card 2: Realisasi Diklat --}}
<div class="card" style="margin-bottom:16px">
    <div class="card-header" style="background:#F5EDED;border-bottom-color:#E0D0D0">
        <h3><i class="ti ti-check-list" style="color:#6B1B1B"></i> Realisasi Diklat</h3>
    </div>
    <div class="card-body">
        <form style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap">
            <div>
                <label style="font-size:11px;font-weight:500;color:#4a3a2a;display:block;margin-bottom:4px">Tahun</label>
                <select name="tahun" id="tahun-realisasi"
                    style="padding:6px 10px;border:1px solid #D0C8C0;border-radius:6px;font-size:12px;font-family:inherit">
                    @foreach($tahunList as $t)
                    <option value="{{ $t }}" {{ $t==date('Y')?'selected':'' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display:flex;gap:8px">
                <button type="button" onclick="downloadLaporan('excel','realisasi','tahun-realisasi')"
                    class="btn btn-primary">
                    <i class="ti ti-file-spreadsheet"></i> Excel
                </button>
                <button type="button" onclick="downloadLaporan('pdf','realisasi','tahun-realisasi')"
                    class="btn btn-outline">
                    <i class="ti ti-file-type-pdf"></i> PDF
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Card 3: Peta Kompetensi --}}
<div class="card">
    <div class="card-header" style="background:#F5EDED;border-bottom-color:#E0D0D0">
        <h3><i class="ti ti-map" style="color:#6B1B1B"></i> Peta Kompetensi</h3>
    </div>
    <div class="card-body">
        <form style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap">
            <div>
                <label style="font-size:11px;font-weight:500;color:#4a3a2a;display:block;margin-bottom:4px">Tahun (opsional)</label>
                <select name="tahun" id="tahun-komp"
                    style="padding:6px 10px;border:1px solid #D0C8C0;border-radius:6px;font-size:12px;font-family:inherit">
                    <option value="">Semua Tahun</option>
                    @foreach($tahunList as $t)
                    <option value="{{ $t }}">{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="font-size:11px;font-weight:500;color:#4a3a2a;display:block;margin-bottom:4px">Bidang (opsional)</label>
                <input type="text" id="bidang-komp" placeholder="contoh: Teknis Audit"
                    style="padding:6px 10px;border:1px solid #D0C8C0;border-radius:6px;font-size:12px;font-family:inherit">
            </div>
            <div style="display:flex;gap:8px">
                <button type="button" onclick="downloadKomp('excel')" class="btn btn-primary">
                    <i class="ti ti-file-spreadsheet"></i> Excel
                </button>
                <button type="button" onclick="downloadKomp('pdf')" class="btn btn-outline">
                    <i class="ti ti-file-type-pdf"></i> PDF
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function downloadLaporan(format, jenis, tahunId, statusId) {
    const tahun  = document.getElementById(tahunId)?.value ?? '';
    const status = statusId ? (document.getElementById(statusId)?.value ?? '') : '';
    let url = '/admin/laporan/' + format + '/' + jenis + '?tahun=' + tahun;
    if (status) url += '&status=' + status;
    window.location.href = url;
}
function downloadKomp(format) {
    const tahun  = document.getElementById('tahun-komp').value;
    const bidang = document.getElementById('bidang-komp').value;
    let url = '/admin/laporan/' + format + '/kompetensi?tahun=' + tahun + '&bidang=' + bidang;
    window.location.href = url;
}
</script>
@endsection