@extends('layouts.admin')

@section('title', $menu->exists ? 'Edit Menu' : 'Tambah Menu')
@section('page_title', $menu->exists ? 'Edit menu' : 'Tambah menu')
@section('page_subtitle', 'Format foto JPG, PNG, atau WebP dengan ukuran maksimal 2 MB.')

@section('topbar_actions')
    <a href="{{ route('owner.menu.index') }}" class="ws-btn-outline-maroon">Kembali</a>
@endsection

@section('content')
    <section class="admin-card">
        <form method="POST" action="{{ $menu->exists ? route('owner.menu.update', $menu) : route('owner.menu.store') }}" enctype="multipart/form-data">
            @csrf
            @if ($menu->exists)
                @method('PUT')
            @endif

            <div class="form-grid">
                <div class="form-group">
                    <label for="nama_menu" class="form-label">Nama Menu</label>
                    <input type="text" id="nama_menu" name="nama_menu" class="form-input" value="{{ old('nama_menu', $menu->nama_menu) }}" maxlength="100" required>
                    @error('nama_menu')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="kategori_id" class="form-label">Kategori</label>
                    <select id="kategori_id" name="kategori_id" class="form-select" required>
                        <option value="">-- Pilih kategori --</option>
                        @foreach ($kategoriList as $kat)
                            <option value="{{ $kat->id }}" @selected((string) old('kategori_id', $menu->kategori_id) === (string) $kat->id)>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_id')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="harga" class="form-label">Harga (Rp)</label>
                    <input type="number" id="harga" name="harga" class="form-input ws-mono" value="{{ old('harga', $menu->exists ? (int) $menu->harga : '') }}" min="0" step="500" required>
                    @error('harga')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="foto" class="form-label">Foto Menu (opsional)</label>
                    <input type="file" id="foto" name="foto" class="form-input" accept="image/jpeg,image/png,image/webp">
                    @error('foto')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group form-group--full">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" class="form-textarea" rows="3" placeholder="Tuliskan deskripsi singkat menu">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group form-group--full">
                    <div class="ws-preview-wrap">
                        <img
                            id="menu-foto-preview"
                            src="{{ $menu->foto_path ? asset('storage/' . $menu->foto_path) : '' }}"
                            alt="Preview foto menu"
                            class="ws-img-preview"
                            @if (! $menu->foto_path) hidden @endif
                        >
                        @if ($menu->foto_path)
                            <label class="ws-check-row">
                                <input type="checkbox" name="hapus_foto" value="1">
                                <span>Hapus foto saat ini</span>
                            </label>
                        @endif
                    </div>
                </div>

                <div class="form-group">
                    <label class="ws-check-row">
                        <input type="checkbox" name="tersedia" value="1" @checked(old('tersedia', $menu->tersedia))>
                        <span>Tersedia untuk dipesan</span>
                    </label>
                </div>

                <div class="form-group">
                    <label class="ws-check-row">
                        <input type="checkbox" name="aktif" value="1" @checked(old('aktif', $menu->aktif))>
                        <span>Tampilkan di katalog (Aktif)</span>
                    </label>
                </div>
            </div>

            <div class="table-actions">
                <button type="submit" class="ws-btn-solid-green">
                    {{ $menu->exists ? 'Simpan Perubahan' : 'Simpan Menu' }}
                </button>
                <a href="{{ route('owner.menu.index') }}" class="ws-btn-outline-maroon">Batal</a>
            </div>
        </form>
    </section>
@endsection

@push('scripts')
<script>
    const fotoInput = document.getElementById('foto');
    const fotoPreview = document.getElementById('menu-foto-preview');

    if (fotoInput && fotoPreview) {
        fotoInput.addEventListener('change', (e) => {
            const [file] = e.target.files;
            if (file) {
                fotoPreview.src = URL.createObjectURL(file);
                fotoPreview.hidden = false;
            }
        });
    }
</script>
@endpush