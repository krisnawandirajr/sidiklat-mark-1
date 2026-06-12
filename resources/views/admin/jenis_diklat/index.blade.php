@extends('layouts.app')
@section('title','Jenis Diklat')
@section('page-title','Jenis Diklat')
@section('page-sub','Kelola kategori diklat')

@section('content')
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:start">

{{-- Form tambah --}}
<div class="card">
    <div class="card-header"><h3>Tambah Jenis Diklat</h3></div>
    <div class="card-body">
        @if(session('success'))
        <div style="background:#EAF3DE;border:1px solid #6BA83A;color:#27500A;padding:8px 12px;border-radius:6px;margin-bottom:12px;font-size:12px">
            {{ session('success') }}
        </div>
        @endif
        <form method="POST" action="/admin/jenis-diklat">
            @csrf
            <div style="display:flex;flex-direction:column;gap:10px">
                <div>
                    <label class="form-label">Kode <span style="color:red">*</span></label>
                    <input type="text" name="kode" class="form-input" value="{{ old('kode') }}" placeholder="contoh: TK">
                    @error('kode')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">Nama Jenis Diklat <span style="color:red">*</span></label>
                    <input type="text" name="nama" class="form-input" value="{{ old('nama') }}" placeholder="contoh: Diklat Teknis">
                    @error('nama')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-input" rows="2" placeholder="Opsional">{{ old('deskripsi') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="ti ti-plus"></i> Tambah
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Tabel daftar --}}
<div class="card">
    <div class="card-header"><h3>Daftar Jenis Diklat</h3></div>
    <div class="card-body" style="padding:0">
        <table class="table">
            <thead>
                <tr><th>Kode</th><th>Nama</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($jenis as $j)
                <tr>
                    <td><code style="font-size:11px;background:#F5EDED;padding:2px 6px;border-radius:4px;color:#6B1B1B">{{ $j->kode }}</code></td>
                    <td style="font-size:12px">{{ $j->nama }}</td>
                    <td>
                        <div style="display:flex;gap:4px">
                            <button onclick="editJenis({{ $j->id }},'{{ $j->kode }}','{{ $j->nama }}','{{ $j->deskripsi }}')"
                                class="btn btn-outline btn-sm"><i class="ti ti-edit"></i></button>
                            <form method="POST" action="/admin/jenis-diklat/{{ $j->id }}"
                                onsubmit="return confirm('Hapus jenis diklat ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm" style="border-color:#C44444;color:#C44444">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="3" style="text-align:center;padding:20px;color:#aaa">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</div>

{{-- Modal edit --}}
<div id="modal-edit" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.4);z-index:999;align-items:center;justify-content:center">
    <div style="background:#F8F5F0;border-radius:10px;padding:20px;width:400px;max-width:90vw">
        <h3 style="font-size:14px;margin-bottom:14px;color:#2C1A1A">Edit Jenis Diklat</h3>
        <form method="POST" id="form-edit">
            @csrf @method('PUT')
            <div style="display:flex;flex-direction:column;gap:10px">
                <div>
                    <label class="form-label">Kode *</label>
                    <input type="text" name="kode" id="edit-kode" class="form-input">
                </div>
                <div>
                    <label class="form-label">Nama *</label>
                    <input type="text" name="nama" id="edit-nama" class="form-input">
                </div>
                <div>
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="edit-deskripsi" class="form-input" rows="2"></textarea>
                </div>
                <div style="display:flex;gap:8px;margin-top:4px">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" onclick="closeModal()" class="btn btn-outline">Batal</button>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
.form-label{display:block;font-size:12px;font-weight:500;color:#4a3a2a;margin-bottom:4px}
.form-input{width:100%;padding:7px 10px;border:1px solid #D0C8C0;border-radius:6px;font-size:12px;color:#2C1A1A;font-family:inherit;background:#fff}
.form-input:focus{outline:none;border-color:#6B1B1B}
.form-error{font-size:11px;color:#C44444;margin-top:3px}
</style>

<script>
function editJenis(id, kode, nama, deskripsi) {
    document.getElementById('form-edit').action = '/admin/jenis-diklat/' + id;
    document.getElementById('edit-kode').value = kode;
    document.getElementById('edit-nama').value = nama;
    document.getElementById('edit-deskripsi').value = deskripsi;
    document.getElementById('modal-edit').style.display = 'flex';
}
function closeModal() {
    document.getElementById('modal-edit').style.display = 'none';
}
</script>
@endsection