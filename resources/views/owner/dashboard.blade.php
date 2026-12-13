@extends('layouts.admin')

@section('title', 'Dashboard Owner')
@section('page_title', 'Dashboard & laporan')

@section('topbar_actions')
    <span class="ws-pill-filter">Hari ini</span>
    <button type="button" id="btn-open-pdf" class="ws-btn-outline-green">Ekspor PDF</button>
    <button type="button" id="btn-export-excel" class="ws-btn-solid-green">Ekspor Excel</button>
@endsection

@section('content')
    @php
        $maxMenu = max(1, (int) $kategoriStats->max('menu_count'));
    @endphp

    <section class="ws-kpi-grid" aria-label="Ringkasan utama">
        <article class="ws-kpi ws-kpi--featured">
            <div class="ws-kpi__label">Menu tersedia</div>
            <div class="ws-kpi__val">{{ $stats['menu_tersedia'] }}</div>
            <div class="ws-kpi__foot">
                <span class="ws-kpi__pill">{{ $stats['kategori_total'] }} kategori</span>
                <span>siap dipesan</span>
            </div>
        </article>

        <article class="ws-kpi">
            <div class="ws-kpi__label">Cabang aktif</div>
            <div class="ws-kpi__val">{{ $stats['cabang_aktif'] }}</div>
            <div class="ws-kpi__foot">
                <span class="ws-kpi__pill ws-kpi__pill--up">Aktif</span>
                <span>operasional</span>
            </div>
        </article>

        <article class="ws-kpi">
            <div class="ws-kpi__label">Meja aktif</div>
            <div class="ws-kpi__val">{{ $stats['meja_aktif'] }}</div>
            <div class="ws-kpi__foot">
                <span class="ws-kpi__pill ws-kpi__pill--up">QR Order</span>
                <span>siap pakai</span>
            </div>
        </article>

        <article class="ws-kpi">
            <div class="ws-kpi__label">Menu habis</div>
            <div class="ws-kpi__val">{{ $stats['menu_habis'] }}</div>
            <div class="ws-kpi__foot">
                <span class="ws-kpi__pill {{ $stats['menu_habis'] > 0 ? 'ws-kpi__pill--down' : 'ws-kpi__pill--up' }}">
                    {{ $stats['user_aktif'] }} staff
                </span>
                <span>terdaftar</span>
            </div>
        </article>
    </section>

    <section class="ws-mid-grid">
        <article class="ws-panel">
            <h2 class="ws-panel__title">Distribusi menu per kategori</h2>
            <div class="ws-chart-box" role="img" aria-label="Grafik batang jumlah menu per kategori">
                @forelse ($kategoriStats as $kat)
                    @php
                        $pct = max(14, (int) round(($kat->menu_count / $maxMenu) * 100));
                        $isPeak = $kat->menu_count === $maxMenu && $kat->menu_count > 0;
                    @endphp
                    <div class="ws-bar-col">
                        <div class="ws-bar {{ $isPeak ? 'ws-bar--peak' : '' }}" style="height: {{ $pct }}%;" title="{{ $kat->nama_kategori }}: {{ $kat->menu_count }} menu"></div>
                        <span class="ws-bar-label">{{ $kat->nama_kategori }}</span>
                    </div>
                @empty
                    <p class="ws-chart-note">Belum ada data kategori menu.</p>
                @endforelse
            </div>
            <p class="ws-chart-note">
                Ringkasan jumlah menu aktif per kategori (slot grafik penjualan per jam siap dihubungkan setelah Modul 2 digabung).
            </p>
        </article>

        <article class="ws-panel">
            <h2 class="ws-panel__title">Menu aktif terbaru</h2>
            <ol class="ws-rank-list">
                @forelse ($menuTerbaru as $index => $item)
                    <li class="ws-rank-item">
                        <span class="ws-rank-name">
                            <span class="ws-rank-idx">{{ $index + 1 }}.</span>
                            <span class="ws-rank-text">{{ $item->nama_menu }}</span>
                        </span>
                        <span class="ws-rank-val ws-mono">Rp{{ number_format($item->harga, 0, ',', '.') }}</span>
                    </li>
                @empty
                    <li class="ws-rank-item">
                        <span class="ws-rank-text">Belum ada data menu.</span>
                    </li>
                @endforelse
            </ol>
        </article>
    </section>

    <section class="ws-table-card">
        <div class="table-wrap">
            <table class="ws-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Cabang</th>
                        <th>Meja</th>
                        <th>Staff</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cabangList as $cabang)
                        <tr>
                            <td class="ws-mono"><strong>{{ $cabang->kode_cabang }}</strong></td>
                            <td>{{ $cabang->nama_cabang }}</td>
                            <td>{{ $cabang->meja_count }}</td>
                            <td>{{ $cabang->users_count }}</td>
                            <td>
                                <span @class(['ws-status-pill', $cabang->aktif ? 'ws-status-pill--ok' : 'badge--err'])>
                                    {{ $cabang->aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Belum ada data cabang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Modal Ekspor Laporan PDF (Selaras Frame Figma) --}}
    <div id="pdf-modal" class="ws-modal-backdrop" hidden role="dialog" aria-modal="true" aria-labelledby="pdf-modal-title">
        <div class="ws-modal">
            <h2 id="pdf-modal-title" class="ws-modal__title">Ekspor laporan PDF</h2>
            <p class="ws-modal__sub">Pilih periode laporan</p>

            <div class="ws-period-group" role="group" aria-label="Periode laporan">
                <button type="button" class="ws-period-pill is-active" data-period="hari">Hari ini</button>
                <button type="button" class="ws-period-pill" data-period="minggu">7 hari terakhir</button>
                <button type="button" class="ws-period-pill" data-period="bulan">Bulan ini</button>
            </div>

            <div id="pdf-preview-box" class="ws-preview-box">
                Periode: <strong>Hari ini ({{ now()->format('d M Y') }})</strong><br>
                Isi: ringkasan cabang, meja aktif, kategori &amp; katalog menu.<br>
                Nama file: <span class="ws-mono">Laporan-Warkop-Soeharto_{{ now()->format('Y-m-d') }}.pdf</span>
            </div>

            <div class="ws-modal-actions">
                <button type="button" id="btn-download-pdf" class="ws-btn-solid-green">Unduh PDF</button>
                <button type="button" id="btn-close-pdf" class="ws-btn-outline-maroon">Batal</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const modal = document.getElementById('pdf-modal');
    const previewBox = document.getElementById('pdf-preview-box');
    const periodButtons = document.querySelectorAll('.ws-period-pill');

    const periodInfo = {
        hari: {
            label: 'Hari ini ({{ now()->format('d M Y') }})',
            file: 'Laporan-Warkop-Soeharto_{{ now()->format('Y-m-d') }}.pdf',
        },
        minggu: {
            label: '{{ now()->subDays(6)->format('d M Y') }} – {{ now()->format('d M Y') }}',
            file: 'Laporan-Warkop-Soeharto_7Hari_{{ now()->format('Y-m-d') }}.pdf',
        },
        bulan: {
            label: '{{ now()->startOfMonth()->format('d M Y') }} – {{ now()->format('d M Y') }}',
            file: 'Laporan-Warkop-Soeharto_Bulan_{{ now()->format('Y-m') }}.pdf',
        },
    };

    function showToast(message) {
        const old = document.getElementById('ws-toast');
        if (old) old.remove();
        const toast = document.createElement('div');
        toast.id = 'ws-toast';
        toast.className = 'ws-toast';
        toast.setAttribute('role', 'status');
        toast.innerHTML = `<span>${message}</span><button type="button" class="ws-toast__close" aria-label="Tutup">&times;</button>`;
        toast.querySelector('button').addEventListener('click', () => toast.remove());
        document.querySelector('.ws-main').prepend(toast);
        setTimeout(() => toast.remove(), 4000);
    }

    document.getElementById('btn-open-pdf').addEventListener('click', () => {
        modal.hidden = false;
    });

    document.getElementById('btn-close-pdf').addEventListener('click', () => {
        modal.hidden = true;
    });

    modal.addEventListener('click', (e) => {
        if (e.target === modal) modal.hidden = true;
    });

    periodButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            periodButtons.forEach((b) => b.classList.remove('is-active'));
            btn.classList.add('is-active');
            const info = periodInfo[btn.dataset.period];
            previewBox.innerHTML = `Periode: <strong>${info.label}</strong><br>Isi: ringkasan cabang, meja aktif, kategori &amp; katalog menu.<br>Nama file: <span class="ws-mono">${info.file}</span>`;
        });
    });

    document.getElementById('btn-download-pdf').addEventListener('click', () => {
        modal.hidden = true;
        window.print();
        showToast('Dialog cetak / simpan PDF dibuka');
    });

    document.getElementById('btn-export-excel').addEventListener('click', () => {
        showToast('Ekspor Excel terhubung setelah endpoint Modul 4 siap');
    });
</script>
@endpush