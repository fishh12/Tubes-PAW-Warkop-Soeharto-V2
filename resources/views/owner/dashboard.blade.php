@extends('layouts.admin')

@section('title', 'Dashboard Owner')
@section('page_title', 'Dashboard Owner')
@section('page_subtitle', 'Ringkasan data master cabang, akun staff, meja QR, dan katalog menu.')

@section('content')
    <section class="stat-grid" aria-label="Statistik utama">
        <article class="stat-card stat-card--maroon">
            <div class="stat-card__label">Cabang Aktif</div>
            <div class="stat-card__val">{{ $stats['cabang_aktif'] }}</div>
            <div class="stat-card__meta">Terdaftar di sistem</div>
        </article>

        <article class="stat-card">
            <div class="stat-card__label">Meja Aktif</div>
            <div class="stat-card__val">{{ $stats['meja_aktif'] }}</div>
            <div class="stat-card__meta">Siap QR Order</div>
        </article>

        <article class="stat-card">
            <div class="stat-card__label">Menu Tersedia</div>
            <div class="stat-card__val">{{ $stats['menu_tersedia'] }}</div>
            <div class="stat-card__meta">{{ $stats['menu_habis'] }} habis &middot; {{ $stats['kategori_total'] }} kategori</div>
        </article>

        <article class="stat-card stat-card--maroon">
            <div class="stat-card__label">Users Aktif</div>
            <div class="stat-card__val">{{ $stats['user_aktif'] }}</div>
            <div class="stat-card__meta">Owner, Kasir &amp; Dapur</div>
        </article>
    </section>

    <section class="admin-card">
        <div class="admin-card__head">
            <h2 class="admin-card__title">Ringkasan Cabang</h2>
        </div>

        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Cabang</th>
                        <th>Meja</th>
                        <th>Staff</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cabangList as $cabang)
                        <tr>
                            <td class="ws-mono">{{ $cabang->kode_cabang }}</td>
                            <td><strong>{{ $cabang->nama_cabang }}</strong></td>
                            <td>{{ $cabang->meja_count }} meja</td>
                            <td>{{ $cabang->users_count }} akun</td>
                            <td>
                                <span @class(['badge', $cabang->aktif ? 'badge--ok' : 'badge--err'])>
                                    {{ $cabang->aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Belum ada data cabang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card__head">
            <h2 class="admin-card__title">Menu Aktif Terbaru</h2>
        </div>

        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Ketersediaan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($menuTerbaru as $item)
                        <tr>
                            <td><strong>{{ $item->nama_menu }}</strong></td>
                            <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                            <td class="ws-mono">Rp{{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td>
                                <span @class(['badge', $item->tersedia ? 'badge--ok' : 'badge--warn'])>
                                    {{ $item->tersedia ? 'Tersedia' : 'Habis' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">Belum ada data menu.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection