@extends('layouts.admin')

@section('title', $kategori->exists ? 'Edit Kategori' : 'Tambah Kategori')
@section('page_title', $kategori->exists ? 'Edit kategori menu' : 'Tambah kategori menu')

@section('topbar_actions')
    <a href="{{ route('owner.kategori.index') }}" class="ws-btn-outline-maroon">Kembali</a>
@endsection

@section('content')
    <section class="admin-card">
        <form method="POST" action="{{ $kategori->exists ? route('owner.kategori.update', $kategori) : route('owner.kategori.store') }}">
            @csrf
            @if ($kategori->exists)
                @method('PUT')
            @endif

            <div class="form-grid">
                <div class="form-group">
                    <label for="nama_kategori" class="form-label">Nama Kategori</label>
                    <input type="text" id="nama_kategori" name="nama_kategori" class="form-input" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" placeholder="Contoh: Makanan" maxlength="50" required>
                    @error('nama_kategori')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="urutan" class="form-label">Urutan Tampil</label>
                    <input type="number" id="urutan" name="urutan" class="form-input ws-mono" value="{{ old('urutan', $kategori->urutan) }}" min="1" max="999" required>
                    @error('urutan')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="table-actions">
                <button type="submit" class="ws-btn-solid-green">
                    {{ $kategori->exists ? 'Simpan Perubahan' : 'Simpan Kategori' }}
                </button>
                <a href="{{ route('owner.kategori.index') }}" class="ws-btn-outline-maroon">Batal</a>
            </div>
        </form>
    </section>
@endsection