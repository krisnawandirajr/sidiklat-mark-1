<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: Arial, sans-serif; font-size: 10px; color: #2C1A1A; }
    .kop { text-align: center; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 2px solid #6B1B1B; }
    .kop h2 { font-size: 13px; font-weight: bold; text-transform: uppercase; }
    .kop h3 { font-size: 11px; margin-top: 3px; }
    .kop p  { font-size: 10px; color: #555; margin-top: 2px; }
    .judul  { text-align: center; margin-bottom: 10px; }
    .judul h4 { font-size: 12px; font-weight: bold; text-transform: uppercase; }
    .judul p  { font-size: 10px; color: #555; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
    th { background: #6B1B1B; color: #F8F5F0; padding: 5px 6px; font-size: 9px; text-align: left; }
    td { padding: 4px 6px; border-bottom: 0.5px solid #E0D8D0; font-size: 9px; vertical-align: top; }
    tr:nth-child(even) td { background: #F5EDED; }
    .footer { margin-top: 20px; display: flex; justify-content: flex-end; }
    .ttd { text-align: center; width: 200px; }
    .ttd p { font-size: 10px; }
    .ttd .space { height: 60px; }
    .level-dasar    { color: #0C447C; }
    .level-menengah { color: #27500A; }
    .level-lanjutan { color: #633806; }
    .level-ahli     { color: #6B1B1B; font-weight: bold; }
</style>
</head>
<body>

<div class="kop">
    <h2>Inspektorat Daerah Kabupaten Paser</h2>
    <h3>SISTEM INFORMASI REKAPITULASI DIKLAT (SIDIKLAT)</h3>
    <p>Jl. ... Tana Paser, Kalimantan Timur</p>
</div>

<div class="judul">
    <h4>Laporan Peta Kompetensi Pegawai</h4>
    <p>
        @if($filterBidang) Bidang: {{ $filterBidang }} @endif
        @if($tahun) | Tahun: {{ $tahun }} @endif
        &nbsp;|&nbsp; Dicetak: {{ now()->format('d/m/Y H:i') }}
    </p>
</div>

<table>
    <thead>
        <tr>
            <th style="width:25px">No</th>
            <th>Nama Pegawai</th>
            <th>NIP</th>
            <th>Jabatan</th>
            <th>Bidang Pegawai</th>
            <th>Nama Kompetensi</th>
            <th>Bidang Kompetensi</th>
            <th>Level</th>
            <th>Tahun</th>
            <th>Sumber</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data as $i => $k)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $k->user->nama ?? '-' }}</td>
            <td style="font-family:monospace">{{ $k->user->nip ?? '-' }}</td>
            <td>{{ $k->user->jabatan ?? '-' }}</td>
            <td>{{ $k->user->bidang ?? '-' }}</td>
            <td>{{ $k->nama_kompetensi }}</td>
            <td>{{ $k->bidang_kompetensi }}</td>
            <td class="level-{{ $k->level }}">{{ ucfirst($k->level) }}</td>
            <td>{{ $k->tahun }}</td>
            <td>{{ $k->sumber ?? '-' }}</td>
        </tr>
        @empty
        <tr><td colspan="10" style="text-align:center;padding:10px">Tidak ada data</td></tr>
        @endforelse
    </tbody>
</table>

<div class="footer">
    <div class="ttd">
        <p>Tana Paser, {{ now()->format('d F Y') }}</p>
        <p>Inspektur Daerah Kabupaten Paser</p>
        <div class="space"></div>
        <p style="font-weight:bold">(...................................)</p>
        <p>NIP. ................................</p>
    </div>
</div>

</body>
</html>