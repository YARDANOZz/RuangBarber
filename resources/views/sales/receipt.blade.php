<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk {{ $sale->code }} — {{ $rb['name'] }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('fonts/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body.receipt-body { background: var(--rb-bg); padding: 28px 16px; }
        @media print {
            body.receipt-body { background: #ffffff; padding: 0; }
            .receipt-noprint { display: none !important; }
            .receipt-layout { display: block; }
            .receipt-paper { border: none; padding: 0; border-radius: 0; }
        }
    </style>
</head>
<body class="rb-app receipt-body">
    <div class="receipt-layout mx-auto" style="max-width: 980px;">
        <div class="receipt-paper">
            <div class="receipt-brand">
                <strong>RUANG BARBER</strong>
                <small>{{ $rb['tagline'] }} · Lhokseumawe, Aceh</small>
                <small style="display: block;">{{ $rb['address'] }}</small>
                <small style="display: block;">WA {{ $rb['whatsapp_display'] }}</small>
            </div>

            <hr class="receipt-divider">

            <div class="receipt-row"><span>No. Struk</span><span>{{ $sale->code }}</span></div>
            <div class="receipt-row"><span>Tanggal</span><span>{{ $sale->sale_date?->format('d/m/Y H:i') }}</span></div>
            <div class="receipt-row"><span>Kasir</span><span>{{ $sale->user?->full_name ?? '-' }}</span></div>

            <hr class="receipt-divider">

            <table class="receipt-items">
                <tbody>
                    @foreach ($sale->details as $detail)
                        <tr>
                            <td>
                                <div class="item-name">{{ $detail->product?->product_name ?? 'Produk dihapus' }}</div>
                                <div>{{ $detail->quantity }} × Rp {{ number_format($detail->selling_price, 0, ',', '.') }}</div>
                            </td>
                            <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <hr class="receipt-divider">

            <div class="receipt-row">
                <span>Total Item</span>
                <span>{{ $sale->total_items }} item</span>
            </div>
            <div class="receipt-row receipt-total">
                <span>TOTAL</span>
                <span>Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</span>
            </div>
            <div class="receipt-row">
                <span>Dibayar</span>
                <span>Rp {{ number_format($sale->payment_amount, 0, ',', '.') }}</span>
            </div>
            <div class="receipt-row">
                <span>Kembalian</span>
                <span>Rp {{ number_format($sale->change_amount, 0, ',', '.') }}</span>
            </div>

            <hr class="receipt-divider">

            <div class="receipt-thanks">
                Terima kasih telah berbelanja di Ruang Barber.<br>
                Look Sharp. Feel Confident.<br>
                Barang yang sudah dibeli tidak dapat ditukar tanpa struk.
            </div>
        </div>

        <div class="receipt-noprint">
            <div class="rb-card">
                <div class="rb-card-head">
                    <div>
                        <h2>Transaksi Tersimpan</h2>
                        <p>{{ $sale->code }} berhasil dicatat. Stok produk sudah berkurang otomatis.</p>
                    </div>
                </div>
                <div class="rb-card-body">
                    <div class="rb-summary-box mb-3">
                        <div class="rb-summary-row">
                            <span>Total Belanja</span>
                            <strong>Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</strong>
                        </div>
                        <div class="rb-summary-row">
                            <span>Dibayar</span>
                            <strong>Rp {{ number_format($sale->payment_amount, 0, ',', '.') }}</strong>
                        </div>
                        <div class="rb-summary-row total">
                            <span>Kembalian</span>
                            <strong>Rp {{ number_format($sale->change_amount, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn-rb btn-rb-primary" onclick="window.print()">
                            <i class="bi bi-printer"></i> Cetak Struk
                        </button>
                        <a href="{{ route('pos.index') }}" class="btn-rb btn-rb-outline">
                            <i class="bi bi-cart3"></i> Transaksi Baru
                        </a>
                        <a href="{{ route('sales.show', $sale) }}" class="btn-rb btn-rb-soft">
                            <i class="bi bi-eye"></i> Detail Transaksi
                        </a>
                        <a href="{{ route('sales.index') }}" class="btn-rb btn-rb-soft">
                            <i class="bi bi-clock-history"></i> Riwayat Penjualan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
