@extends('layouts.admin')

@section('title', 'Akun Staff')
@section('page_title', 'Akun staff')
@section('page_subtitle', 'Kelola akun login owner, kasir, dan dapur/barista.')

@section('topbar_actions')
    <a href="{{ route('owner.users.create') }}" class="ws-btn-solid-green">+ Tambah Akun</a>
@endsection

@section('content')
    <div class="ws-tab-strip">
        <a href="{{ route('owner.users.index') }}" @class(['ws-period-pill', 'is-active' => empty($roleFilter)])>Semua</a>
        <a href="{{ route('owner.users.index', ['role' => 'owner']) }}" @class(['ws-period-pill', 'is-active' => $roleFilter === 'owner'])>Owner</a>
        <a href="{{ route('owner.users.index', ['role' => 'kasir']) }}" @class(['ws-period-pill', 'is-active' => $roleFilter === 'kasir'])>Kasir</a>
        <a href="{{ route('owner.users.index', ['role' => 'dapur_barista']) }}" @class(['ws-period-pill', 'is-active' => $roleFilter === 'dapur_barista'])>Dapur / Barista</a>
    </div>

    <section class="ws-table-card">
        <div class="table-wrap">
            <table class="ws-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Cabang</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $staff)
                        <tr>
                            <td><strong>{{ $staff->nama }}</strong></td>
                            <td class="ws-mono">{{ $staff->username }}</td>
                            <td>
                                <span @class([
                                    'badge',
                                    'badge--err' => $staff->role === 'owner',
                                    'badge--ok' => $staff->role === 'kasir',
                                    'badge--warn' => $staff->role === 'dapur_barista',
                                ])>
                                    {{ str_replace('_', ' ', $staff->role) }}
                                </span>
                            </td>
                            <td>{{ $staff->cabang->nama_cabang ?? 'Semua cabang' }}</td>
                            <td>
                                <span @class(['ws-status-pill', $staff->aktif ? 'ws-status-pill--ok' : 'badge--err'])>
                                    {{ $staff->aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('owner.users.edit', $staff) }}" class="btn btn--outline btn--sm">Edit</a>
                                    @if ($staff->id !== auth()->id())
                                        <form method="POST" action="{{ route('owner.users.destroy', $staff) }}" onsubmit="return confirm('Hapus akun {{ $staff->username }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn--danger btn--sm">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Belum ada data akun staff.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection