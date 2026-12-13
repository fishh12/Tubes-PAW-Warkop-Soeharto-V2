<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Owner') | Warkop Soeharto</title>
    @include('partials.design-head')
    <link rel="stylesheet" href="{{ asset('css/master-admin.css') }}">
</head>
<body class="admin-app">
    <div class="ws-shell">
        <div id="ws-backdrop" class="ws-backdrop"></div>

        <aside id="ws-sidebar" class="ws-sidebar" aria-label="Navigasi Panel Owner">
            <a href="{{ route('owner.dashboard') }}" class="ws-sidebar__brand">
                <span class="ws-brand-badge">W</span>
                <span class="ws-brand-name">Warkop Soeharto</span>
            </a>

            <nav class="ws-sidebar__nav">
                <a href="{{ route('owner.dashboard') }}" @class(['ws-sidebar__link', 'is-active' => request()->routeIs('owner.dashboard')])>
                    Dashboard &amp; laporan
                </a>

                @if (\Illuminate\Support\Facades\Route::has('owner.menu.index'))
                    <a href="{{ route('owner.menu.index') }}" @class(['ws-sidebar__link', 'is-active' => request()->routeIs('owner.menu.*') || request()->routeIs('owner.kategori.*')])>
                        Kelola menu
                    </a>
                @endif

                @if (\Illuminate\Support\Facades\Route::has('owner.cabang.index'))
                    <a href="{{ route('owner.cabang.index') }}" @class(['ws-sidebar__link', 'is-active' => request()->routeIs('owner.cabang.*')])>
                        Cabang
                    </a>
                @endif

                @if (\Illuminate\Support\Facades\Route::has('owner.meja.index'))
                    <a href="{{ route('owner.meja.index') }}" @class(['ws-sidebar__link', 'is-active' => request()->routeIs('owner.meja.*')])>
                        Meja &amp; QR
                    </a>
                @endif

                @if (\Illuminate\Support\Facades\Route::has('owner.users.index'))
                    <a href="{{ route('owner.users.index') }}" @class(['ws-sidebar__link', 'is-active' => request()->routeIs('owner.users.*')])>
                        Akun staff
                    </a>
                @endif
            </nav>

            <div class="ws-sidebar__footer">
                <div class="ws-profile-card">
                    <span class="ws-profile-avatar">
                        {{ strtoupper(mb_substr(auth()->user()->nama ?? 'O', 0, 1)) }}
                    </span>
                    <div class="ws-profile-meta">
                        <div class="ws-profile-name">{{ auth()->user()->nama }}</div>
                        <div class="ws-profile-role">{{ str_replace('_', ' ', auth()->user()->role) }}</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="ws-logout-btn">Keluar</button>
                </form>
            </div>
        </aside>

        <main class="ws-main">
            @if (session('success'))
                <div id="ws-toast" class="ws-toast" role="status">
                    <span>{{ session('success') }}</span>
                    <button type="button" class="ws-toast__close" onclick="this.parentElement.remove()" aria-label="Tutup">&times;</button>
                </div>
            @endif

            <header class="ws-topbar">
                <div class="ws-topbar__left">
                    <button type="button" id="ws-menu-toggle" class="ws-menu-toggle" aria-label="Buka menu">&#9776;</button>
                    <div>
                        <h1 class="admin-title">@yield('page_title', 'Dashboard & laporan')</h1>
                        @hasSection('page_subtitle')
                            <p class="admin-subtitle">@yield('page_subtitle')</p>
                        @endif
                    </div>
                </div>

                @hasSection('topbar_actions')
                    <div class="ws-topbar__actions">
                        @yield('topbar_actions')
                    </div>
                @endif
            </header>

            @if ($errors->any())
                <div class="alert alert--err" role="alert">
                    <strong>Periksa kembali data Anda:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        const sidebar = document.getElementById('ws-sidebar');
        const backdrop = document.getElementById('ws-backdrop');
        const toggleBtn = document.getElementById('ws-menu-toggle');

        if (toggleBtn && sidebar && backdrop) {
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('is-open');
                backdrop.classList.toggle('is-open');
            });
            backdrop.addEventListener('click', () => {
                sidebar.classList.remove('is-open');
                backdrop.classList.remove('is-open');
            });
        }
    </script>
    @stack('scripts')
</body>
</html>