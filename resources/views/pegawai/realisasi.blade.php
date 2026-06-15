@extends('layouts.pegawai')
@section('title','Realisasi Diklat')
@section('page-title','Realisasi Diklat Saya')
@section('page-sub','Diklat yang sudah terlaksana')

@section('content')
<div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
    <div><h1>Realisasi Diklat</h1><p>Total {{ $realisasi->total() }} realisasi</p></div>
    @if($rencanaDisetujui->count() > 0)
    <button onclick="document.getElementById('modal-realisasi').style.display='flex'" class="btn btn-primary">
        <i class="ti ti-plus"></i> Input Realisasi
    </button>
    @endif
</div>

@if(session('success'))
<div style="background:#EAF3DE;border:1px solid #6BA83A;color:#27500A;padding:10px 16px;border-radius:8px;margin-bottom:16px;font-size:13px">
    <i class="ti ti-circle-check"></i> {{ session('success') }}
</div>
@endif

@if($rencanaDisetujui->count() === 0 && $realisasi->total() === 0)
<div style="background:#E6F1FB;border:1px solid #B5D4F4;color:#0C447C;padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:13px">
    <i class="ti ti-info-circle"></i> Belum ada rencana yang disetujui. Ajukan rencana diklat terlebih dahulu.
</div>
@endif

<div class="card">
    <div class="card-header"><h3>Daftar Realisasi</h3></div>
    <div class="card-body" style="padding:0">
        <table class="table">
            <thead>
                <tr><th>#</th><th>Nama Diklat Aktual</th><th>Tanggal</th><th>Anggaran Aktual</th><th>Sertifikat</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($realisasi as $i => $r)
                <tr>
                    <td>{{ $realisasi->firstItem() + $i }}</td>
                    <td>
                        <div style="font-size:12px;font-weight:500">{{ $r->nama_aktual }}</div>
                        <div style="font-size:10px;color:#8a7060">dari: {{ $r->rencana->nama_diklat }}</div>
                    </td>
                    <td style="font-size:11px;white-space:nowrap">
                        {{ \Carbon\Carbon::parse($r->tgl_mulai_aktual)->format('d/m/Y') }}<br>
                        <span style="color:#8a7060">s/d {{ \Carbon\Carbon::parse($r->tgl_selesai_aktual)->format('d/m/Y') }}</span>
                    </td>
                    <td style="font-size:11px">Rp {{ number_format($r->anggaran_aktual,0,',','.') }}</td>
                    <td>
                        @if($r->sertifikat_path)
                        <a href="/pegawai/sertifikat/{{ $r->id }}/download" class="btn btn-outline btn-sm">
                            <i class="ti ti-download"></i> Unduh
                        </a>
                        @else
                        <span style="font-size:11px;color:#aaa">-</span>
                        @endif
                    </td>
                    <td>
                        @php $badges = ['selesai'=>'background:#EAF3DE;color:#27500A','tidak_jadi'=>'background:#FFF5F5;color:#C44444','sebagian'=>'background:#FAEEDA;color:#633806']; @endphp
                        <span class="badge" style="{{ $badges[$r->status]??'' }}">{{ ucfirst(str_replace('_',' ',$r->status)) }}</span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:24px;color:#aaa">Belum ada realisasi</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($realisasi->hasPages())
    <div style="padding:12px 18px;border-top:1px solid #E0D8D0">{{ $realisasi->links() }}</div>
    @endif
</div>

{{-- Modal Input Realisasi --}}
<div id="modal-realisasi" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);z-index:999;align-items:center;justify-content:center;padding:16px">
    <div style="background:#F8F5F0;border-radius:12px;width:100%;max-width:640px;max-height:90vh;display:flex;flex-direction:column;overflow:hidden;box-shadow:0 8px 32px rgba(59,10,10,0.18)">
        <div style="background:#3B0A0A;padding:14px 20px;display:flex;align-items:center;justify-content:space-between;flex-shrink:0">
            <div style="font-size:15px;font-weight:500;color:#F8F5F0">Input Realisasi Diklat</div>
            <button onclick="document.getElementById('modal-realisasi').style.display='none'"
                style="width:28px;height:28px;border-radius:6px;border:none;background:rgba(255,255,255,0.1);color:#F8F5F0;font-size:18px;cursor:pointer">&times;</button>
        </div>
        <div style="padding:20px;overflow-y:auto;flex:1">
            <form method="POST" action="/pegawai/realisasi" id="form-realisasi" enctype="multipart/form-data">
                @csrf
                <div style="margin-bottom:14px">
                    <label class="form-label">Pilih Rencana Diklat <span style="color:red">*</span></label>
                    <select name="rencana_id" class="form-input" required onchange="isiOtomatis(this)">
                        <option value="">-- Pilih rencana yang sudah disetujui --</option>
                        @foreach($rencanaDisetujui as $r)
                        <option value="{{ $r->id }}"
                            data-nama="{{ $r->nama_diklat }}"
                            data-penyelenggara="{{ $r->penyelenggara }}"
                            data-lokasi="{{ $r->lokasi }}"
                            data-mulai="{{ $r->tgl_mulai }}"
                            data-selesai="{{ $r->tgl_selesai }}"
                            data-jp="{{ $r->durasi_jp }}"
                            data-anggaran="{{ $r->anggaran }}">
                            {{ $r->nama_diklat }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:4px">
                    <div style="grid-column:span 2">
                        <label class="form-label">Nama Diklat Aktual <span style="color:red">*</span></label>
                        <input type="text" name="nama_aktual" id="nama_aktual" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Penyelenggara Aktual <span style="color:red">*</span></label>
                        <input type="text" name="penyelenggara_aktual" id="penyelenggara_aktual" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Lokasi Aktual</label>
                        <input type="text" name="lokasi_aktual" id="lokasi_aktual" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Tanggal Mulai <span style="color:red">*</span></label>
                        <input type="date" name="tgl_mulai_aktual" id="tgl_mulai_aktual" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Tanggal Selesai <span style="color:red">*</span></label>
                        <input type="date" name="tgl_selesai_aktual" id="tgl_selesai_aktual" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Durasi JP Aktual</label>
                        <input type="number" name="durasi_jp_aktual" id="durasi_jp_aktual" class="form-input" min="1">
                    </div>
                    <div>
                        <label class="form-label">Anggaran Aktual (Rp) <span style="color:red">*</span></label>
                        <input type="number" name="anggaran_aktual" id="anggaran_aktual" class="form-input" required min="0">
                    </div>
                    <div>
                        <label class="form-label">No. Sertifikat</label>
                        <input type="text" name="no_sertifikat" class="form-input">
                    </div>
                    <div style="grid-column:span 2">
                        <label class="form-label">Upload Sertifikat <span style="color:#8a7060;font-weight:400">(PDF/JPG/PNG, maks 2MB)</span></label>
                        <input type="file" name="sertifikat" class="form-input" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                    <div>
                        <label class="form-label">Status <span style="color:red">*</span></label>
                        <select name="status" class="form-input" required>
                            <option value="selesai">Selesai</option>
                            <option value="sebagian">Sebagian</option>
                            <option value="tidak_jadi">Tidak Jadi</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Keterangan Perbedaan</label>
                        <textarea name="keterangan_beda" class="form-input" rows="2" placeholder="Jika ada perbedaan dari rencana..."></textarea>
                    </div>
                </div>
            </form>
        </div>
        <div style="padding:12px 20px;border-top:1px solid #E0D8D0;display:flex;gap:8px;background:#F0ECE6;flex-shrink:0">
            <button type="submit" form="form-realisasi" class="btn btn-primary">
                <i class="ti ti-device-floppy"></i> Simpan Realisasi
            </button>
            <button onclick="document.getElementById('modal-realisasi').style.display='none'" class="btn btn-outline">Batal</button>
        </div>
    </div>
</div>

<script>
function isiOtomatis(select) {
    const opt = select.options[select.selectedIndex];
    if (!opt.value) return;
    document.getElementById('nama_aktual').value          = opt.dataset.nama;
    document.getElementById('penyelenggara_aktual').value = opt.dataset.penyelenggara;
    document.getElementById('lokasi_aktual').value        = opt.dataset.lokasi;
    document.getElementById('tgl_mulai_aktual').value     = opt.dataset.mulai;
    document.getElementById('tgl_selesai_aktual').value   = opt.dataset.selesai;
    document.getElementById('durasi_jp_aktual').value     = opt.dataset.jp;
    document.getElementById('anggaran_aktual').value      = opt.dataset.anggaran;
}
</script>
@endsection