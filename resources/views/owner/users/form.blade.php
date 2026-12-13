@extends('layouts.admin')

@section('title', $user->exists ? 'Edit Akun Staff' : 'Tambah Akun Staff')
@section('page_title', $user->exists ? 'Edit akun staff' : 'Tambah akun staff')
@section('page_subtitle', 'Password otomatis dienkripsi dengan bcrypt saat disimpan.')

@section('topbar_actions')
    <a href="{{ route('owner.users.index') }}" class="ws-btn-outline-maroon">Kembali</a>
@endsection

@section('content')
    <section class="admin-card">
        <form method="POST" action="{{ $user->exists ? route('owner.users.update', $user) : route('owner.users.store') }}">
            @csrf
            @if ($user->exists)
                @method('PUT')
            @endif

            <div class="form-grid">
                <div class="form-group">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" class="form-input" value="{{ old('nama', $user->nama) }}" maxlength="100" required>
                    @error('nama')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" id="username" name="username" class="form-input ws-mono" value="{{ old('username', $user->username) }}" maxlength="50" required>
                    @error('username')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="role" class="form-label">Role</label>
                    <select id="role" name="role" class="form-select" required>
                        @foreach (['owner' => 'Owner', 'kasir' => 'Kasir', 'dapur_barista' => 'Dapur / Barista'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('role', $user->role) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('role')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="cabang_id" class="form-label">Penempatan Cabang</label>
                    <select id="cabang_id" name="cabang_id" class="form-select">
                        <option value="">-- Semua cabang (opsional untuk owner) --</option>
                        @foreach ($cabangList as $cabang)
                            <option value="{{ $cabang->id }}" @selected((string) old('cabang_id', $user->cabang_id) === (string) $cabang->id)>
                                {{ $cabang->kode_cabang }} — {{ $cabang->nama_cabang }}
                            </option>
                        @endforeach
                    </select>
                    @error('cabang_id')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">
                        Password {{ $user->exists ? '(kosongkan jika tidak diubah)' : '' }}
                    </label>
                    <input type="password" id="password" name="password" class="form-input" @if (! $user->exists) required @endif minlength="6">
                    @error('password')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" @if (! $user->exists) required @endif minlength="6">
                </div>

                <div class="form-group form-group--full">
                    <label class="ws-check-row">
                        <input type="checkbox" name="aktif" value="1" @checked(old('aktif', $user->aktif))>
                        <span>Akun aktif (dapat digunakan untuk login)</span>
                    </label>
                </div>
            </div>

            <div class="table-actions">
                <button type="submit" class="ws-btn-solid-green">
                    {{ $user->exists ? 'Simpan Perubahan' : 'Simpan Akun' }}
                </button>
                <a href="{{ route('owner.users.index') }}" class="ws-btn-outline-maroon">Batal</a>
            </div>
        </form>
    </section>
@endsection