@extends('layouts.admin')

@section('title', 'Meja & QR')
@section('page_title', 'Meja & QR')
@section('page_subtitle', 'Kelola daftar meja indoor/outdoor dan cetak kartu QR Order.')

@section('topbar_actions')
    <a href="{{ route('owner.meja.print-qr', ['cabang_id' => $cabangId]) }}" class="ws-btn-outline-green">Cetak Kartu QR</a>
    <a href="{{ route('owner.meja.create') }}" class="ws-btn-solid-green">+ Tambah Meja</a>
@endsection

@section('content')
    <form method="GET" action="{{ route('owner.meja.index') }}" class="ws-filter-bar">
        <select name="cabang_id" class="form-select" aria-label="Filter cabang">
            <option value="">Semua cabang</option>
            @foreach ($cabangList as $cabang)
                <option value="{{ $cabang->id }}" @selected((string) $cabangId === (string) $cabang->id)>
                    {{ $cabang->nama_cabang }}
                </option>
            @endforeach
        </select>

        <select name="area" class="form-select" aria-label="Filter area">
            <option value="">Semua area</option>
            <option value="indoor" @selected($area === 'indoor')>Indoor</option>
            <option value="outdoor" @selected($area === 'outdoor')>Outdoor</option>
        </select>

        <button type="submit" class="ws-btn-solid-green">Terapkan</button>
        @if ($cabangId || $area)
            <a href="{{ route('owner.meja.index') }}" class="ws-btn-outline-maroon">Reset</a>
        @endif
    </form>

    <section class="ws-table-card">
        <div class="table-wrap">
            <table class="ws-table">
                <thead>
                    <tr>
                        <th>Nomor Meja</th>
                        <th>Cabang</th>
                        <th>Area</th>
                        <th>Kode QR</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($mejaList as $meja)
                        <tr>
                            <td><strong>{{ $meja->nomor_meja }}</strong></td>
                            <td>{{ $meja->cabang->nama_cabang ?? '-' }}</td>
                            <td>
                                <span @class(['badge', $meja->area === 'indoor' ? 'badge--ok' : 'badge--warn'])>
                                    {{ ucfirst($meja->area) }}
                                </span>
                            </td>
                            <td class="ws-mono">{{ $meja->kode_qr }}</td>
                            <td>
                                <span @class(['ws-status-pill', $meja->aktif ? 'ws-status-pill--ok' : 'badge--err'])>
                                    {{ $meja->aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('owner.meja.edit', $meja) }}" class="btn btn--outline btn--sm">Edit</a>
                                    <form method="POST" action="{{ route('owner.meja.destroy', $meja) }}" onsubmit="return confirm('Hapus meja {{ $meja->nomor_meja }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn--danger btn--sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Belum ada data meja.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection