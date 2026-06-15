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
    <button onclick="openModal('modal-tambah')" class="btn btn-primary">
        <i class="ti ti-plus"></i> Tambah Rencana
    </button>
</div>

@if(session('success'))
<div style="background:#EAF3DE;border:1px solid #6BA83A;color:#27500A;padding:10px 16px;border-radius:8px;margin-bottom:16px;font-size:13px">
    <i class="ti ti-circle-check"></i> {{ session('success') }}
</div>
@endif

{{-- Tabel --}}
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
                    <td style="font-size:12px;max-width:180px">{{ $r->nama_diklat }}</td>
                    <td style="font-size:11px">{{ $r->jenisDiklat->nama ?? '-' }}</td>
                    <td style="font-size:11px;white-space:nowrap">
                        {{ \Carbon\Carbon::parse($r->tgl_mulai)->format('d/m/Y') }}<br>
                        <span style="color:#8a7060">s/d {{ \Carbon\Carbon::parse($r->tgl_selesai)->format('d/m/Y') }}</span>
                    </td>
                    <td style="font-size:11px">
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
                            <button onclick="openEdit({{ $r->id }})"
                                class="btn btn-outline btn-sm" title="Edit">
                                <i class="ti ti-edit"></i>
                            </button>
                            @if($r->status === 'diajukan')
                            <form method="POST" action="/admin/rencana/{{ $r->id }}/setujui">
                                @csrf @method('PUT')
                                <button class="btn btn-sm" style="background:#EAF3DE;color:#27500A;border-color:#6BA83A" title="Setujui">
                                    <i class="ti ti-check"></i>
                                </button>
                            </form>
                            <button onclick="openTolak({{ $r->id }})"
                                class="btn btn-sm" style="background:#FFF5F5;color:#C44444;border-color:#C44444" title="Tolak">
                                <i class="ti ti-x"></i>
                            </button>
                            @endif
                            <button onclick="openDetail({{ $r->id }})"
                                class="btn btn-sm" style="border-color:#8a7060;color:#8a7060" title="Detail">
                                <i class="ti ti-eye"></i>
                            </button>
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
                        Belum ada rencana diklat — klik Tambah Rencana untuk mulai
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

{{-- ===== MODAL TAMBAH ===== --}}
<div id="modal-tambah" class="modal-overlay" style="display:none">
    <div class="modal-box">
        <div class="modal-head">
            <div>
                <div style="font-size:15px;font-weight:500;color:#F8F5F0">Tambah Rencana Diklat</div>
                <div style="font-size:11px;color:#9a7060;margin-top:2px">Semua kolom bertanda * wajib diisi</div>
            </div>
            <button onclick="closeModal('modal-tambah')" class="modal-close">&times;</button>
        </div>
        <div class="modal-body">
            <form method="POST" action="/admin/rencana/tambah" id="form-tambah">
                @csrf
                @include('admin.rencana._form', ['mode' => 'tambah'])
            </form>
        </div>
        <div class="modal-foot">
            <button type="submit" form="form-tambah" class="btn btn-primary">
                <i class="ti ti-send"></i> Ajukan Rencana
            </button>
            <button onclick="closeModal('modal-tambah')" class="btn btn-outline">Batal</button>
        </div>
    </div>
</div>

{{-- ===== MODAL EDIT ===== --}}
<div id="modal-edit" class="modal-overlay" style="display:none">
    <div class="modal-box">
        <div class="modal-head">
            <div>
                <div style="font-size:15px;font-weight:500;color:#F8F5F0">Edit Rencana Diklat</div>
                <div style="font-size:11px;color:#9a7060;margin-top:2px">Update data rencana diklat</div>
            </div>
            <button onclick="closeModal('modal-edit')" class="modal-close">&times;</button>
        </div>
        <div class="modal-body" id="modal-edit-body">
            <div style="text-align:center;padding:40px;color:#8a7060">
                <i class="ti ti-loader" style="font-size:24px"></i><br>Memuat data...
            </div>
        </div>
        <div class="modal-foot">
            <button type="submit" form="form-edit" class="btn btn-primary">
                <i class="ti ti-device-floppy"></i> Update
            </button>
            <button onclick="closeModal('modal-edit')" class="btn btn-outline">Batal</button>
        </div>
    </div>
</div>

{{-- ===== MODAL DETAIL ===== --}}
<div id="modal-detail" class="modal-overlay" style="display:none">
    <div class="modal-box">
        <div class="modal-head">
            <div style="font-size:15px;font-weight:500;color:#F8F5F0">Detail Rencana Diklat</div>
            <button onclick="closeModal('modal-detail')" class="modal-close">&times;</button>
        </div>
        <div class="modal-body" id="modal-detail-body">
            <div style="text-align:center;padding:40px;color:#8a7060">Memuat...</div>
        </div>
        <div class="modal-foot">
            <button onclick="closeModal('modal-detail')" class="btn btn-outline">Tutup</button>
        </div>
    </div>
</div>

{{-- ===== MODAL TOLAK ===== --}}
<div id="modal-tolak" class="modal-overlay" style="display:none">
    <div class="modal-box" style="max-width:440px">
        <div class="modal-head">
            <div style="font-size:15px;font-weight:500;color:#F8F5F0">Tolak Rencana Diklat</div>
            <button onclick="closeModal('modal-tolak')" class="modal-close">&times;</button>
        </div>
        <div class="modal-body">
            <p style="font-size:13px;color:#4a3a2a;margin-bottom:14px">
                Wajib mengisi alasan penolakan. Pegawai akan melihat catatan ini.
            </p>
            <form method="POST" id="form-tolak">
                @csrf @method('PUT')
                <label class="form-label">Alasan Penolakan <span style="color:red">*</span></label>
                <textarea name="catatan_admin" class="form-input" rows="4"
                    placeholder="Tulis alasan penolakan (min. 10 karakter)..."
                    required minlength="10" style="resize:vertical"></textarea>
            </form>
        </div>
        <div class="modal-foot">
            <button type="submit" form="form-tolak" class="btn"
                style="background:#C44444;color:#fff;border-color:#C44444">
                <i class="ti ti-x"></i> Tolak Rencana
            </button>
            <button onclick="closeModal('modal-tolak')" class="btn btn-outline">Batal</button>
        </div>
    </div>
</div>

{{-- Data rencana untuk JS --}}
<script>
const rencanaData = {
    @foreach($rencana as $r)
    {{ $r->id }}: {
        user_nama: "{{ addslashes($r->user->nama) }}",
        user_bidang: "{{ addslashes($r->user->bidang) }}",
        user_id: {{ $r->user_id }},
        jenis_diklat_id: {{ $r->jenis_diklat_id }},
        nama_diklat: "{{ addslashes($r->nama_diklat) }}",
        penyelenggara: "{{ addslashes($r->penyelenggara) }}",
        lokasi: "{{ addslashes($r->lokasi) }}",
        tgl_mulai: "{{ $r->tgl_mulai }}",
        tgl_selesai: "{{ $r->tgl_selesai }}",
        durasi_jp: {{ $r->durasi_jp }},
        anggaran: {{ $r->anggaran }},
        sumber_anggaran: "{{ $r->sumber_anggaran }}",
        tujuan: "{{ addslashes($r->tujuan) }}",
        kompetensi: "{{ addslashes($r->kompetensi) }}",
        status: "{{ $r->status }}",
        jenis_nama: "{{ addslashes($r->jenisDiklat->nama ?? '-') }}",
    },
    @endforeach
};

const jenisList = {
    @foreach($jenis as $j)
    {{ $j->id }}: "{{ addslashes($j->nama) }}",
    @endforeach
};

function openModal(id) {
    document.getElementById(id).style.display = 'flex';
    document.body.style.overflow = 'hidden';
}
function closeModal(id) {
    document.getElementById(id).style.display = 'none';
    document.body.style.overflow = '';
}

// Tutup modal kalau klik overlay
document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', function(e) {
        if (e.target === this) closeModal(this.id);
    });
});

// Buka modal edit — isi form dari data yang sudah ada
function openEdit(id) {
    const r = rencanaData[id];
    if (!r) return;

    // Build form edit
    let optionsPegawai = `<option value="${r.user_id}" selected>${r.user_nama}</option>`;
    let optionsJenis = '';
    for (const [jid, jnama] of Object.entries(jenisList)) {
        optionsJenis += `<option value="${jid}" ${parseInt(jid)===r.jenis_diklat_id?'selected':''}>${jnama}</option>`;
    }

    const sumberList = ['APBD','APBN','Dana Mandiri','Beasiswa','Lainnya'];
    let optionsSumber = sumberList.map(s =>
        `<option value="${s}" ${s===r.sumber_anggaran?'selected':''}>${s}</option>`
    ).join('');

    document.getElementById('modal-edit-body').innerHTML = `
    <form method="POST" action="/admin/rencana/${id}/edit" id="form-edit">
        <input type="hidden" name="_method" value="PUT">
        <input type="hidden" name="_token" value="{{ csrf_token() }}">

        <div class="section-sep">A. Identitas Diklat</div>
        <div class="grid2">
            <div style="grid-column:span 2">
                <label class="form-label">Pegawai</label>
                <input type="text" class="form-input" value="${r.user_nama} — ${r.user_bidang}"
                    disabled style="background:#F1EFE8;color:#8a7060">
            </div>
            <div>
                <label class="form-label">Jenis Diklat *</label>
                <select name="jenis_diklat_id" class="form-input">
                    ${optionsJenis}
                </select>
            </div>
            <div style="grid-column:span 2">
                <label class="form-label">Nama Diklat *</label>
                <input type="text" name="nama_diklat" class="form-input" value="${r.nama_diklat}">
            </div>
            <div>
                <label class="form-label">Penyelenggara *</label>
                <input type="text" name="penyelenggara" class="form-input" value="${r.penyelenggara}">
            </div>
            <div>
                <label class="form-label">Lokasi *</label>
                <input type="text" name="lokasi" class="form-input" value="${r.lokasi}">
            </div>
        </div>

        <div class="section-sep">B. Waktu & Durasi</div>
        <div class="grid3">
            <div>
                <label class="form-label">Tanggal Mulai *</label>
                <input type="date" name="tgl_mulai" class="form-input" value="${r.tgl_mulai}">
            </div>
            <div>
                <label class="form-label">Tanggal Selesai *</label>
                <input type="date" name="tgl_selesai" class="form-input" value="${r.tgl_selesai}">
            </div>
            <div>
                <label class="form-label">Durasi (JP) *</label>
                <input type="number" name="durasi_jp" class="form-input" value="${r.durasi_jp}" min="1">
            </div>
        </div>

        <div class="section-sep">C. Anggaran</div>
        <div class="grid2">
            <div>
                <label class="form-label">Anggaran (Rp) *</label>
                <input type="number" name="anggaran" class="form-input" value="${r.anggaran}" min="0">
            </div>
            <div>
                <label class="form-label">Sumber Anggaran *</label>
                <select name="sumber_anggaran" class="form-input">${optionsSumber}</select>
            </div>
        </div>

        <div class="section-sep">D. Tujuan & Kompetensi</div>
        <div class="grid2">
            <div>
                <label class="form-label">Tujuan *</label>
                <textarea name="tujuan" class="form-input" rows="3">${r.tujuan}</textarea>
            </div>
            <div>
                <label class="form-label">Kompetensi *</label>
                <textarea name="kompetensi" class="form-input" rows="3">${r.kompetensi}</textarea>
            </div>
        </div>
    </form>`;

    openModal('modal-edit');
}

// Buka modal detail
function openDetail(id) {
    const r = rencanaData[id];
    if (!r) return;

    const statusBadge = {
        draft: 'background:#F1EFE8;color:#5F5E5A',
        diajukan: 'background:#E6F1FB;color:#0C447C',
        disetujui: 'background:#EAF3DE;color:#27500A',
        ditolak: 'background:#FFF5F5;color:#C44444',
    };

    document.getElementById('modal-detail-body').innerHTML = `
    <div style="display:flex;flex-direction:column;gap:12px">
        <div style="display:flex;justify-content:space-between;align-items:center">
            <div>
                <div style="font-size:16px;font-weight:500;color:#2C1A1A">${r.nama_diklat}</div>
                <div style="font-size:12px;color:#8a7060;margin-top:2px">${r.jenis_nama}</div>
            </div>
            <span class="badge" style="${statusBadge[r.status]??''}">${r.status}</span>
        </div>
        <hr style="border-color:#E0D8D0">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;font-size:12px">
            <div><div style="color:#8a7060;font-size:11px">Pegawai</div><div style="font-weight:500">${r.user_nama}</div></div>
            <div><div style="color:#8a7060;font-size:11px">Bidang</div><div>${r.user_bidang}</div></div>
            <div><div style="color:#8a7060;font-size:11px">Penyelenggara</div><div>${r.penyelenggara}</div></div>
            <div><div style="color:#8a7060;font-size:11px">Lokasi</div><div>${r.lokasi}</div></div>
            <div><div style="color:#8a7060;font-size:11px">Tanggal Mulai</div><div>${r.tgl_mulai}</div></div>
            <div><div style="color:#8a7060;font-size:11px">Tanggal Selesai</div><div>${r.tgl_selesai}</div></div>
            <div><div style="color:#8a7060;font-size:11px">Durasi</div><div>${r.durasi_jp} JP</div></div>
            <div><div style="color:#8a7060;font-size:11px">Sumber Anggaran</div><div>${r.sumber_anggaran}</div></div>
            <div style="grid-column:span 2"><div style="color:#8a7060;font-size:11px">Anggaran</div><div style="font-size:16px;font-weight:500;color:#6B1B1B">Rp ${parseInt(r.anggaran).toLocaleString('id')}</div></div>
            <div style="grid-column:span 2"><div style="color:#8a7060;font-size:11px;margin-bottom:3px">Tujuan</div><div style="line-height:1.5">${r.tujuan}</div></div>
            <div style="grid-column:span 2"><div style="color:#8a7060;font-size:11px;margin-bottom:3px">Kompetensi</div><div style="line-height:1.5">${r.kompetensi}</div></div>
        </div>
    </div>`;

    openModal('modal-detail');
}

// Buka modal tolak
function openTolak(id) {
    document.getElementById('form-tolak').action = `/admin/rencana/${id}/tolak`;
    openModal('modal-tolak');
}

// Tutup modal dengan ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal-overlay').forEach(m => {
            if (m.style.display === 'flex') closeModal(m.id);
        });
    }
});
</script>

<style>
.modal-overlay {
    position: fixed; inset: 0; background: rgba(0,0,0,0.45);
    z-index: 999; align-items: center; justify-content: center;
    padding: 16px;
}
.modal-box {
    background: #F8F5F0; border-radius: 12px;
    width: 100%; max-width: 680px; max-height: 90vh;
    display: flex; flex-direction: column;
    box-shadow: 0 8px 32px rgba(59,10,10,0.18);
    overflow: hidden;
}
.modal-head {
    background: #3B0A0A; padding: 14px 20px;
    display: flex; align-items: center; justify-content: space-between;
    flex-shrink: 0;
}
.modal-close {
    width: 28px; height: 28px; border-radius: 6px;
    border: none; background: rgba(255,255,255,0.1);
    color: #F8F5F0; font-size: 18px; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    line-height: 1;
}
.modal-close:hover { background: rgba(255,255,255,0.2); }
.modal-body {
    padding: 20px; overflow-y: auto; flex: 1;
}
.modal-foot {
    padding: 12px 20px; border-top: 1px solid #E0D8D0;
    display: flex; gap: 8px; background: #F0ECE6;
    flex-shrink: 0;
}
.section-sep {
    font-size: 11px; font-weight: 500; text-transform: uppercase;
    letter-spacing: 0.07em; color: #6B1B1B;
    margin: 14px 0 10px; padding-bottom: 5px;
    border-bottom: 1px solid #F5EDED;
}
.section-sep:first-child { margin-top: 0; }
.grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 4px; }
.grid3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; margin-bottom: 4px; }
.form-label { display: block; font-size: 12px; font-weight: 500; color: #4a3a2a; margin-bottom: 4px; }
.form-input { width: 100%; padding: 8px 10px; border: 1px solid #D0C8C0; border-radius: 6px; font-size: 12px; color: #2C1A1A; font-family: inherit; background: #fff; }
.form-input:focus { outline: none; border-color: #6B1B1B; }
.form-error { font-size: 11px; color: #C44444; margin-top: 3px; }
</style>
@endsection