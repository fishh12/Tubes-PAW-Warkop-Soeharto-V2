<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Owner') | Warkop Soeharto</title>
    @if (\Illuminate\Support\Facades\View::exists('partials.design-head'))
        @include('partials.design-head')
    @endif
    <link rel="stylesheet" href="{{ asset('css/master-admin.css') }}">
</head>
<body class="admin-app">
    <div class="admin-shell">
        <div id="admin-backdrop" class="admin-backdrop"></div>

        <aside id="admin-sidebar" class="admin-sidebar" aria-label="Navigasi Panel Owner">
            <div class="admin-sidebar__brand">
                <span class="admin-sidebar__logo">W</span>
                <div>
                    <div class="admin-sidebar__name">Warkop Soeharto</div>
                    <div class="admin-sidebar__tag">Panel Owner &amp; Master</div>
                </div>
            </div>

            <div class="admin-nav-label">Menu Utama</div>
            <nav class="admin-nav">
                <a href="{{ route('owner.dashboard') }}" @class(['admin-nav__link', 'is-active' => request()->routeIs('owner.dashboard')])>
                    Dashboard Owner
                </a>

                @if (\Illuminate\Support\Facades\Route::has('owner.cabang.index'))
                    <a href="{{ route('owner.cabang.index') }}" @class(['admin-nav__link', 'is-active' => request()->routeIs('owner.cabang.*')])>
                        Cabang
                    </a>
                @endif

                @if (\Illuminate\Support\Facades\Route::has('owner.users.index'))
                    <a href="{{ route('owner.users.index') }}" @class(['admin-nav__link', 'is-active' => request()->routeIs('owner.users.*')])>
                        Users Staff
                    </a>
                @endif

                @if (\Illuminate\Support\Facades\Route::has('owner.meja.index'))
                    <a href="{{ route('owner.meja.index') }}" @class(['admin-nav__link', 'is-active' => request()->routeIs('owner.meja.*')])>
                        Meja &amp; QR
                    </a>
                @endif

                @if (\Illuminate\Support\Facades\Route::has('owner.kategori.index'))
                    <a href="{{ route('owner.kategori.index') }}" @class(['admin-nav__link', 'is-active' => request()->routeIs('owner.kategori.*')])>
                        Kategori Menu
                    </a>
                @endif

                @if (\Illuminate\Support\Facades\Route::has('owner.menu.index'))
                    <a href="{{ route('owner.menu.index') }}" @class(['admin-nav__link', 'is-active' => request()->routeIs('owner.menu.*')])>
                        Daftar Menu
                    </a>
                @endif
            </nav>

            <div class="admin-sidebar__footer">
                <div class="admin-user-box">
                    <div class="admin-user-box__name">{{ auth()->user()->nama }}</div>
                    <div class="admin-user-box__role">{{ str_replace('_', ' ', auth()->user()->role) }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="admin-logout-btn">Keluar</button>
                </form>
            </div>
        </aside>

        <main class="admin-content">
            <header class="admin-topbar">
                <div class="admin-topbar__left">
                    <button type="button" id="btn-sidebar-toggle" class="admin-menu-toggle" aria-label="Buka menu">&#9776;</button>
                    <div>
                        <h1 class="admin-title">@yield('page_title', 'Dashboard Owner')</h1>
                        @hasSection('page_subtitle')
                            <p class="admin-subtitle">@yield('page_subtitle')</p>
                        @endif
                    </div>
                </div>

                @hasSection('topbar_actions')
                    <div class="admin-topbar__actions">
                        @yield('topbar_actions')
                    </div>
                @endif
            </header>

            @if (session('success'))
                <div class="alert alert--ok" role="status">{{ session('success') }}</div>
            @endif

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
        const sidebar = document.getElementById('admin-sidebar');
        const backdrop = document.getElementById('admin-backdrop');
        const toggleBtn = document.getElementById('btn-sidebar-toggle');

        function closeSidebar() {
            sidebar.classList.remove('is-open');
            backdrop.classList.remove('is-open');
        }

        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('is-open');
                backdrop.classList.toggle('is-open');
            });
        }
        if (backdrop) {
            backdrop.addEventListener('click', closeSidebar);
        }
    </script>
    @stack('scripts')
</body>
</html>