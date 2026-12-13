@extends('layouts.admin')

@section('title', 'Kategori Menu')
@section('page_title', 'Kelola menu')
@section('page_subtitle', 'Atur urutan kategori yang muncul pada katalog pelanggan.')

@section('topbar_actions')
    <a href="{{ route('owner.kategori.create') }}" class="ws-btn-solid-green">+ Tambah Kategori</a>
@endsection

@section('content')
    <div class="ws-tab-strip">
        @if (\Illuminate\Support\Facades\Route::has('owner.menu.index'))
            <a href="{{ route('owner.menu.index') }}" class="ws-period-pill">Daftar Menu</a>
        @endif
        <a href="{{ route('owner.kategori.index') }}" class="ws-period-pill is-active">Kategori Menu</a>
    </div>

    <section class="ws-table-card">
        <div class="table-wrap">
            <table class="ws-table">
                <thead>
                    <tr>
                        <th>Urutan</th>
                        <th>Nama Kategori</th>
                        <th>Jumlah Menu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kategoriList as $kat)
                        <tr>
                            <td class="ws-mono"><strong>{{ $kat->urutan }}</strong></td>
                            <td><strong>{{ $kat->nama_kategori }}</strong></td>
                            <td>{{ $kat->menu_count }} item</td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('owner.kategori.edit', $kat) }}" class="btn btn--outline btn--sm">Edit</a>
                                    <form method="POST" action="{{ route('owner.kategori.destroy', $kat) }}" onsubmit="return confirm('Hapus kategori {{ $kat->nama_kategori }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn--danger btn--sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">Belum ada kategori menu.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection