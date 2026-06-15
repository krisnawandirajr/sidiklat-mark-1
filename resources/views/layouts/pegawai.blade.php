<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIDIKLAT') — Inspektorat Kab. Paser</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #F0ECE6; display: flex; min-height: 100vh; }
        .sidebar {
            width: 220px; min-height: 100vh; background: #3B0A0A;
            display: flex; flex-direction: column; position: fixed; left: 0; top: 0; z-index: 100;
        }
        .sidebar-logo {
            padding: 18px 16px 14px; border-bottom: 1px solid rgba(255,255,255,0.07);
            text-align: center;
        }
        .logo-badge {
            display: inline-flex; align-items: center; justify-content: center;
            width: 48px; height: 48px; border-radius: 10px;
            background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12);
            font-size: 13px; font-weight: 700; color: #F8F5F0; letter-spacing: 1px;
            margin-bottom: 8px;
        }
        .logo-title { font-size: 14px; font-weight: 600; color: #F8F5F0; }
        .logo-sub { font-size: 10px; color: #8a7060; margin-top: 3px; line-height: 1.4; }
        .user-card {
            margin: 12px; padding: 10px 12px;
            background: rgba(255,255,255,0.05);
            border-radius: 8px; border: 1px solid rgba(255,255,255,0.07);
        }
        .user-ava-lg {
            width: 36px; height: 36px; border-radius: 50%;
            background: #6B1B1B; color: #F8F5F0;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: 500; margin-bottom: 8px;
        }
        .user-name { font-size: 12px; font-weight: 500; color: #F8F5F0; }
        .user-nip  { font-size: 10px; color: #8a7060; margin-top: 2px; font-family: monospace; }
        .user-jabatan { font-size: 10px; color: #7a6a5a; margin-top: 1px; }
        .nav-section { padding: 10px 0 2px; }
        .nav-label {
            font-size: 10px; text-transform: uppercase; letter-spacing: 0.08em;
            color: #5a3a2a; padding: 0 14px 5px; font-weight: 500;
        }
        .nav-item {
            display: flex; align-items: center; gap: 9px;
            padding: 8px 14px; font-size: 12.5px; color: #9a7a6a;
            text-decoration: none; border-left: 2px solid transparent;
            transition: all 0.15s;
        }
        .nav-item:hover { color: #F8F5F0; background: rgba(255,255,255,0.05); }
        .nav-item.active { color: #F8F5F0; background: rgba(180,40,40,0.2); border-left-color: #C44444; }
        .nav-item i { font-size: 16px; }
        .nav-badge {
            margin-left: auto; font-size: 10px; padding: 1px 6px;
            border-radius: 8px; background: #C44444; color: #fff; font-weight: 500;
        }
        .main { margin-left: 220px; flex: 1; display: flex; flex-direction: column; }
        .topbar {
            background: #F8F5F0; border-bottom: 1px solid #E0D8D0;
            padding: 0 24px; height: 52px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 50;
        }
        .topbar-left { display: flex; align-items: center; gap: 8px; }
        .topbar-title { font-size: 15px; font-weight: 500; color: #2C1A1A; }
        .topbar-sep { color: #C0B8B0; }
        .topbar-sub { font-size: 12px; color: #8a7060; }
        .topbar-right { display: flex; align-items: center; gap: 10px; }
        .chip-role {
            font-size: 11px; padding: 3px 10px; border-radius: 12px;
            background: #EAF3DE; color: #27500A; font-weight: 500;
            border: 1px solid #6BA83A;
        }
        .user-ava-sm {
            width: 30px; height: 30px; border-radius: 50%;
            background: #6B1B1B; color: #F8F5F0;
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 500;
        }
        .btn-logout {
            display: inline-flex; align-items: center; gap: 5px;
            font-size: 12px; padding: 5px 12px; border-radius: 6px;
            border: 1px solid #C44444; background: transparent;
            color: #6B1B1B; cursor: pointer; font-family: inherit; transition: all 0.15s;
        }
        .btn-logout:hover { background: #6B1B1B; color: #F8F5F0; }
        .content { padding: 24px; flex: 1; }
        .page-header { margin-bottom: 20px; }
        .page-header h1 { font-size: 20px; font-weight: 500; color: #2C1A1A; }
        .page-header p { font-size: 13px; color: #8a7060; margin-top: 3px; }
        .card { background: #F8F5F0; border: 1px solid #E0D8D0; border-radius: 10px; overflow: hidden; }
        .card-header {
            padding: 12px 18px; border-bottom: 1px solid #E0D8D0;
            display: flex; align-items: center; justify-content: space-between;
            background: #F8F5F0;
        }
        .card-header h3 { font-size: 13px; font-weight: 500; color: #2C1A1A; }
        .card-body { padding: 16px 18px; }
        .stats-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 14px; margin-bottom: 20px; }
        .stat-card {
            background: #F8F5F0; border: 1px solid #E0D8D0;
            border-top: 3px solid #6B1B1B; border-radius: 10px; padding: 14px 16px;
        }
        .stat-label { font-size: 12px; color: #8a7060; margin-bottom: 6px; }
        .stat-value { font-size: 26px; font-weight: 500; color: #2C1A1A; }
        .stat-sub { font-size: 11px; color: #aaa; margin-top: 3px; }
        .table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .table th {
            font-size: 11px; font-weight: 500; color: #8a7060;
            text-align: left; padding: 8px 12px; border-bottom: 1px solid #E0D8D0;
            text-transform: uppercase; letter-spacing: 0.04em;
        }
        .table td { padding: 9px 12px; border-bottom: 1px solid #E0D8D0; color: #2C1A1A; }
        .table tr:last-child td { border-bottom: none; }
        .table tr:hover td { background: #F5EDED; }
        .badge { display: inline-block; font-size: 11px; padding: 2px 9px; border-radius: 10px; font-weight: 500; }
        .btn { display: inline-flex; align-items: center; gap: 6px; font-size: 12px; padding: 6px 14px; border-radius: 6px; border: 1px solid; cursor: pointer; font-family: inherit; text-decoration: none; transition: all 0.15s; }
        .btn-primary { background: #6B1B1B; color: #F8F5F0; border-color: #6B1B1B; }
        .btn-primary:hover { background: #4A1208; }
        .btn-outline { background: transparent; color: #6B1B1B; border-color: #C44444; }
        .btn-outline:hover { background: #6B1B1B; color: #F8F5F0; }
        .btn-sm { font-size: 11px; padding: 4px 10px; }
        .form-label { display: block; font-size: 12px; font-weight: 500; color: #4a3a2a; margin-bottom: 5px; }
        .form-input { width: 100%; padding: 8px 10px; border: 1px solid #D0C8C0; border-radius: 6px; font-size: 12px; color: #2C1A1A; font-family: inherit; background: #fff; }
        .form-input:focus { outline: none; border-color: #6B1B1B; }
        .form-error { font-size: 11px; color: #C44444; margin-top: 3px; }
        .section-sep {
            font-size: 11px; font-weight: 500; text-transform: uppercase;
            letter-spacing: 0.07em; color: #6B1B1B;
            margin: 14px 0 10px; padding-bottom: 5px;
            border-bottom: 1px solid #F5EDED;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-badge">APIP</div>
        <div class="logo-title">SIDIKLAT</div>
        <div class="logo-sub">Inspektorat Daerah<br>Kab. Paser</div>
    </div>

    {{-- Kartu profil pegawai di sidebar --}}
    <div class="user-card">
        <div class="user-ava-lg">{{ strtoupper(substr(Auth::user()->nama, 0, 2)) }}</div>
        <div class="user-name">{{ Auth::user()->nama }}</div>
        <div class="user-nip">{{ Auth::user()->nip }}</div>
        <div class="user-jabatan">{{ Auth::user()->jabatan }}</div>
    </div>

    @php $route = request()->path(); @endphp

    <div class="nav-section">
        <div class="nav-label">Utama</div>
        <a href="/pegawai/dashboard" class="nav-item {{ str_contains($route,'dashboard') ? 'active' : '' }}">
            <i class="ti ti-layout-dashboard"></i> Dashboard
        </a>
        <a href="/pegawai/profil" class="nav-item {{ str_contains($route,'profil') ? 'active' : '' }}">
            <i class="ti ti-user-circle"></i> Profil Saya
        </a>
    </div>

    <div class="nav-section">
        <div class="nav-label">Diklat Saya</div>
        <a href="/pegawai/rencana" class="nav-item {{ str_contains($route,'rencana') ? 'active' : '' }}">
            <i class="ti ti-calendar-event"></i> Rencana Diklat
        </a>
        <a href="/pegawai/realisasi" class="nav-item {{ str_contains($route,'realisasi') ? 'active' : '' }}">
            <i class="ti ti-check-list"></i> Realisasi Diklat
        </a>
        <a href="/pegawai/kompetensi" class="nav-item {{ str_contains($route,'kompetensi') ? 'active' : '' }}">
            <i class="ti ti-map"></i> Peta Kompetensi
        </a>
        <a href="/pegawai/sertifikat" class="nav-item {{ str_contains($route,'sertifikat') ? 'active' : '' }}">
            <i class="ti ti-certificate"></i> Sertifikat Saya
        </a>
    </div>

    <div class="nav-section">
        <div class="nav-label">Akun</div>
        <a href="/pegawai/password" class="nav-item {{ str_contains($route,'password') ? 'active' : '' }}">
            <i class="ti ti-lock"></i> Ganti Password
        </a>
    </div>
</div>

<div class="main">
    <div class="topbar">
        <div class="topbar-left">
            <span class="topbar-title">@yield('page-title', 'Dashboard')</span>
            <span class="topbar-sep">·</span>
            <span class="topbar-sub">@yield('page-sub', 'Inspektorat Daerah Kab. Paser')</span>
        </div>
        <div class="topbar-right">
            <span class="topbar-sub">{{ Auth::user()->nama }}</span>
            <span class="chip-role">Pegawai</span>
            <div class="user-ava-sm">{{ strtoupper(substr(Auth::user()->nama, 0, 2)) }}</div>
            <form method="POST" action="/logout" style="margin:0">
                @csrf
                <button class="btn-logout" type="submit">
                    <i class="ti ti-logout" style="font-size:14px"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <div class="content">
        @yield('content')
    </div>
</div>

</body>
</html>