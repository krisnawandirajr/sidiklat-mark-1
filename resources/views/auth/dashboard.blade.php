<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard — SIDIKLAT</title>
</head>
<body>
    <h2>Selamat datang, {{ Auth::user()->nama }}</h2>
    <form method="POST" action="/logout">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>