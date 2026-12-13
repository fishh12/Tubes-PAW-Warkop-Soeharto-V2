<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Staff | Warkop Soeharto</title>
    @if (\Illuminate\Support\Facades\View::exists('partials.design-head'))
        @include('partials.design-head')
    @endif
    <link rel="stylesheet" href="{{ asset('css/master-admin.css') }}">
</head>
<body class="auth-page">
    <main class="auth-card">
        <div class="auth-brand">
            <span class="auth-brand__mark">W</span>
            <div>
                <h1 class="auth-brand__title">Warkop Soeharto</h1>
                <p class="auth-brand__sub">Masuk ke Panel Operasional</p>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert--ok" role="status">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert--err" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="form-group">
                <label for="username" class="form-label">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    class="form-input"
                    value="{{ old('username') }}"
                    placeholder="Contoh: owner / kasir1 / dapur1"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-input"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <label class="auth-check">
                <input type="checkbox" name="remember" value="1">
                <span>Ingat sesi saya di perangkat ini</span>
            </label>

            <button type="submit" class="btn btn--primary btn--full">
                Masuk
            </button>
        </form>

        <p class="auth-foot">Warkop Soeharto &middot; Sistem Manajemen Terpadu</p>
    </main>
</body>
</html>