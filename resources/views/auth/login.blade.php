<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SIDIKLAT</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            background: #fff;
            border-radius: 6px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            overflow: hidden;
        }
        .card-header {
            background: #1a2340;
            color: #fff;
            padding: 28px 32px;
            text-align: center;
        }
        .card-header h1 {
            font-size: 20px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .card-header p {
            font-size: 12px;
            color: #8a93b0;
            margin-top: 4px;
        }
        .card-body { padding: 28px 32px; }
        .form-group { margin-bottom: 18px; }
        label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #444;
            margin-bottom: 6px;
        }
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #d0d5dd;
            border-radius: 4px;
            font-size: 14px;
            color: #333;
            transition: border 0.2s;
        }
        input:focus {
            outline: none;
            border-color: #1a2340;
        }
        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #555;
            margin-bottom: 20px;
        }
        .btn-login {
            width: 100%;
            padding: 10px;
            background: #1a2340;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            letter-spacing: 0.3px;
            transition: background 0.2s;
        }
        .btn-login:hover { background: #243060; }
        .error {
            background: #fff0f0;
            border: 1px solid #f5c6c6;
            color: #c0392b;
            padding: 9px 12px;
            border-radius: 4px;
            font-size: 13px;
            margin-bottom: 16px;
        }
        .card-footer {
            text-align: center;
            padding: 12px;
            background: #f8f9fa;
            font-size: 11px;
            color: #aaa;
            border-top: 1px solid #eee;
        }
    </style>
</head>
<body>
<div class="card">
    <div class="card-header">
        <h1>SIDIKLAT</h1>
        <p>Sistem Informasi Rekapitulasi Diklat</p>
    </div>
    <div class="card-body">
        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="/login">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                    value="{{ old('email') }}"
                    placeholder="email@instansi.go.id"
                    required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                    placeholder="••••••••" required>
            </div>
            <div class="remember">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember" style="margin:0">Ingat saya</label>
            </div>
            <button type="submit" class="btn-login">Masuk</button>
        </form>
    </div>
    <div class="card-footer">
        &copy; {{ date('Y') }} Sistem Informasi Diklat — Hanya untuk pengguna terdaftar
    </div>
</div>
</body>
</html>