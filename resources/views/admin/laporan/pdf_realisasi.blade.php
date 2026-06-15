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
    .rp { text-align: right; }
    .plus { color: #C44444; }
    .minus { color: #27500A; }
</style>
</head>
<body>

<div class="kop">
    <h2>Inspektorat Daerah Kabupaten Paser</h2>
    <h3>SISTEM INFORMASI REKAPITULASI DIKLAT (SIDIKLAT)</h3>
    <p>Jl. ... Tana Paser, Kalimantan Timur</p>
</div>

<div class="judul">
    <h4>Laporan Realisasi Diklat</h4>
    <p>Tahun Anggaran {{ $tahun }} &nbsp;|&nbsp; Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
</div>

<table>
    <thead>
        <tr>
            <th style="width:25px">No</th>
            <th>Nama Pegawai</th>
            <th>NIP</th>
            <th>Nama Diklat Aktual</th>
            <th>Penyelenggara</th>
            <th>Tgl Mulai</th>
            <th>Tgl Selesai</th>
            <th>JP</th>
            <th>Anggaran Rencana</th>
            <th>Anggaran Aktual</th>
            <th>Selisih</th>
            <th>No. Sertifikat</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data as $i => $r)
        @php $selisih = $r->anggaran_aktual - $r->rencana->anggaran; @endphp
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $r->user->nama ?? '-' }}</td>
            <td style="font-family:monospace">{{ $r->user->nip ?? '-' }}</td>
            <td>{{ $r->nama_aktual }}</td>
            <td>{{ $r->penyelenggara_aktual }}</td>
            <td style="white-space:nowrap">{{ \Carbon\Carbon::parse($r->tgl_mulai_aktual)->format('d/m/Y') }}</td>
            <td style="white-space:nowrap">{{ \Carbon\Carbon::parse($r->tgl_selesai_aktual)->format('d/m/Y') }}</td>
            <td>{{ $r->durasi_jp_aktual ?? '-' }}</td>
            <td class="rp">{{ number_format($r->rencana->anggaran ?? 0,0,',','.') }}</td>
            <td class="rp">{{ number_format($r->anggaran_aktual,0,',','.') }}</td>
            <td class="rp {{ $selisih > 0 ? 'plus' : ($selisih < 0 ? 'minus' : '') }}">
                {{ $selisih >= 0 ? '+' : '' }}{{ number_format($selisih,0,',','.') }}
            </td>
            <td>{{ $r->no_sertifikat ?? '-' }}</td>
            <td>{{ ucfirst($r->status) }}</td>
        </tr>
        @empty
        <tr><td colspan="13" style="text-align:center;padding:10px">Tidak ada data</td></tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <td colspan="8" style="font-weight:bold;text-align:right;background:#F5EDED">Total:</td>
            <td class="rp" style="font-weight:bold;background:#F5EDED">
                {{ number_format($data->sum(fn($r) => $r->rencana->anggaran ?? 0),0,',','.') }}
            </td>
            <td class="rp" style="font-weight:bold;background:#F5EDED">
                {{ number_format($data->sum('anggaran_aktual'),0,',','.') }}
            </td>
            <td colspan="3" style="background:#F5EDED"></td>
        </tr>
    </tfoot>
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