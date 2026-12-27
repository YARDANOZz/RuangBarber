<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan — {{ $period_label }}</title>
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
                    <div class="title">LAPORAN PENJUALAN</div>
                    <div class="meta">Periode: {{ $period_label }}</div>
                    <div class="meta">Dicetak: {{ $generated_at->format('d/m/Y H:i') }} WIB</div>
                </td>
            </tr>
        </table>
    </div>

    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-label">Jumlah Transaksi</div>
                <div class="summary-value">{{ number_format($summary['transactions'], 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Total Item Terjual</div>
                <div class="summary-value">{{ number_format($summary['items'], 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Total Omzet</div>
                <div class="summary-value">Rp {{ number_format($summary['revenue'], 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Rata-rata / Transaksi</div>
                <div class="summary-value">Rp {{ number_format($summary['transactions'] > 0 ? $summary['revenue'] / $summary['transactions'] : 0, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <div class="section-title">Rincian Penjualan</div>
    @if (empty($rows))
        <div class="empty">Belum ada transaksi penjualan pada periode ini.</div>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 16%;">No. Transaksi</th>
                    <th style="width: 14%;">Tanggal</th>
                    <th style="width: 34%;">Produk</th>
                    <th style="width: 8%;" class="text-right">Qty</th>
                    <th style="width: 14%;" class="text-right">Harga Jual</th>
                    <th style="width: 14%;" class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $row)
                    <tr>
                        <td>{{ $row['code'] }}</td>
                        <td>{{ $row['sale_date']?->format('d/m/Y H:i') }}</td>
                        <td>{{ $row['product_name'] }}</td>
                        <td class="text-right">{{ $row['quantity'] }}</td>
                        <td class="text-right">Rp {{ number_format($row['selling_price'], 0, ',', '.') }}</td>
                        <td class="text-right"><strong>Rp {{ number_format($row['subtotal'], 0, ',', '.') }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3">TOTAL</td>
                    <td class="text-right">{{ number_format($summary['items'], 0, ',', '.') }}</td>
                    <td></td>
                    <td class="text-right">Rp {{ number_format($summary['revenue'], 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    @endif

    @if ($best_sellers->isNotEmpty())
        <div class="section-title">Produk Terlaris</div>
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 8%;">#</th>
                    <th style="width: 50%;">Produk</th>
                    <th style="width: 18%;" class="text-right">Qty Terjual</th>
                    <th style="width: 24%;" class="text-right">Total Penjualan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($best_sellers as $index => $best)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $best['product_name'] }}</td>
                        <td class="text-right">{{ $best['quantity'] }}</td>
                        <td class="text-right">Rp {{ number_format($best['subtotal'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer">Dokumen dibuat otomatis oleh Sistem Informasi Internal Ruang Barber.</div>
</body>
</html>
