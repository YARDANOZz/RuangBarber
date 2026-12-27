<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Stok — {{ $period_label }}</title>
    <style>
        @page { margin: 26px 28px; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 9px; color: #1f2a27; }
        .header { border-bottom: 2px solid #004c45; padding-bottom: 8px; margin-bottom: 12px; }
        .header-table { width: 100%; border-collapse: collapse; }
        .header-table td { border: none; padding: 0; vertical-align: top; }
        .brand { font-size: 16px; font-weight: bold; color: #004c45; letter-spacing: 1px; }
        .brand-sub { font-size: 8px; color: #6b7570; }
        .title { font-size: 13px; font-weight: bold; color: #172522; text-align: right; }
        .meta { font-size: 8px; color: #6b7570; text-align: right; }
        .section-title { font-size: 10px; font-weight: bold; color: #004c45; margin: 14px 0 6px; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        table.data th { background: #004c45; color: #ffffff; font-size: 8px; font-weight: bold; padding: 5px 5px; text-align: left; border: 1px solid #004c45; }
        table.data td { padding: 4px 5px; border: 1px solid #cfd8d3; font-size: 8px; vertical-align: top; }
        table.data tr:nth-child(even) td { background: #f5f8f6; }
        table.data tfoot td { background: #e4efec; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .text-green { color: #067647; }
        .text-red { color: #b42318; }
        .summary-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .summary-table td { width: 25%; border: 1px solid #cfd8d3; padding: 7px 9px; background: #f5f8f6; }
        .summary-label { font-size: 7px; text-transform: uppercase; color: #6b7570; letter-spacing: 0.5px; }
        .summary-value { font-size: 12px; font-weight: bold; color: #172522; }
        .footer { margin-top: 10px; font-size: 7px; color: #8a948f; text-align: right; }
        .empty { padding: 10px; border: 1px solid #cfd8d3; color: #6b7570; font-size: 9px; }
    </style>
</head>
<body>
    <div class="header">
        <table class="header-table">
            <tr>
                <td style="width: 55%;">
                    <div class="brand">RUANG BARBER</div>
                    <div class="brand-sub">Urban Grooming — Jl. Merdeka No. 88, Lhokseumawe, Aceh 24351</div>
                    <div class="brand-sub">Sistem Informasi Internal</div>
                </td>
                <td style="width: 45%;">
                    <div class="title">LAPORAN STOK</div>
                    <div class="meta">Periode: {{ $period_label }}</div>
                    <div class="meta">Dicetak: {{ $generated_at->format('d/m/Y H:i') }} WIB</div>
                </td>
            </tr>
        </table>
    </div>

    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-label">Stok Awal</div>
                <div class="summary-value">{{ number_format($totals['opening'], 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Total Masuk</div>
                <div class="summary-value text-green">+{{ number_format($totals['in'], 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Total Keluar</div>
                <div class="summary-value text-red">-{{ number_format($totals['out'], 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Stok Akhir</div>
                <div class="summary-value">{{ number_format($totals['closing'], 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <div class="section-title">Rekapitulasi Stok per Barang</div>
    @if (empty($rows))
        <div class="empty">Belum ada data produk.</div>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 7%;">Kode</th>
                    <th style="width: 21%;">Nama Barang</th>
                    <th style="width: 9%;">Tipe</th>
                    <th style="width: 6%;">Satuan</th>
                    <th style="width: 8%;" class="text-right">Stok Awal</th>
                    <th style="width: 8%;" class="text-right">Masuk</th>
                    <th style="width: 9%;" class="text-right">Keluar (Ops)</th>
                    <th style="width: 9%;" class="text-right">Keluar (Jual)</th>
                    <th style="width: 9%;" class="text-right">Total Keluar</th>
                    <th style="width: 9%;" class="text-right">Stok Akhir</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $row)
                    <tr>
                        <td>{{ $row['product']->code }}</td>
                        <td>{{ $row['product']->product_name }}{{ $row['product']->trashed() ? ' (dihapus)' : '' }}</td>
                        <td>{{ $row['product']->type_label }}</td>
                        <td>{{ $row['product']->unit }}</td>
                        <td class="text-right">{{ number_format($row['opening'], 0, ',', '.') }}</td>
                        <td class="text-right text-green">+{{ number_format($row['in'], 0, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($row['out_operational'], 0, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($row['out_sales'], 0, ',', '.') }}</td>
                        <td class="text-right text-red">-{{ number_format($row['out'], 0, ',', '.') }}</td>
                        <td class="text-right"><strong>{{ number_format($row['closing'], 0, ',', '.') }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4">TOTAL</td>
                    <td class="text-right">{{ number_format($totals['opening'], 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($totals['in'], 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($totals['out_operational'], 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($totals['out_sales'], 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($totals['out'], 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($totals['closing'], 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    @endif

    <div class="section-title">Daftar Mutasi Stok Periode {{ $period_label }}</div>
    @if ($movements->isEmpty())
        <div class="empty">Tidak ada mutasi stok pada periode ini.</div>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 11%;">Waktu</th>
                    <th style="width: 21%;">Barang</th>
                    <th style="width: 10%;">Tipe</th>
                    <th style="width: 10%;">Referensi</th>
                    <th style="width: 24%;">Keterangan</th>
                    <th style="width: 14%;">Pengguna</th>
                    <th style="width: 10%;" class="text-right">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($movements as $movement)
                    <tr>
                        <td>{{ $movement->created_at?->format('d/m/Y H:i') }}</td>
                        <td>{{ $movement->product?->product_name ?? 'Produk dihapus' }}</td>
                        <td>{{ $movement->type_label }}</td>
                        <td>{{ $movement->reference_label }}</td>
                        <td>{{ $movement->notes ?: '-' }}</td>
                        <td>{{ $movement->user?->full_name ?? 'Sistem' }}</td>
                        <td class="text-right {{ $movement->is_incoming ? 'text-green' : 'text-red' }}">
                            {{ $movement->is_incoming ? '+' : '-' }}{{ $movement->quantity }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer">Dokumen dibuat otomatis oleh Sistem Informasi Internal Ruang Barber.</div>
</body>
</html>
