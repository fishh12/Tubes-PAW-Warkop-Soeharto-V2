@extends('layouts.admin')

@section('title', 'Kelola Cabang')
@section('page_title', 'Kelola cabang')
@section('page_subtitle', 'Atur lokasi cabang operasional Warkop Soeharto.')

@section('topbar_actions')
    <a href="{{ route('owner.cabang.create') }}" class="ws-btn-solid-green">+ Tambah Cabang</a>
@endsection

@section('content')
    <section class="ws-table-card">
        <div class="table-wrap">
            <table class="ws-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Cabang</th>
                        <th>Alamat</th>
                        <th>Meja</th>
                        <th>Staff</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cabangList as $cabang)
                        <tr>
                            <td class="ws-mono"><strong>{{ $cabang->kode_cabang }}</strong></td>
                            <td><strong>{{ $cabang->nama_cabang }}</strong></td>
                            <td>{{ $cabang->alamat }}</td>
                            <td>{{ $cabang->meja_count }}</td>
                            <td>{{ $cabang->users_count }}</td>
                            <td>
                                <span @class(['ws-status-pill', $cabang->aktif ? 'ws-status-pill--ok' : 'badge--err'])>
                                    {{ $cabang->aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('owner.cabang.edit', $cabang) }}" class="btn btn--outline btn--sm">Edit</a>
                                    <form method="POST" action="{{ route('owner.cabang.destroy', $cabang) }}" onsubmit="return confirm('Hapus cabang {{ $cabang->nama_cabang }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn--danger btn--sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Belum ada data cabang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection