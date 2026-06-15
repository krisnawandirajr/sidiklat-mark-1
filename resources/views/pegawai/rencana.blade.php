@extends('layouts.pegawai')
@section('title','Rencana Diklat')
@section('page-title','Rencana Diklat Saya')
@section('page-sub','Daftar rencana diklat yang diajukan')

@section('content')
<div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
    <div>
        <h1>Rencana Diklat</h1>
        <p>Total {{ $rencana->total() }} rencana diklat</p>
    </div>
    <button onclick="document.getElementById('modal-tambah').style.display='flex'" class="btn btn-primary">
        <i class="ti ti-plus"></i> Ajukan Rencana
    </button>
</div>

@if(session('success'))
<div style="background:#EAF3DE;border:1px solid #6BA83A;color:#27500A;padding:10px 16px;border-radius:8px;margin-bottom:16px;font-size:13px">
    <i class="ti ti-circle-check"></i> {{ session('success') }}
</div>
@endif

<div class="card">
    <div class="card-header"><h3>Daftar Rencana</h3></div>
    <div class="card-body" style="padding:0">
        <table class="table">
            <thead>
                <tr><th>#</th><th>Nama Diklat</th><th>Jenis</th><th>Tanggal</th><th>Anggaran</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($rencana as $i => $r)
                <tr>
                    <td>{{ $rencana->firstItem() + $i }}</td>
                    <td>
                        <div style="font-size:12px;font-weight:500">{{ $r->nama_diklat }}</div>
                        <div style="font-size:10px;color:#8a7060">{{ $r->penyelenggara }}</div>
                    </td>
                    <td style="font-size:11px">{{ $r->jenisDiklat->nama ?? '-' }}</td>
                    <td style="font-size:11px;white-space:nowrap">
                        {{ \Carbon\Carbon::parse($r->tgl_mulai)->format('d/m/Y') }}<br>
                        <span style="color:#8a7060">s/d {{ \Carbon\Carbon::parse($r->tgl_selesai)->format('d/m/Y') }}</span>
                    </td>
                    <td style="font-size:11px">Rp {{ number_format($r->anggaran,0,',','.') }}<br>
                        <span style="font-size:10px;color:#8a7060">{{ $r->sumber_anggaran }}</span>
                    </td>
                    <td>
                        @php $badges = [
                            'draft'     => 'background:#F1EFE8;color:#5F5E5A',
                            'diajukan'  => 'background:#E6F1FB;color:#0C447C',
                            'disetujui' => 'background:#EAF3DE;color:#27500A',
                            'ditolak'   => 'background:#FFF5F5;color:#C44444',
                        ]; @endphp
                        <span class="badge" style="{{ $badges[$r->status] ?? '' }}">{{ ucfirst($r->status) }}</span>
                        @if($r->catatan_admin)
                        <div style="font-size:10px;color:#C44444;margin-top:3px">
                            <i class="ti ti-info-circle"></i> {{ $r->catatan_admin }}
                        </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:24px;color:#aaa">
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

{{-- Modal Ajukan Rencana --}}
<div id="modal-tambah" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);z-index:999;align-items:center;justify-content:center;padding:16px">
    <div style="background:#F8F5F0;border-radius:12px;width:100%;max-width:680px;max-height:90vh;display:flex;flex-direction:column;box-shadow:0 8px 32px rgba(59,10,10,0.18);overflow:hidden">
        <div style="background:#3B0A0A;padding:14px 20px;display:flex;align-items:center;justify-content:space-between;flex-shrink:0">
            <div>
                <div style="font-size:15px;font-weight:500;color:#F8F5F0">Ajukan Rencana Diklat</div>
                <div style="font-size:11px;color:#9a7060;margin-top:2px">Semua kolom * wajib diisi</div>
            </div>
            <button onclick="document.getElementById('modal-tambah').style.display='none'"
                style="width:28px;height:28px;border-radius:6px;border:none;background:rgba(255,255,255,0.1);color:#F8F5F0;font-size:18px;cursor:pointer">&times;</button>
        </div>
        <div style="padding:20px;overflow-y:auto;flex:1">
            <form method="POST" action="/pegawai/rencana" id="form-rencana">
                @csrf
                <div class="section-sep">A. Identitas Diklat</div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:4px">
                    <div>
                        <label class="form-label">Jenis Diklat <span style="color:red">*</span></label>
                        <select name="jenis_diklat_id" class="form-input" required>
                            <option value="">-- Pilih Jenis --</option>
                            @foreach($jenis as $j)
                            <option value="{{ $j->id }}">{{ $j->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="grid-column:span 1">
                        <label class="form-label">Nama Diklat <span style="color:red">*</span></label>
                        <input type="text" name="nama_diklat" class="form-input" required placeholder="Nama lengkap diklat">
                    </div>
                    <div>
                        <label class="form-label">Penyelenggara <span style="color:red">*</span></label>
                        <input type="text" name="penyelenggara" class="form-input" required placeholder="contoh: BPSDM Kaltim">
                    </div>
                    <div>
                        <label class="form-label">Lokasi <span style="color:red">*</span></label>
                        <input type="text" name="lokasi" class="form-input" required placeholder="Kota / Online">
                    </div>
                </div>

                <div class="section-sep">B. Waktu & Anggaran</div>
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;margin-bottom:4px">
                    <div>
                        <label class="form-label">Tanggal Mulai <span style="color:red">*</span></label>
                        <input type="date" name="tgl_mulai" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Tanggal Selesai <span style="color:red">*</span></label>
                        <input type="date" name="tgl_selesai" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Durasi (JP) <span style="color:red">*</span></label>
                        <input type="number" name="durasi_jp" class="form-input" required min="1" placeholder="JP">
                    </div>
                    <div>
                        <label class="form-label">Anggaran (Rp) <span style="color:red">*</span></label>
                        <input type="number" name="anggaran" class="form-input" required min="0">
                    </div>
                    <div style="grid-column:span 2">
                        <label class="form-label">Sumber Anggaran <span style="color:red">*</span></label>
                        <select name="sumber_anggaran" class="form-input" required>
                            <option value="">-- Pilih --</option>
                            @foreach($sumber as $s)
                            <option value="{{ $s }}">{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="section-sep">C. Tujuan & Kompetensi</div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                    <div>
                        <label class="form-label">Tujuan <span style="color:red">*</span></label>
                        <textarea name="tujuan" class="form-input" rows="3" required minlength="20"
                            placeholder="Min. 20 karakter..."></textarea>
                    </div>
                    <div>
                        <label class="form-label">Kompetensi yang Ditingkatkan <span style="color:red">*</span></label>
                        <textarea name="kompetensi" class="form-input" rows="3" required minlength="10"
                            placeholder="Min. 10 karakter..."></textarea>
                    </div>
                </div>
            </form>
        </div>
        <div style="padding:12px 20px;border-top:1px solid #E0D8D0;display:flex;gap:8px;background:#F0ECE6;flex-shrink:0">
            <button type="submit" form="form-rencana" class="btn btn-primary">
                <i class="ti ti-send"></i> Ajukan Rencana
            </button>
            <button onclick="document.getElementById('modal-tambah').style.display='none'" class="btn btn-outline">
                Batal
            </button>
        </div>
    </div>
</div>
@endsection