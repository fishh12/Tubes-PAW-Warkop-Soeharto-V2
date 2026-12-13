@extends('layouts.admin')

@section('title', 'Kelola Menu')
@section('page_title', 'Kelola menu')
@section('page_subtitle', 'Tambah, perbarui harga, foto produk, dan status ketersediaan menu.')

@section('topbar_actions')
    <a href="{{ route('owner.menu.create') }}" class="ws-btn-solid-green">+ Tambah Menu</a>
@endsection

@section('content')
    <div class="ws-tab-strip">
        <a href="{{ route('owner.menu.index') }}" class="ws-period-pill is-active">Daftar Menu</a>
        <a href="{{ route('owner.kategori.index') }}" class="ws-period-pill">Kategori Menu</a>
    </div>

    <form method="GET" action="{{ route('owner.menu.index') }}" class="ws-filter-bar">
        <input type="search" name="q" class="form-input" value="{{ $keyword }}" placeholder="Cari nama menu...">

        <select name="kategori_id" class="form-select" aria-label="Filter kategori">
            <option value="">Semua kategori</option>
            @foreach ($kategoriList as $kat)
                <option value="{{ $kat->id }}" @selected((string) $kategoriId === (string) $kat->id)>
                    {{ $kat->nama_kategori }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="ws-btn-solid-green">Cari</button>
        @if ($kategoriId || $keyword !== '')
            <a href="{{ route('owner.menu.index') }}" class="ws-btn-outline-maroon">Reset</a>
        @endif
    </form>

    <section class="menu-grid">
        @forelse ($menuList as $item)
            <article class="menu-card">
                <div class="menu-card__media">
                    @if ($item->foto_path)
                        <img src="{{ asset('storage/' . $item->foto_path) }}" alt="{{ $item->nama_menu }}" class="menu-card__img" loading="lazy">
                    @else
                        <div class="menu-card__placeholder">Tanpa Foto</div>
                    @endif
                </div>

                <div class="menu-card__body">
                    <div class="menu-card__meta">
                        <span class="badge badge--ok">{{ $item->kategori->nama_kategori ?? '-' }}</span>
                        @if (! $item->aktif)
                            <span class="badge badge--err">Nonaktif</span>
                        @elseif ($item->tersedia)
                            <span class="badge badge--ok">Tersedia</span>
                        @else
                            <span class="badge badge--warn">Habis</span>
                        @endif
                    </div>

                    <h2 class="menu-card__title">{{ $item->nama_menu }}</h2>
                    <p class="menu-card__desc">{{ $item->deskripsi ?: 'Belum ada deskripsi.' }}</p>
                    <div class="menu-card__price">Rp{{ number_format($item->harga, 0, ',', '.') }}</div>

                    <div class="menu-card__actions">
                        <form method="POST" action="{{ route('owner.menu.toggle-tersedia', $item) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn--outline btn--sm">
                                {{ $item->tersedia ? 'Set Habis' : 'Set Tersedia' }}
                            </button>
                        </form>

                        <a href="{{ route('owner.menu.edit', $item) }}" class="btn btn--outline btn--sm">Edit</a>

                        <form method="POST" action="{{ route('owner.menu.destroy', $item) }}" onsubmit="return confirm('Hapus menu {{ $item->nama_menu }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn--danger btn--sm">Hapus</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="admin-card">Belum ada data menu yang cocok.</div>
        @endforelse
    </section>
@endsection