@extends('layouts.admin')

@section('title', $cabang->exists ? 'Edit Cabang' : 'Tambah Cabang')
@section('page_title', $cabang->exists ? 'Edit cabang' : 'Tambah cabang')
@section('page_subtitle', 'Lengkapi identitas kode, nama, dan alamat cabang.')

@section('topbar_actions')
    <a href="{{ route('owner.cabang.index') }}" class="ws-btn-outline-maroon">Kembali</a>
@endsection

@section('content')
    <section class="admin-card">
        <form method="POST" action="{{ $cabang->exists ? route('owner.cabang.update', $cabang) : route('owner.cabang.store') }}">
            @csrf
            @if ($cabang->exists)
                @method('PUT')
            @endif

            <div class="form-grid">
                <div class="form-group">
                    <label for="kode_cabang" class="form-label">Kode Cabang</label>
                    <input
                        type="text"
                        id="kode_cabang"
                        name="kode_cabang"
                        class="form-input ws-mono"
                        value="{{ old('kode_cabang', $cabang->kode_cabang) }}"
                        placeholder="Contoh: WS-PWT-01"
                        maxlength="20"
                        required
                    >
                    @error('kode_cabang')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="nama_cabang" class="form-label">Nama Cabang</label>
                    <input
                        type="text"
                        id="nama_cabang"
                        name="nama_cabang"
                        class="form-input"
                        value="{{ old('nama_cabang', $cabang->nama_cabang) }}"
                        placeholder="Warkop Soeharto Gelora Indah"
                        maxlength="100"
                        required
                    >
                    @error('nama_cabang')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group form-group--full">
                    <label for="alamat" class="form-label">Alamat Lengkap</label>
                    <textarea
                        id="alamat"
                        name="alamat"
                        class="form-textarea"
                        rows="3"
                        placeholder="Masukkan alamat lengkap cabang"
                        required
                    >{{ old('alamat', $cabang->alamat) }}</textarea>
                    @error('alamat')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group form-group--full">
                    <label class="ws-check-row">
                        <input type="checkbox" name="aktif" value="1" @checked(old('aktif', $cabang->aktif))>
                        <span>Cabang berstatus aktif</span>
                    </label>
                </div>
            </div>

            <div class="table-actions">
                <button type="submit" class="ws-btn-solid-green">
                    {{ $cabang->exists ? 'Simpan Perubahan' : 'Simpan Cabang' }}
                </button>
                <a href="{{ route('owner.cabang.index') }}" class="ws-btn-outline-maroon">Batal</a>
            </div>
        </form>
    </section>
@endsection