<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIDIKLAT — Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #F0ECE6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .wrap { width: 100%; max-width: 480px; }
        .header { text-align: center; margin-bottom: 28px; }
        .logo-badge {
            display: inline-flex; align-items: center; justify-content: center;
            width: 60px; height: 60px; border-radius: 14px;
            background: #3B0A0A; border: 2px solid #6B1B1B;
            font-size: 16px; font-weight: 700; color: #F8F5F0;
            letter-spacing: 1px; margin-bottom: 12px;
        }
        .header h1 { font-size: 22px; font-weight: 600; color: #2C1A1A; }
        .header p { font-size: 13px; color: #8a7060; margin-top: 4px; }
        .card {
            background: #F8F5F0;
            border-radius: 12px;
            box-shadow: 0 2px 16px rgba(59,10,10,0.08);
            overflow: hidden;
            border: 1px solid #E0D8D0;
        }
        .card-head {
            background: #3B0A0A;
            padding: 16px 24px;
            text-align: center;
        }
        .card-head h2 { font-size: 14px; font-weight: 500; color: #F8F5F0; }
        .card-head p { font-size: 11px; color: #9a7060; margin-top: 2px; }
        .card-body { padding: 24px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 12px; font-weight: 500; color: #4a3a2a; margin-bottom: 5px; }
        .input-wrap { position: relative; }
        .input-wrap i { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); font-size: 16px; color: #9a8a7a; }
        input[type="text"],
        input[type="password"],
        input[type="email"] {
            width: 100%; padding: 9px 12px 9px 36px;
            border: 1px solid #D0C8C0; border-radius: 7px;
            font-size: 13px; color: #2C1A1A; font-family: inherit;
            background: #fff; transition: border 0.2s;
        }
        input:focus { outline: none; border-color: #6B1B1B; }
        .remember { display: flex; align-items: center; gap: 8px; font-size: 12px; color: #6a5a4a; margin-bottom: 18px; }
        .btn-login {
            width: 100%; padding: 10px;
            background: #6B1B1B; color: #F8F5F0;
            border: none; border-radius: 7px;
            font-size: 14px; font-weight: 500;
            cursor: pointer; font-family: inherit;
            transition: background 0.2s; letter-spacing: 0.2px;
        }
        .btn-login:hover { background: #4A1208; }
        .error-msg {
            background: #FFF5F5; border: 1px solid #F5C6C6;
            color: #C44444; padding: 9px 12px;
            border-radius: 7px; font-size: 12px; margin-bottom: 14px;
        }
        .switch-link {
            text-align: center; margin-top: 16px;
            font-size: 12px; color: #8a7060;
        }
        .switch-link a { color: #6B1B1B; font-weight: 500; text-decoration: none; }
        .switch-link a:hover { text-decoration: underline; }
        .card-footer {
            text-align: center; padding: 10px;
            background: #F0ECE6; font-size: 11px;
            color: #aaa; border-top: 1px solid #E0D8D0;
        }
        .tabs {
            display: flex; border-bottom: 1px solid #E0D8D0;
        }
        .tab-btn {
            flex: 1; padding: 12px; text-align: center;
            font-size: 13px; font-weight: 500; cursor: pointer;
            color: #9a8a7a; border: none; background: #F8F5F0;
            border-bottom: 2px solid transparent; transition: all 0.15s;
            font-family: inherit;
        }
        .tab-btn.active { color: #6B1B1B; border-bottom-color: #6B1B1B; background: #F8F5F0; }
        .tab-panel { display: none; }
        .tab-panel.active { display: block; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="header">
        <div class="logo-badge">APIP</div>
        <h1>SIDIKLAT</h1>
        <p>Sistem Informasi Rekapitulasi Diklat<br>Inspektorat Daerah Kabupaten Paser</p>
    </div>

    <div class="card">
        {{-- Tab pilihan --}}
        <div class="tabs">
            <button class="tab-btn active" onclick="switchTab('pegawai')" id="tab-pegawai">
                <i class="ti ti-user" style="font-size:14px;vertical-align:-2px"></i> Pegawai
            </button>
            <button class="tab-btn" onclick="switchTab('admin')" id="tab-admin">
                <i class="ti ti-shield" style="font-size:14px;vertical-align:-2px"></i> Admin
            </button>
        </div>

        {{-- Error --}}
        @if ($errors->any())
        <div style="padding:12px 24px 0">
            <div class="error-msg">
                <i class="ti ti-alert-circle"></i> {{ $errors->first() }}
            </div>
        </div>
        @endif

        {{-- Tab Pegawai: login pakai NIP --}}
        <div class="tab-panel active" id="panel-pegawai">
            <div class="card-body">
                <form method="POST" action="/login/pegawai">
                    @csrf
                    <div class="form-group">
                        <label>NIP</label>
                        <div class="input-wrap">
                            <i class="ti ti-id-badge"></i>
                            <input type="text" name="nip" value="{{ old('nip') }}"
                                placeholder="Masukkan NIP Anda" required autofocus>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <div class="input-wrap">
                            <i class="ti ti-lock"></i>
                            <input type="password" name="password" placeholder="••••••••" required>
                        </div>
                    </div>
                    <div class="remember">
                        <input type="checkbox" id="remember-p" name="remember">
                        <label for="remember-p" style="margin:0;font-weight:400">Ingat saya</label>
                    </div>
                    <button type="submit" class="btn-login">Masuk sebagai Pegawai</button>
                </form>
            </div>
        </div>

        {{-- Tab Admin: login pakai email --}}
        <div class="tab-panel" id="panel-admin">
            <div class="card-body">
                <form method="POST" action="/login/admin">
                    @csrf
                    <div class="form-group">
                        <label>Email Admin</label>
                        <div class="input-wrap">
                            <i class="ti ti-mail"></i>
                            <input type="email" name="email" value="{{ old('email') }}"
                                placeholder="email@sidiklat.local" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <div class="input-wrap">
                            <i class="ti ti-lock"></i>
                            <input type="password" name="password" placeholder="••••••••" required>
                        </div>
                    </div>
                    <div class="remember">
                        <input type="checkbox" id="remember-a" name="remember">
                        <label for="remember-a" style="margin:0;font-weight:400">Ingat saya</label>
                    </div>
                    <button type="submit" class="btn-login">Masuk sebagai Admin</button>
                </form>
            </div>
        </div>

        <div class="card-footer">
            &copy; {{ date('Y') }} Inspektorat Daerah Kabupaten Paser — Hanya untuk pengguna terdaftar
        </div>
    </div>
</div>

<script>
// Kalau ada error, deteksi tab mana yang aktif dari session
const activeTab = "{{ session('login_tab', 'pegawai') }}";
switchTab(activeTab);

function switchTab(tab) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    document.getElementById('tab-' + tab).classList.add('active');
    document.getElementById('panel-' + tab).classList.add('active');
}
</script>
</body>
</html>