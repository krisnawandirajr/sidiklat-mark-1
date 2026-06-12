@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-sub', 'Rekapitulasi Diklat TA 2025')

@section('content')
<div class="page-header">
    <h1>Selamat datang, {{ Auth::user()->nama }}</h1>
    <p>Ringkasan data diklat Inspektorat Daerah Kabupaten Paser</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Total Pegawai</div>
        <div class="stat-value">76</div>
        <div class="stat-sub">+ 1 admin</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Rencana Diklat</div>
        <div class="stat-value">0</div>
        <div class="stat-sub">TA 2025</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Terealisasi</div>
        <div class="stat-value">0</div>
        <div class="stat-sub">dari total rencana</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Anggaran Terpakai</div>
        <div class="stat-value">Rp 0</div>
        <div class="stat-sub">TA 2025</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Rencana Diklat Terbaru</h3>
        <a href="/admin/rencana" class="btn btn-outline btn-sm">Lihat semua</a>
    </div>
    <div class="card-body" style="padding:0">
        <table class="table">
            <thead>
                <tr>
                    <th>Pegawai</th>
                    <th>Nama Diklat</th>
                    <th>Anggaran</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="4" style="text-align:center;color:#aaa;padding:24px">
                        Belum ada data rencana diklat
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection