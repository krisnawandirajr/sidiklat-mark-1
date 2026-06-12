<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Dashboard Pegawai</title></head>
<body>
    <h2>Dashboard Pegawai — {{ Auth::user()->nama }}</h2>
    <form method="POST" action="/logout">
        @csrf <button>Logout</button>
    </form>
</body>
</html>