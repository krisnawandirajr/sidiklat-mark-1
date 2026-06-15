@extends('layouts.app')
@section('title','Tambah Realisasi')
@section('page-title','Tambah Realisasi Diklat')
@section('page-sub','Input realisasi dari rencana yang disetujui')

@section('content')
<div style="max-width:780px">
<div class="card">
    <div class="card-header">
        <h3>Form Realisasi Diklat</h3>
        <a href="/admin/realisasi" class="btn btn-outline btn-sm">
            <i class="ti ti-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">

        @if($rencana->isEmpty())
        <div style="text-align:center;padding:30px;color:#8a7060">
            <i class="ti ti-calendar-off" style="font-size:40px;display:block;margin-bottom:10px;opacity:0.4"></i>
            Belum ada rencana diklat yang disetujui atau semua sudah direalisasikan.
            <div style="margin-top:10px">
                <a href="/admin/rencana" class="btn btn-outline btn-sm">Lihat Rencana Diklat</a>
            </div>
        </div>
        @else

        <form method="POST" action="/admin/realisasi/tambah" enctype="multipart/form-data">
            @csrf

            <div style="font-size:11px;font-weight:500;text-transform:uppercase;letter-spacing:0.07em;color:#6B1B1B;margin-bottom:10px;padding-bottom:5px;border-bottom:1px solid #F5EDED">
                A. Pilih Rencana Diklat
            </div>
            <div style="margin-bottom:16px">
                <label class="form-label">Rencana Diklat <span style="color:red">*</span></label>
                <select name="rencana_id" class="form-input {{ $errors->has('rencana_id')?'error':'' }}"
                    onchange="isiOtomatis(this)">
                    <option value="">-- Pilih Rencana yang Disetujui --</option>
                    @foreach($rencana as $r)
                    <option value="{{ $r->id }}"
                        data-nama="{{ $r->nama_diklat }}"
                        data-penyelenggara="{{ $r->penyelenggara }}"
                        data-lokasi="{{ $r->lokasi }}"
                        data-mulai="{{ $r->tgl_mulai }}"
                        data-selesai="{{ $r->tgl_selesai }}"
                        data-jp="{{ $r->durasi_jp }}"
                        data-anggaran="{{ $r->anggaran }}"
                        {{ old('rencana_id')==$r->id?'selected':'' }}>
                        {{ $r->user->nama }} — {{ $r->nama_diklat }}
                    </option>
                    @endforeach
                </select>
                @error('rencana_id')<div class="form-error">{{ $message }}</div>@enderror
                <div id="info-rencana" style="display:none;margin-top:8px;padding:10px 12px;background:#F5EDED;border-radius:6px;font-size:12px;color:#4a3a2a;border:1px solid #E0D0D0">
                    <strong>Rencana awal:</strong>
                    <span id="info-text"></span>
                </div>
            </div>

            <div style="font-size:11px;font-weight:500;text-transform:uppercase;letter-spacing:0.07em;color:#6B1B1B;margin-bottom:10px;padding-bottom:5px;border-bottom:1px solid #F5EDED">
                B. Data Realisasi Aktual <span style="font-size:10px;font-weight:400;color:#8a7060;text-transform:none">(boleh berbeda dari rencana)</span>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:16px">
                <div style="grid-column:span 2">
                    <label class="form-label">Nama Diklat Aktual <span style="color:red">*</span></label>
                    <input type="text" name="nama_aktual" id="nama_aktual"
                        class="form-input {{ $errors->has('nama_aktual')?'error':'' }}"
                        value="{{ old('nama_aktual') }}" placeholder="Nama diklat yang benar-benar diikuti">
                    @error('nama_aktual')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">Penyelenggara Aktual <span style="color:red">*</span></label>
                    <input type="text" name="penyelenggara_aktual" id="penyelenggara_aktual"
                        class="form-input {{ $errors->has('penyelenggara_aktual')?'error':'' }}"
                        value="{{ old('penyelenggara_aktual') }}">
                    @error('penyelenggara_aktual')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">Lokasi Aktual</label>
                    <input type="text" name="lokasi_aktual" id="lokasi_aktual"
                        class="form-input" value="{{ old('lokasi_aktual') }}">
                </div>
                <div>
                    <label class="form-label">Tanggal Mulai Aktual <span style="color:red">*</span></label>
                    <input type="date" name="tgl_mulai_aktual" id="tgl_mulai_aktual"
                        class="form-input {{ $errors->has('tgl_mulai_aktual')?'error':'' }}"
                        value="{{ old('tgl_mulai_aktual') }}">
                    @error('tgl_mulai_aktual')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">Tanggal Selesai Aktual <span style="color:red">*</span></label>
                    <input type="date" name="tgl_selesai_aktual" id="tgl_selesai_aktual"
                        class="form-input {{ $errors->has('tgl_selesai_aktual')?'error':'' }}"
                        value="{{ old('tgl_selesai_aktual') }}">
                    @error('tgl_selesai_aktual')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">Durasi Aktual (JP)</label>
                    <input type="number" name="durasi_jp_aktual" id="durasi_jp_aktual"
                        class="form-input" value="{{ old('durasi_jp_aktual') }}" min="1">
                </div>
            </div>

            <div style="font-size:11px;font-weight:500;text-transform:uppercase;letter-spacing:0.07em;color:#6B1B1B;margin-bottom:10px;padding-bottom:5px;border-bottom:1px solid #F5EDED">
                C. Anggaran & Sertifikat
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:16px">
                <div>
                    <label class="form-label">Anggaran Aktual (Rp) <span style="color:red">*</span></label>
                    <input type="number" name="anggaran_aktual" id="anggaran_aktual"
                        class="form-input {{ $errors->has('anggaran_aktual')?'error':'' }}"
                        value="{{ old('anggaran_aktual') }}" min="0">
                    @error('anggaran_aktual')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">No. Sertifikat</label>
                    <input type="text" name="no_sertifikat" class="form-input"
                        value="{{ old('no_sertifikat') }}" placeholder="Nomor pada sertifikat">
                </div>
                <div style="grid-column:span 2">
                    <label class="form-label">Upload Sertifikat <span style="color:#8a7060;font-weight:400">(PDF/JPG/PNG, maks 2MB)</span></label>
                    <input type="file" name="sertifikat" class="form-input {{ $errors->has('sertifikat')?'error':'' }}"
                        accept=".pdf,.jpg,.jpeg,.png">
                    @error('sertifikat')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div>

            <div style="font-size:11px;font-weight:500;text-transform:uppercase;letter-spacing:0.07em;color:#6B1B1B;margin-bottom:10px;padding-bottom:5px;border-bottom:1px solid #F5EDED">
                D. Status & Keterangan
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:20px">
                <div>
                    <label class="form-label">Status Realisasi <span style="color:red">*</span></label>
                    <select name="status" class="form-input {{ $errors->has('status')?'error':'' }}">
                        <option value="">-- Pilih Status --</option>
                        <option value="selesai" {{ old('status')=='selesai'?'selected':'' }}>Selesai</option>
                        <option value="sebagian" {{ old('status')=='sebagian'?'selected':'' }}>Sebagian</option>
                        <option value="tidak_jadi" {{ old('status')=='tidak_jadi'?'selected':'' }}>Tidak Jadi</option>
                    </select>
                    @error('status')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">Keterangan Perbedaan</label>
                    <textarea name="keterangan_beda" class="form-input" rows="3"
                        placeholder="Jelaskan jika ada perbedaan dari rencana awal...">{{ old('keterangan_beda') }}</textarea>
                </div>
            </div>

            <div style="display:flex;gap:10px">
                <button type="submit" class="btn btn-primary">
                    <i class="ti ti-device-floppy"></i> Simpan Realisasi
                </button>
                <a href="/admin/realisasi" class="btn btn-outline">Batal</a>
            </div>
        </form>
        @endif
    </div>
</div>
</div>

<style>
.form-label{display:block;font-size:12px;font-weight:500;color:#4a3a2a;margin-bottom:5px}
.form-input{width:100%;padding:8px 10px;border:1px solid #D0C8C0;border-radius:6px;font-size:12px;color:#2C1A1A;font-family:inherit;background:#fff}
.form-input:focus{outline:none;border-color:#6B1B1B}
.form-input.error{border-color:#C44444;background:#FFF5F5}
.form-error{font-size:11px;color:#C44444;margin-top:3px}
</style>

<script>
function isiOtomatis(select) {
    const opt = select.options[select.selectedIndex];
    if (!opt.value) {
        document.getElementById('info-rencana').style.display = 'none';
        return;
    }
    // Isi otomatis dari data rencana
    document.getElementById('nama_aktual').value = opt.dataset.nama;
    document.getElementById('penyelenggara_aktual').value = opt.dataset.penyelenggara;
    document.getElementById('lokasi_aktual').value = opt.dataset.lokasi;
    document.getElementById('tgl_mulai_aktual').value = opt.dataset.mulai;
    document.getElementById('tgl_selesai_aktual').value = opt.dataset.selesai;
    document.getElementById('durasi_jp_aktual').value = opt.dataset.jp;
    document.getElementById('anggaran_aktual').value = opt.dataset.anggaran;

    // Tampilkan info rencana
    document.getElementById('info-rencana').style.display = 'block';
    document.getElementById('info-text').textContent =
        ' ' + opt.dataset.nama + ' | ' + opt.dataset.penyelenggara +
        ' | Rp ' + parseInt(opt.dataset.anggaran).toLocaleString('id');
}
</script>
@endsection