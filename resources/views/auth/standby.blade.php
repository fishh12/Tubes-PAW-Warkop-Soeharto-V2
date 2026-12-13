<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Staff | Warkop Soeharto</title>
    <link rel="stylesheet" href="{{ asset('css/master-admin.css') }}">
</head>
<body class="auth-page">
    <main class="auth-card">
        <div class="auth-brand">
            <span class="auth-brand__mark">W</span>
            <div>
                <h1 class="auth-brand__title">{{ auth()->user()->nama }}</h1>
                <p class="auth-brand__sub">Role: {{ str_replace('_', ' ', auth()->user()->role) }}</p>
            </div>
        </div>

        <div class="alert alert--ok">
            Login berhasil. Halaman modul untuk role Anda belum digabungkan ke branch ini.
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn--danger btn--full">Keluar</button>
        </form>
    </main>
</body>
</html>