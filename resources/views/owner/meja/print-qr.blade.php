@extends('layouts.admin')

@section('title', 'Cetak Kartu QR Meja')
@section('page_title', 'Cetak kartu QR meja')
@section('page_subtitle', 'Arahkan kamera HP pelanggan ke kartu QR untuk membuka menu.')

@section('topbar_actions')
    <button type="button" onclick="window.print()" class="ws-btn-solid-green no-print">Cetak / Simpan PDF</button>
    <a href="{{ route('owner.meja.index') }}" class="ws-btn-outline-maroon no-print">Kembali</a>
@endsection

@section('content')
    <section class="qr-grid">
        @forelse ($mejaList as $meja)
            @php
                $scanUrl = \Illuminate\Support\Facades\Route::has('order.scan')
                    ? route('order.scan', $meja->kode_qr)
                    : url('/order/' . $meja->kode_qr);

                $qrSvg = (string) \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
                    ->size(220)
                    ->margin(1)
                    ->errorCorrection('M')
                    ->generate($scanUrl);

                $qrDataUri = 'data:image/svg+xml;base64,' . base64_encode($qrSvg);
            @endphp
            <article class="qr-card">
                <div class="qr-card__branch">{{ $meja->cabang->nama_cabang ?? 'Warkop Soeharto' }}</div>
                <img
                    src="{{ $qrDataUri }}"
                    alt="QR Meja {{ $meja->nomor_meja }}"
                    class="qr-card__img"
                >
                <div class="qr-card__table">Meja {{ $meja->nomor_meja }}</div>
                <div class="qr-card__area">{{ ucfirst($meja->area) }}</div>
                <div class="qr-card__code">{{ $meja->kode_qr }}</div>
            </article>
        @empty
            <p>Belum ada meja aktif untuk dicetak.</p>
        @endforelse
    </section>
@endsection