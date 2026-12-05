
<style>
    .stock-history {
        width: 100%;
        color: inherit;
    }

    .stock-info-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 16px;
        margin-bottom: 24px;
    }

    .stock-info-card {
        padding: 20px;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        background: #fff;
    }

    .stock-info-label {
        font-size: 13px;
        color: #6b7280;
        margin-bottom: 6px;
    }

    .stock-info-name {
        font-size: 20px;
        font-weight: 700;
        color: #111827;
    }

    .stock-number {
        font-size: 30px;
        font-weight: 700;
        color: #111827;
    }

    .stock-table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
    }

    .stock-table {
        width: 100%;
        min-width: 1150px;
        border-collapse: collapse;
        text-align: left;
        font-size: 13px;
    }

    .stock-table thead {
        background: #f9fafb;
    }

    .stock-table th {
        padding: 14px 16px;
        font-weight: 600;
        color: #4b5563;
        white-space: nowrap;
        border-bottom: 1px solid #e5e7eb;
    }

    .stock-table td {
        padding: 14px 16px;
        border-bottom: 1px solid #f0f0f0;
        white-space: nowrap;
        color: #374151;
    }

    .stock-table tbody tr:hover {
        background: #f9fafb;
    }

    .stock-table tbody tr:last-child td {
        border-bottom: none;
    }

    .stock-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .stock-in {
        background: #dcfce7;
        color: #15803d;
    }

    .stock-out {
        background: #fee2e2;
        color: #b91c1c;
    }

    .stock-positive {
        color: #16a34a !important;
        font-weight: 600;
    }

    .stock-negative {
        color: #dc2626 !important;
        font-weight: 600;
    }

    .stock-total {
        font-weight: 700;
        color: #111827 !important;
    }

    .stock-history-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }

    .stock-history-title {
        font-size: 16px;
        font-weight: 700;
    }

    .stock-history-subtitle {
        font-size: 13px;
        color: #9ca3af;
        margin-top: 4px;
    }

    .stock-empty {
        padding: 40px 20px !important;
        text-align: center;
        color: #9ca3af !important;
    }

    @media (max-width: 640px) {
        .stock-info-grid {
            grid-template-columns: 1fr;
        }

        .stock-history-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    .dark .stock-info-card,
    .dark .stock-table-wrapper {
        background: #18181b;
        border-color: #3f3f46;
    }

    .dark .stock-info-name,
    .dark .stock-number,
    .dark .stock-total {
        color: #f9fafb !important;
    }

    .dark .stock-table thead {
        background: #27272a;
    }

    .dark .stock-table th {
        color: #d4d4d8;
        border-color: #3f3f46;
    }

    .dark .stock-table td {
        color: #d4d4d8;
        border-color: #3f3f46;
    }

    .dark .stock-table tbody tr:hover {
        background: #27272a;
    }
</style>

<div class="stock-history">

    {{-- Informasi Produk --}}
    <div class="stock-info-grid">

        <div class="stock-info-card">
            <div class="stock-info-label">Informasi Produk</div>

            <div class="stock-info-name">
                {{ $produk->nama_produk }}
            </div>

            <div style="margin-top: 8px; font-size: 13px; color: #6b7280;">
                Supplier utama:
                <strong style="color: inherit;">
                    {{ $produk->supplier?->nama_supplier ?? '-' }}
                </strong>
            </div>
        </div>

        <div class="stock-info-card">
            <div class="stock-info-label">Stok Saat Ini</div>

            <div class="stock-number">
                {{ number_format($stok) }}
                <span style="font-size: 13px; font-weight: 400;">Unit</span>
            </div>

            <div style="font-size: 12px; color: #9ca3af; margin-top: 5px;">
                Total stok tersedia saat ini
            </div>
        </div>

    </div>

    {{-- Riwayat Transaksi --}}
    <div style="margin-bottom: 16px;">
        <div class="stock-history-header">
            <div>
                <div class="stock-history-title">
                    Riwayat Transaksi Stok
                </div>

                <div class="stock-history-subtitle">
                    Catatan seluruh pergerakan stok produk
                </div>
            </div>

            <div style="font-size: 13px; color: #6b7280;">
                Total: <strong>{{ $riwayat->count() }}</strong> transaksi
            </div>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="stock-table-wrapper">
        <table class="stock-table">

            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Supplier</th>
                    <th>Kode Transaksi</th>
                    <th>Tipe</th>
                    <th style="text-align: right;">Masuk</th>
                    <th style="text-align: right;">Keluar</th>
                    <th style="text-align: right;">Harga Beli</th>
                    <th style="text-align: right;">Harga Jual</th>
                    <th style="text-align: right;">Sisa Stok</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($riwayat as $item)
                    <tr>

                        <td>
                            <div style="font-weight: 600;">
                                {{ \Illuminate\Support\Carbon::parse($item->created_at)->format('d/m/Y') }}
                            </div>
                            <div style="font-size: 11px; color: #9ca3af;">
                                {{ \Illuminate\Support\Carbon::parse($item->created_at)->format('H:i') }}
                            </div>
                        </td>

                        <td>
                            {{ $item->nama_supplier ?: '-' }}
                        </td>

                        <td style="font-weight: 600;">
                            {{ $item->kode_transaksi }}
                        </td>

                        <td>
                            @if (strtolower($item->tipe) === 'masuk')
                                <span class="stock-badge stock-in">
                                    Masuk
                                </span>
                            @else
                                <span class="stock-badge stock-out">
                                    Keluar
                                </span>
                            @endif
                        </td>

                        <td style="text-align: right;" class="stock-positive">
                            {{ $item->jumlah ? '+' . number_format($item->jumlah) : '-' }}
                        </td>

                        <td style="text-align: right;" class="stock-negative">
                            {{ $item->jumlah_keluar ? '-' . number_format($item->jumlah_keluar) : '-' }}
                        </td>

                        <td style="text-align: right;">
                            {{ number_format($item->harga_beli, 0, ',', '.') }}
                        </td>

                        <td style="text-align: right;">
                            {{ number_format($item->harga_jual, 0, ',', '.') }}
                        </td>

                        <td style="text-align: right;" class="stock-total">
                            {{ number_format($item->stok_akhir) }}
                        </td>

                        <td>
                            {{ $item->keterangan ?: '-' }}
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="stock-empty">
                            Belum ada riwayat transaksi.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>
