@extends('layouts.pegawai')
@section('title','Peta Kompetensi')
@section('page-title','Peta Kompetensi Saya')
@section('page-sub','Daftar kompetensi yang dimiliki')

@section('content')
<div class="page-header">
    <h1>Peta Kompetensi</h1>
    <p>Kompetensi dikelola oleh admin berdasarkan diklat yang diselesaikan</p>
</div>

<div class="card">
    <div class="card-header"><h3>Daftar Kompetensi</h3></div>
    <div class="card-body" style="padding:0">
        <table class="table">
            <thead>
                <tr><th>#</th><th>Nama Kompetensi</th><th>Bidang</th><th>Level</th><th>Tahun</th><th>Sumber</th></tr>
            </thead>
            <tbody>
                @php $levelColors = ['dasar'=>'background:#E6F1FB;color:#0C447C','menengah'=>'background:#EAF3DE;color:#27500A','lanjutan'=>'background:#FAEEDA;color:#633806','ahli'=>'background:#F5EDED;color:#6B1B1B']; @endphp
                @forelse($kompetensi as $i => $k)
                <tr>
                    <td>{{ $kompetensi->firstItem() + $i }}</td>
                    <td style="font-size:12px;font-weight:500">{{ $k->nama_kompetensi }}</td>
                    <td><span style="font-size:11px;padding:2px 8px;background:#F5EDED;border-radius:6px;color:#6B1B1B">{{ $k->bidang_kompetensi }}</span></td>
                    <td><span class="badge" style="{{ $levelColors[$k->level]??'' }}">{{ ucfirst($k->level) }}</span></td>
                    <td style="font-size:12px">{{ $k->tahun }}</td>
                    <td style="font-size:11px;color:#8a7060">{{ $k->sumber ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:24px;color:#aaa">Belum ada data kompetensi</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($kompetensi->hasPages())
    <div style="padding:12px 18px;border-top:1px solid #E0D8D0">{{ $kompetensi->links() }}</div>
    @endif
</div>
@endsection