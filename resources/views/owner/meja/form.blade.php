@extends('layouts.admin')

@section('title', $meja->exists ? 'Edit Meja' : 'Tambah Meja')
@section('page_title', $meja->exists ? 'Edit meja' : 'Tambah meja')
@section('page_subtitle', 'Kode QR dibuat otomatis jika dikosongkan.')

@section('topbar_actions')
    <a href="{{ route('owner.meja.index') }}" class="ws-btn-outline-maroon">Kembali</a>
@endsection

@section('content')
    <section class="admin-card">
        <form method="POST" action="{{ $meja->exists ? route('owner.meja.update', $meja) : route('owner.meja.store') }}">
            @csrf
            @if ($meja->exists)
                @method('PUT')
            @endif

            <div class="form-grid">
                <div class="form-group">
                    <label for="cabang_id" class="form-label">Cabang</label>
                    <select id="cabang_id" name="cabang_id" class="form-select" required>
                        <option value="">-- Pilih cabang --</option>
                        @foreach ($cabangList as $cabang)
                            <option value="{{ $cabang->id }}" @selected((string) old('cabang_id', $meja->cabang_id) === (string) $cabang->id)>
                                {{ $cabang->kode_cabang }} — {{ $cabang->nama_cabang }}
                            </option>
                        @endforeach
                    </select>
                    @error('cabang_id')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="nomor_meja" class="form-label">Nomor Meja</label>
                    <input type="text" id="nomor_meja" name="nomor_meja" class="form-input ws-mono" value="{{ old('nomor_meja', $meja->nomor_meja) }}" placeholder="IN-03 / OUT-03" maxlength="15" required>
                    @error('nomor_meja')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="area" class="form-label">Area</label>
                    <select id="area" name="area" class="form-select" required>
                        <option value="indoor" @selected(old('area', $meja->area) === 'indoor')>Indoor</option>
                        <option value="outdoor" @selected(old('area', $meja->area) === 'outdoor')>Outdoor</option>
                    </select>
                    @error('area')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="kode_qr" class="form-label">Kode QR (opsional)</label>
                    <input type="text" id="kode_qr" name="kode_qr" class="form-input ws-mono" value="{{ old('kode_qr', $meja->kode_qr) }}" placeholder="Otomatis: QR-WSPWT01-IN03" maxlength="100">
                    @error('kode_qr')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group form-group--full">
                    <label class="ws-check-row">
                        <input type="checkbox" name="aktif" value="1" @checked(old('aktif', $meja->aktif))>
                        <span>Meja aktif (dapat menerima QR Order)</span>
                    </label>
                </div>
            </div>

            <div class="table-actions">
                <button type="submit" class="ws-btn-solid-green">
                    {{ $meja->exists ? 'Simpan Perubahan' : 'Simpan Meja' }}
                </button>
                <a href="{{ route('owner.meja.index') }}" class="ws-btn-outline-maroon">Batal</a>
            </div>
        </form>
    </section>
@endsection